<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\TransactionApprovalAction;
use App\Models\TransactionApprovalRule;
use App\Models\TransactionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role;

class TransactionApprovalService
{
    public function createForNewLoan(
        Transaction $transaction,
        Loan $loan,
        Customer $customer,
        User $requester,
    ): TransactionApproval {
        $existing = $transaction->approval()->where('type', 'pinjaman')->first();
        if ($existing) {
            return $existing;
        }

        $loanAmount = (int) $loan->total_pinjaman;
        $rules = $this->resolveRulesForAmount($loanAmount);
        $primaryRule = $rules->first();
        $approvalRule = $this->firstRuleWithRequiredRole($rules);
        $snapshotRule = $approvalRule ?? $primaryRule;
        $isNewCustomer = $this->isNewCustomerForApproval($customer);

        $snapshot = [
            'transaction' => [
                'id' => (int) $transaction->id,
                'number' => (string) $transaction->number,
                'type' => (string) $transaction->type,
                'branch_id' => (int) $transaction->branch_id,
            ],
            'loan' => [
                'id' => (int) $loan->id,
                'amount' => $loanAmount,
                'tenor_days' => (int) ($loan->loan_period_days ?? 0),
                'frequency_days' => (int) ($loan->frequency_period_days ?? 0),
                'tanggal_pinjaman' => (string) $loan->tanggal_pinjaman,
                'jatuh_tempo' => (string) $loan->jatuh_tempo,
                'total_pelunasan' => (int) ($loan->total_pelunasan ?? 0),
                'is_nego' => (bool) $loan->is_nego,
            ],
            'customer' => [
                'id' => (int) $customer->id,
                'name' => (string) $customer->name,
                'nik' => (string) $customer->nik,
                'phone' => (string) $customer->phone,
                'penghasilan' => $customer->penghasilan,
                'is_new' => $isNewCustomer,
            ],
            'rule' => $snapshotRule
                ? [
                    'id' => (int) $snapshotRule->id,
                    'decision_type' => (string) $snapshotRule->decision_type,
                    'required_role' => $snapshotRule->required_role,
                    'min_amount' => (int) $snapshotRule->min_amount,
                    'max_amount' => $snapshotRule->max_amount === null
                            ? null
                            : (int) $snapshotRule->max_amount,
                    'priority' => (int) $snapshotRule->priority,
                ]
                : null,
            'rules' => $rules
                ->map(function (TransactionApprovalRule $r) {
                    return [
                        'id' => (int) $r->id,
                        'decision_type' => (string) $r->decision_type,
                        'required_role' => $r->required_role,
                        'min_amount' => (int) $r->min_amount,
                        'max_amount' => $r->max_amount === null
                                ? null
                                : (int) $r->max_amount,
                        'priority' => (int) $r->priority,
                    ];
                })
                ->values()
                ->all(),
        ];

        $now = Carbon::now();

        $requiresApproval = $isNewCustomer || $approvalRule !== null;
        $autoApprove = ! $requiresApproval;

        if ($autoApprove) {
            $autoApproveNotes = 'Auto-approve karena customer tidak baru atau tidak ada rule approval dengan required_role.';

            $approval = TransactionApproval::create([
                'transaction_id' => $transaction->id,
                'branch_id' => $transaction->branch_id,
                'type' => 'pinjaman',
                'status' => 'approved',
                'requested_by' => $requester->id,
                'assigned_to' => null,
                'approved_by' => $requester->id,
                'approved_at' => $now,
                'rejected_by' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
                'notes' => $autoApproveNotes,
                'snapshot' => $snapshot,
            ]);

            TransactionApprovalAction::create([
                'transaction_approval_id' => $approval->id,
                'actor_user_id' => $requester->id,
                'action' => 'requested',
                'notes' => null,
                'meta' => [
                    'loan_amount' => $loanAmount,
                ],
            ]);

            TransactionApprovalAction::create([
                'transaction_approval_id' => $approval->id,
                'actor_user_id' => $requester->id,
                'action' => 'approved',
                'notes' => $autoApproveNotes,
                'meta' => [
                    'loan_amount' => $loanAmount,
                ],
            ]);

            $loan->approved_at = $now;
            $loan->status = 'aktif';
            $loan->save();

            $transaction->status_pinjaman = 'aktif';
            $transaction->save();

            $customer->is_new = false;
            $customer->approval_status = 'approved';
            $customer->rejection_reason = null;
            $customer->save();

            TransactionLog::recordAdminFee($transaction, $loan);

            return $approval;
        }

        $loan->status = 'pending';
        $loan->save();

        $requiredRole = $this->normalizeRequiredRole($approvalRule);

        $approval = TransactionApproval::create([
            'transaction_id' => $transaction->id,
            'branch_id' => $transaction->branch_id,
            'type' => 'pinjaman',
            'status' => 'pending',
            'required_role' => $requiredRole,
            'requested_by' => $requester->id,
            'snapshot' => $snapshot,
        ]);

        $notes = 'Permintaan approval pinjaman customer baru kepada '.$requiredRole.'.';

        TransactionApprovalAction::create([
            'transaction_approval_id' => $approval->id,
            'actor_user_id' => $requester->id,
            'action' => 'requested',
            'notes' => $notes,
        ]);

        return $approval;
    }

    public function createForHapusDenda(
        Transaction $transaction,
        User $requester,
        string $alasan,
    ): TransactionApproval {
        $existing = $transaction->approval()
            ->where('type', TransactionApproval::TYPE_HAPUS_DENDA)
            ->where('status', TransactionApproval::STATUS_PENDING)
            ->first();

        if ($existing) {
            return $existing;
        }

        $loan = $transaction->loan;
        $amountDendaSebelumnya = (int) round($loan->total_pinjaman * $loan->denda_keterlambatan_percentage / 100);

        $snapshot = [
            'transaction' => [
                'id' => (int) $transaction->id,
                'number' => (string) $transaction->number,
                'type' => (string) $transaction->type,
                'branch_id' => (int) $transaction->branch_id,
                'amount_denda' => $amountDendaSebelumnya,
            ],
            'loan' => [
                'id' => (int) $loan->id,
                'no_sbg' => (string) $loan->no_sbg,
                'total_pinjaman' => (int) $loan->total_pinjaman,
                'total_denda' => $amountDendaSebelumnya,
                'total_pelunasan' => (int) $loan->total_pelunasan,
                'denda_keterlambatan_percentage' => (float) $loan->denda_keterlambatan_percentage,
            ],
            'customer' => [
                'id' => (int) $transaction->customer_id,
                'name' => (string) $transaction->customer->name,
            ],
        ];

        $requiredRole = 'Supervisor';

        $approval = TransactionApproval::create([
            'transaction_id' => $transaction->id,
            'branch_id' => $transaction->branch_id,
            'type' => TransactionApproval::TYPE_HAPUS_DENDA,
            'status' => TransactionApproval::STATUS_PENDING,
            'required_role' => $requiredRole,
            'requested_by' => $requester->id,
            'notes' => $alasan,
            'amount_denda_sebelumnya' => $amountDendaSebelumnya,
            'snapshot' => $snapshot,
        ]);

        TransactionApprovalAction::create([
            'transaction_approval_id' => $approval->id,
            'actor_user_id' => $requester->id,
            'action' => 'requested',
            'notes' => 'Permintaan hapus denda sebesar Rp '.number_format($amountDendaSebelumnya, 0, ',', '.').'. Alasan: '.$alasan,
        ]);

        return $approval;
    }

    private function isNewCustomerForApproval(Customer $customer): bool
    {
        return (bool) $customer->is_new;
    }

    public function requiresApprovalForNewLoan(
        Customer $customer,
        int $amount,
    ): bool {
        return (bool) $customer->is_new
            && $this->resolveRequiredRoleRuleForAmount($amount) !== null;
    }

    public function resolveRequiredRoleRuleForAmount(
        int $amount,
    ): ?TransactionApprovalRule {
        return $this->firstRuleWithRequiredRole(
            $this->resolveRulesForAmount($amount),
        );
    }

    public function resolveRuleForAmount(int $amount): ?TransactionApprovalRule
    {
        return $this->resolveRulesForAmount($amount)->first();
    }

    public function canUserApproveApproval(
        User $user,
        TransactionApproval $approval,
    ): bool {
        $requiredRole = is_string($approval->required_role)
            ? trim($approval->required_role)
            : '';

        if ($requiredRole === '') {
            $requiredRole = $approval->currentRequiredRole();
        }

        return $this->canUserApproveRequiredRole($user, $requiredRole);
    }

    public function canUserApproveRequiredRole(
        User $user,
        ?string $requiredRole,
    ): bool {
        $requiredRole = is_string($requiredRole) ? trim($requiredRole) : '';

        if ($requiredRole === '') {
            return false;
        }

        foreach ($this->userRoleNames($user) as $roleName) {
            if ($this->canRoleApproveRequiredRole($roleName, $requiredRole)) {
                return true;
            }
        }

        return false;
    }

    public function canRoleApproveRequiredRole(
        string $actorRole,
        string $requiredRole,
    ): bool {
        $actorRole = trim($actorRole);
        $requiredRole = trim($requiredRole);

        if ($actorRole === '' || $requiredRole === '') {
            return false;
        }

        $actorRoleKey = strtolower($actorRole);
        $requiredRoleKey = strtolower($requiredRole);

        if ($actorRoleKey === 'superadmin') {
            return true;
        }

        if ($actorRoleKey === $requiredRoleKey) {
            return true;
        }

        $actorLimit = $this->approvalAmountLimitForRole($actorRole);
        $requiredLimit = $this->approvalAmountLimitForRole($requiredRole);

        return $actorLimit !== null
            && $requiredLimit !== null
            && $actorLimit >= $requiredLimit;
    }

    public function resolveRulesForAmount(int $amount): Collection
    {
        return TransactionApprovalRule::query()
            ->where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($q) use ($amount) {
                $q->whereNull('max_amount')->orWhere(
                    'max_amount',
                    '>=',
                    $amount,
                );
            })
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    private function userRoleNames(User $user): array
    {
        if (is_callable([$user, 'getRoleNames'])) {
            $names = $user->getRoleNames();

            if ($names instanceof \Illuminate\Support\Collection) {
                return $names
                    ->map(fn ($role) => (string) $role)
                    ->all();
            }

            if (is_array($names)) {
                return array_map(fn ($role) => (string) $role, $names);
            }
        }

        if ($user->relationLoaded('roles')) {
            return $user->roles
                ->map(fn ($role) => (string) $role->name)
                ->all();
        }

        return [];
    }

    private function approvalAmountLimitForRole(string $role): ?int
    {
        $roleKey = strtolower(trim($role));

        if ($roleKey === '') {
            return null;
        }

        $limit = null;

        TransactionApprovalRule::query()
            ->where('is_active', true)
            ->whereNotNull('required_role')
            ->get(['required_role', 'min_amount', 'max_amount'])
            ->each(function (TransactionApprovalRule $rule) use (
                $roleKey,
                &$limit,
            ) {
                if (strtolower(trim((string) $rule->required_role)) !== $roleKey) {
                    return;
                }

                $ruleLimit = $rule->max_amount === null
                    ? PHP_INT_MAX
                    : max((int) $rule->min_amount, (int) $rule->max_amount);

                $limit = $limit === null ? $ruleLimit : max($limit, $ruleLimit);
            });

        return $limit;
    }

    private function firstRuleWithRequiredRole(
        Collection $rules,
    ): ?TransactionApprovalRule {
        return $rules->first(
            fn (TransactionApprovalRule $rule) => $this->normalizeRequiredRole($rule) !== null,
        );
    }

    private function normalizeRequiredRole(
        ?TransactionApprovalRule $rule,
    ): ?string {
        if (! $rule || ! is_string($rule->required_role)) {
            return null;
        }

        $role = trim($rule->required_role);

        return $role === '' ? null : $role;
    }

    public function resolveApproversByRole(
        string $role,
        int $branchId,
    ): Collection {
        if (! $this->roleExists($role)) {
            return collect();
        }

        $query = User::query()->role($role)->whereNull('deleted_at');

        $branchUsers = (clone $query)
            ->where('branch_id', $branchId)
            ->orderBy('id')
            ->get();

        if ($branchUsers->isNotEmpty()) {
            return $branchUsers;
        }

        return $query->orderBy('id')->get();
    }

    private function roleExists(string $role, string $guardName = 'web'): bool
    {
        return Role::query()
            ->where('name', $role)
            ->where('guard_name', $guardName)
            ->exists();
    }
}
