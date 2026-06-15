<?php

namespace App\Http\Controllers\Transaksi_Gadai;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\TransactionApprovalAction;
use App\Models\TransactionLog;
use App\Services\TransactionApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionApprovalController extends Controller
{
    private function isNewCustomerApproval(TransactionApproval $approval): bool
    {
        $customer = $approval->relationLoaded('transaction')
            ? $approval->transaction?->customer
            : $approval->transaction()->with('customer')->first()?->customer;

        if ($customer) {
            return (bool) $customer->is_new;
        }

        return (bool) data_get($approval->snapshot, 'customer.is_new', false);
    }

    private function canCurrentUserActOnApproval(TransactionApproval $approval): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('Superadmin')) {
            return true;
        }

        return app(TransactionApprovalService::class)
            ->canUserApproveApproval($user, $approval);
    }

    private function denyIfApprovalCannotBeActedOn(TransactionApproval $approval)
    {
        if ($approval->status !== TransactionApproval::STATUS_PENDING) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Approval ini sudah diproses dan tidak bisa ditindaklanjuti lagi.',
                ],
                400,
            );
        }

        if (! $this->canCurrentUserActOnApproval($approval)) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak untuk melakukan tindakan pada approval ini.',
                ],
                403,
            );
        }

        return null;
    }

    private function resolveLoanDisbursementMethod(Loan $loan): string
    {
        if ($loan->disbursement_method) {
            return Loan::normalizeDisbursementMethod($loan->disbursement_method);
        }

        return $loan->is_cash === false
            ? Loan::DISBURSEMENT_METHOD_TRANSFER
            : Loan::DISBURSEMENT_METHOD_CASH;
    }

    private function refundRejectedLoanDisbursement(Loan $loan, int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $method = $this->resolveLoanDisbursementMethod($loan);

        if ($method === Loan::DISBURSEMENT_METHOD_TRANSFER) {
            $branch = Branch::query()
                ->where('is_head_office', true)
                ->lockForUpdate()
                ->firstOrFail();
            $branch->kas_cabang = (int) $branch->kas_cabang + $amount;
            $branch->save();

            return;
        }

        $branch = Branch::query()
            ->whereKey($loan->branch_id)
            ->lockForUpdate()
            ->firstOrFail();
        $branch->balance = (int) $branch->balance + $amount;
        $branch->save();
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:pending,revision_requested,approved,rejected,canceled,all',
            ],
            'q' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'branch_id' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = 25;
        $status =
            (string) ($validated['status'] ??
                TransactionApproval::STATUS_PENDING);
        $q = (string) ($validated['q'] ?? '');
        $dateFrom = isset($validated['date_from'])
            ? (string) $validated['date_from']
            : '';
        $dateTo = isset($validated['date_to'])
            ? (string) $validated['date_to']
            : '';

        $query = TransactionApproval::with([
            'branch:id,name,code,spv_id',
            'requestedBy:id,name',
            'transaction',
            'transaction.customer:id,name',
            'transaction.loan',
        ])->orderBy('created_at', 'desc');

        if ($dateFrom !== '' || $dateTo !== '') {
            $query->whereHas('transaction', function ($tx) use (
                $dateFrom,
                $dateTo,
            ) {
                if ($dateFrom !== '') {
                    $tx->whereDate('created_at', '>=', $dateFrom);
                }
                if ($dateTo !== '') {
                    $tx->whereDate('created_at', '<=', $dateTo);
                }
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('transaction', function ($tx) use ($q) {
                    $tx->where('number', 'like', '%'.$q.'%')->orWhereHas(
                        'customer',
                        function ($customer) use ($q) {
                            $customer->where('name', 'like', '%'.$q.'%');
                        },
                    );
                });
            });
        }

        try {
            $approvals = $query->paginate($perPage);

            return view('pages.transaksi-gadai.approval-gadai.index', [
                'approvals' => $approvals,
                'filters' => [
                    'q' => $q,
                    'date_from' => $dateFrom,
                    'date_to' => $dateTo,
                    'status' => $status,
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error($e);
            abort(500);
        }
    }

    public function approve(Request $request, int $id)
    {
        DB::beginTransaction();

        $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $approval = TransactionApproval::with('transaction.customer')->findOrFail($id);

        if ($guard = $this->denyIfApprovalCannotBeActedOn($approval)) {
            return $guard;
        }

        $transaction = Transaction::whereHas('approval', function ($q) use ($approval) {
            $q->where('id', $approval->id);
        })
            ->with('loan')
            ->firstOrFail();

        if ($approval->type === TransactionApproval::TYPE_HAPUS_DENDA) {
            $loan = $transaction->loan;
            $loan->total_denda = 0;
            $loan->save();

            $transaction->update([
                'amount_denda' => 0,
                'denda_dihapus' => true,
                'tanggal_penghapusan_denda' => now(),
                'alasan_penghapusan_denda' => $approval->notes,
            ]);

            $approval->status = TransactionApproval::STATUS_APPROVED;
            $approval->approved_by = Auth::id();
            $approval->approved_at = now();
            $approval->save();

            TransactionApprovalAction::create([
                'transaction_approval_id' => $approval->id,
                'actor_user_id' => Auth::id(),
                'action' => 'approved',
                'notes' => $request->input('notes'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Penghapusan denda berhasil disetujui.',
            ]);
        }

        // PERBAIKAN DI SINI: Gunakan first() agar tidak error jika ini transaksi pertama
        $transactionBefore = Transaction::query()
            ->where('loan_id', $transaction->loan_id)
            ->where('id', '<', $transaction->id)
            ->whereIn('status_pinjaman', ['aktif', 'jatuh tempo', 'tenggang', 'diperpanjang'])
            ->latest('id')
            ->first();

        $transactionBeforeStatus = $transactionBefore?->status_pinjaman;

        // Update status transaksi lama jika ada
        if ($transactionBefore) {
            $transactionBefore->status_pinjaman = 'diperpanjang';
            $transactionBefore->save();
        }

        $transaction->status_pinjaman = 'aktif';
        $transaction->save();

        $approval->status = TransactionApproval::STATUS_APPROVED;
        $approval->approved_by = Auth::id();
        $approval->approved_at = now();
        $approval->save();

        $loan = Loan::findOrFail($transaction->loan_id);

        if ($approval->type == 'pinjaman') {
            $loan->approved_at = now();
            $loan->status = 'aktif';
            $loan->jatuh_tempo = now()->addDays($loan->loan_period_days);
            $loan->tanggal_lelang = now()->addDays($loan->loan_period_days + 14);
            $loan->save();
            $transaction->customer?->update([
                'approval_status' => 'approved',
                'is_new' => false,
                'rejection_reason' => null,
            ]);

            TransactionLog::recordAdminFee($transaction, $loan);
        } else {

            if (! $transactionBefore) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi sebelumnya tidak ditemukan untuk proses perpanjangan/topup.',
                ], 422);
            }

            $isTenggang = $transactionBeforeStatus === 'tenggang'
                && $loan->jatuh_tempo
                && $loan->jatuh_tempo->lt(today());

            $paymentType = $approval->type === 'topup' ? 'topup' : 'partial';
            $paymentMethod = $transaction->transfer_book ? 'transfer' : 'cash';

            if ($isTenggang && $transactionBefore->type !== 'topup' && !$loan->denda_dihapus) {
                $transactionBefore->update([
                    'amount_denda' => $loan->extensionLateFineAmount(),
                ]);
            }

            LoanPayment::create([
                'loan_id' => $loan->id,
                'transaction_id' => $transactionBefore->id,
                'payment_type' => $paymentType,
                'payment_method' => $paymentMethod,
                'transfer_book' => $transaction->transfer_book,
                'amount' => $transactionBefore->total_bayar,
                'payment_date' => now(),
            ]);

            $logAdminAmount = $approval->type === 'topup'
                ? (int) $transaction->amount_admin
                : 0;
            $logDendaAmount = $loan->denda_dihapus ? 0 : (
                $approval->type === 'topup'
                    ? (int) $transaction->amount_denda
                    : (int) $transactionBefore->amount_denda
            );

            TransactionLog::create([
                'transaction_id' => $transactionBefore->id,
                'branch_id' => $loan->branch_id,
                'type' => 'income',
                'amount_pinjaman' => (int) $transactionBefore->total_bayar - (int) $transactionBefore->amount_setor - $logDendaAmount - $logAdminAmount - (int) $transactionBefore->amount_interest - (int) $transactionBefore->amount_asuransi,
                'amount_bunga' => (int) $transactionBefore->amount_interest,
                'amount_admin' => $logAdminAmount,
                'amount_asuransi' => (int) $transactionBefore->amount_asuransi,
                'amount_setor' => (int) $transactionBefore->amount_setor,
                'amount_denda' => $logDendaAmount,
            ]);

            $branch = Branch::findOrFail($loan->branch_id);
            Branch::incrementGadaiPaymentReceipt(
                $paymentMethod,
                (int) $loan->branch_id,
                (int) $transactionBefore->total_bayar,
            );

            if ($approval->type === 'topup') {
                $netTopUpAmount = max(0, (int) $transaction->amount_pinjaman - (int) $transactionBefore->amount_pinjaman);
                if ($netTopUpAmount > 0) {
                    $branch->decrement('balance', $netTopUpAmount);
                    TransactionLog::create([
                        'transaction_id' => $transactionBefore->id,
                        'branch_id' => $loan->branch_id,
                        'type' => 'expense',
                        'amount_topup' => $netTopUpAmount,
                    ]);
                }
            }

            $loanSettlementAmount = $approval->type === 'topup'
                ? (int) round((float) $transaction->amount_pinjaman + (float) $transaction->amount_interest)
                : (int) $transaction->total_pelunasan;

            $shouldExtendDueDate = true;

            if (
                // $approval->type !== 'topup'
                $loan->isGoldCollateral()
                && $transaction->partial_payment_type === 'tidak_perpanjang'
            ) {
                $shouldExtendDueDate = false;
            }

            $loanUpdateData = [
                'tanggal_pinjaman' => now(),
                'rate_loan_interest' => $loan->tipe_perhitungan_bunga == 'frekuensi'
                    ? $loan->rate_frequency_interest
                    : $loan->rate_loan_interest,
                'sisa_pelunasan' => $loanSettlementAmount,
                'total_pinjaman' => $transaction->amount_pinjaman,
                'status' => $approval->type === 'topup' ? 'aktif' : 'diperpanjang',
            ];

            if ($shouldExtendDueDate) {
                $loanUpdateData['jatuh_tempo'] = now()->addDays($loan->loan_period_days);
                $loanUpdateData['tanggal_lelang'] = now()->addDays($loan->loan_period_days + 14);
            }

            $loan->update($loanUpdateData);

            Customer::where('id', $transaction->customer_id)->update([
                'approval_status' => 'approved',
                'rejection_reason' => null,
                'is_new' => false,
            ]);

            if ($loan->isGoldCollateral()) {
                $latestGoldPricePerGram = (int) data_get($loan->goldPriceInfo(), 'latest_price_per_gram', 0);
                $pawnItem = $loan->pawnItem;

                if ($pawnItem && $latestGoldPricePerGram > 0) {
                    $pawnItem->update([
                        'gold_price_per_gram' => $latestGoldPricePerGram,
                    ]);
                }
            }
        }

        TransactionApprovalAction::create([
            'transaction_approval_id' => $approval->id,
            'actor_user_id' => Auth::id(),
            'action' => 'approved',
            'notes' => $request->input('notes'),
        ]);

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Transaksi berhasil disetujui.']);
    }

    public function reject(Request $request, int $id)
    {
        DB::beginTransaction();

        $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);
        $rejectionReason = $request->input('rejection_reason') ?: $request->input('notes');

        $approval = TransactionApproval::with('transaction.customer')->findOrFail($id);

        if ($guard = $this->denyIfApprovalCannotBeActedOn($approval)) {
            return $guard;
        }

        $transaction = Transaction::whereHas('approval', function ($q) use (
            $approval,
        ) {
            $q->where('id', $approval->id);
        })->firstOrFail();

        if ($approval->type === TransactionApproval::TYPE_HAPUS_DENDA) {
            $approval->status = TransactionApproval::STATUS_REJECTED;
            $approval->rejected_by = Auth::id();
            $approval->rejected_at = now();
            $approval->rejection_reason = $rejectionReason;
            $approval->notes = $request->input('notes');
            $approval->save();

            TransactionApprovalAction::create([
                'transaction_approval_id' => $approval->id,
                'actor_user_id' => Auth::id(),
                'action' => 'rejected',
                'notes' => $request->input('notes'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Penghapusan denda berhasil ditolak.',
            ]);
        }

        $transaction->status_pinjaman = 'ditolak';
        $transaction->save();

        $loan = Loan::findOrFail($transaction->loan_id);
        $loan->status = 'ditolak';
        $loan->save();

        if ($this->isNewCustomerApproval($approval) && $transaction->customer) {
            $transaction->customer->update([
                'approval_status' => 'rejected',
                'rejection_reason' => $rejectionReason,
            ]);
        }

        if ($approval->type === 'pinjaman' || $transaction->type === 'pinjaman') {
            $this->refundRejectedLoanDisbursement(
                $loan,
                (int) ($transaction->amount_pinjaman ?: $loan->total_pinjaman),
            );
        }

        $approval->status = TransactionApproval::STATUS_REJECTED;
        $approval->rejected_by = Auth::id();
        $approval->rejected_at = now();
        $approval->rejection_reason = $rejectionReason;
        $approval->notes = $request->input('notes');

        TransactionApprovalAction::create([
            'transaction_approval_id' => $approval->id,
            'actor_user_id' => Auth::id(),
            'action' => 'rejected',
            'notes' => $request->input('notes'),
        ]);

        $approval->save();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil ditolak.',
        ]);
    }

    public function requestRevision(Request $request, int $id)
    {
        $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $approval = TransactionApproval::findOrFail($id);

        if ($guard = $this->denyIfApprovalCannotBeActedOn($approval)) {
            return $guard;
        }

        $approval->status = TransactionApproval::STATUS_REVISION_REQUESTED;
        $approval->notes = $request->input('notes');

        $approval->save();

        return response()->json([
            'success' => true,
            'message' => 'Permintaan revisi berhasil dikirim.',
        ]);
    }

    public function detail(int $id)
    {
        $approval = TransactionApproval::with([
            'branch:id,name,code,spv_id',
            'requestedBy:id,name',
            'approvedBy:id,name',
            'rejectedBy:id,name',
            'transaction',
            'transaction.customer',
            'transaction.customer.kualitas.loan:id,no_sbg',
            'transaction.customer.kualitas.rewritenBy:id,name',
            'transaction.customer.addressKtp:id,province_id,city_id,subdistrict_id,village_id,nomer_rumah,postal_code',
            'transaction.customer.addressKtp.province:id,name,code',
            'transaction.customer.addressKtp.city:id,name,code',
            'transaction.customer.addressKtp.subdistrict:id,name,code',
            'transaction.customer.addressKtp.village:id,name,code',
            'transaction.customer.addressDomisili:id,province_id,city_id,subdistrict_id,village_id,nomer_rumah,postal_code',
            'transaction.customer.addressDomisili.province:id,name,code',
            'transaction.customer.addressDomisili.city:id,name,code',
            'transaction.customer.addressDomisili.subdistrict:id,name,code',
            'transaction.customer.addressDomisili.village:id,name,code',
            'transaction.loan:id,pawn_item_id,total_pinjaman,loan_period_days,tanggal_pinjaman,jatuh_tempo,no_sbg,rate_loan_interest,rate_frequency_interest,tipe_perhitungan_bunga,total_pelunasan,biaya_admin,admin_payment_type,disbursement_method,transfer_account_name,transfer_account_number,transfer_bank_name,patok_taksiran_percentage,plafon_pinjaman_percentage,hps,nilai_taksiran,is_nego',
            'transaction.loan.pawnItem:id,grade_id,branch_id,item_id,gold_item_id,vehicle_item_id,weight,serial_number,carat_type,price,nilai_taksiran,description',
            'transaction.loan.pawnItem.grade:id,name',
            'transaction.loan.pawnItem.item:id,name,brand_id',
            'transaction.loan.pawnItem.item.brand:id,category_id',
            'transaction.loan.pawnItem.item.brand.category:id,name,is_gold,is_vehicle',
            'transaction.loan.pawnItem.goldItem:id,name,category_id',
            'transaction.loan.pawnItem.goldItem.category:id,name,is_gold',
            'transaction.loan.pawnItem.vehicleItem:id,brand,name,price,category_id',
            'transaction.loan.pawnItem.vehicleItem.category:id,name,is_gold,is_vehicle',
            'transaction.loan.pawnItem.images:id,pawn_item_id,image',
            'actions',
            'actions.actor:id,name',
        ])->findOrFail($id);

        $transaction = $approval->transaction;
        $loan = $transaction?->loan;
        $approvalType = strtolower((string) ($approval->type ?: $transaction?->type));
        $normalizedApprovalType = match ($approvalType) {
            'topup' => 'topup',
            'perpanjang', 'perpanjangan' => 'perpanjangan',
            'hapus_denda' => 'hapus_denda',
            default => 'pinjaman',
        };

        $previousTransaction = null;
        if ($transaction?->loan_id && $transaction?->id) {
            $previousTransaction = Transaction::query()
                ->where('loan_id', $transaction->loan_id)
                ->where('id', '<', $transaction->id)
                ->whereNotIn('status_pinjaman', ['ditolak', 'lunas'])
                ->latest('id')
                ->first();
        }

        $requestedLoanAmount = (int) ($transaction?->amount_pinjaman ?: $loan?->total_pinjaman ?: 0);
        $previousLoanAmount = (int) ($previousTransaction?->amount_pinjaman ?: 0);
        $interestRate = (float) ($transaction?->rate_interest ?: $loan?->rate_loan_interest ?: 0);
        $requestedPaymentAmount = (int) ($previousTransaction?->total_bayar ?: $transaction?->total_bayar ?: 0);
        $goldPriceInfo = $loan?->isGoldCollateral() ? $loan->goldPriceInfo() : null;
        $goldShortfallAmount = (int) ($transaction?->amount_setor ?: 0);
        $lateFineAmount = (int) ($transaction?->amount_denda ?: $previousTransaction?->amount_denda ?: 0);
        $isGoldCategory = (bool) ($loan?->isGoldCollateral() ?? false);
        $isVehicleCategory = (bool) ($loan?->pawnItem?->vehicleItem?->category?->is_vehicle ?? false);
        $adminAmount = $normalizedApprovalType === 'perpanjangan'
            ? 0
            : (int) ($transaction?->amount_admin ?? 0);
        $settlementEstimate = $normalizedApprovalType === 'topup' && $transaction
            ? (int) round((float) $transaction->amount_pinjaman + (float) $transaction->amount_interest)
            : (int) ($transaction?->total_pelunasan ?: $loan?->total_pelunasan ?: 0);

        $transactionTypeSummary = [
            'key' => 'pinjaman',
            'label' => 'Pinjaman Baru',
            'description' => 'Pengajuan transaksi gadai baru untuk pencairan pinjaman awal berdasarkan nilai taksiran barang jaminan.',
            'loan_before' => 0,
            'loan_after' => $requestedLoanAmount,
            'loan_change' => $requestedLoanAmount,
            'payment_amount' => 0,
            'topup_base_amount' => 0,
            'gold_shortfall_amount' => $goldShortfallAmount,
            'settlement_estimate' => $settlementEstimate,
            'interest_amount' => (int) ($transaction?->amount_interest ?: 0),
            'admin_amount' => $adminAmount,
            'admin_payment_type' => $transaction?->admin_payment_type ?: $loan?->admin_payment_type,
            'admin_payment_type_label' => $transaction?->adminPaymentTypeLabel() ?: $loan?->adminPaymentTypeLabel(),
            'disbursement_method' => $transaction?->disbursement_method ?: $loan?->disbursement_method,
            'disbursement_method_label' => $transaction?->disbursement_method
                ? $transaction->disbursementMethodLabel()
                : $loan?->disbursementMethodLabel(),
            'transfer_account_name' => $transaction?->transfer_account_name ?: $loan?->transfer_account_name,
            'transfer_account_number' => $transaction?->transfer_account_number ?: $loan?->transfer_account_number,
            'transfer_bank_name' => $transaction?->transfer_bank_name ?: $loan?->transfer_bank_name,
            'late_fine_amount' => $lateFineAmount,
            'gold_price_info' => $goldPriceInfo,
            'is_gold_category' => $isGoldCategory,
            'is_vehicle_category' => $isVehicleCategory,
            'show_gold_difference' => false,
            'show_late_fine' => $lateFineAmount > 0,
        ];

        if ($normalizedApprovalType === 'hapus_denda') {
            $amountDendaSebelumnya = (int) ($approval->amount_denda_sebelumnya
                ?? data_get($approval->snapshot, 'loan.total_denda')
                ?? data_get($approval->snapshot, 'transaction.amount_denda')
                ?? 0);
            $totalPelunasanSebelumnya = (int) data_get($approval->snapshot, 'loan.total_pelunasan', $loan?->total_pelunasan ?? 0);
            $totalPelunasanSesudah = max(0, $totalPelunasanSebelumnya - $amountDendaSebelumnya);

            $transactionTypeSummary = [
                'key' => 'hapus_denda',
                'label' => 'Hapus Denda',
                'description' => 'Permintaan penghapusan denda keterlambatan untuk keringanan nasabah. Denda akan dihapus dari transaksi dan total pinjaman akan diperbarui.',
                'denda_sebelumnya' => $amountDendaSebelumnya,
                'denda_sesudah' => 0,
                'total_pelunasan_sebelumnya' => $totalPelunasanSebelumnya,
                'total_pelunasan_sesudah' => $totalPelunasanSesudah,
                'penghematan_nasabah' => $amountDendaSebelumnya,
                'is_gold_category' => $isGoldCategory,
                'is_vehicle_category' => $isVehicleCategory,
            ];
        } elseif ($normalizedApprovalType === 'topup') {
            $transactionTypeSummary = [
                'key' => 'topup',
                'label' => 'Top Up Emas',
                'description' => 'Pegadaian menambah plafon pinjaman sebesar kenaikan nilai emas setelah nasabah melunasi bunga, biaya admin top up, dan denda bila ada.',
                'loan_before' => $previousLoanAmount,
                'loan_after' => $requestedLoanAmount,
                'loan_change' => max(0, $requestedLoanAmount - $previousLoanAmount),
                'payment_amount' => $requestedPaymentAmount,
                'topup_base_amount' => (int) ($transaction?->amount_topup ?: 0),
                'gold_shortfall_amount' => $goldShortfallAmount,
                'settlement_estimate' => $settlementEstimate,
                'interest_amount' => (int) ($transaction?->amount_interest ?: 0),
                'admin_amount' => $adminAmount,
                'admin_payment_type' => $transaction?->admin_payment_type ?: $loan?->admin_payment_type,
                'admin_payment_type_label' => $transaction?->adminPaymentTypeLabel() ?: $loan?->adminPaymentTypeLabel(),
                'late_fine_amount' => $lateFineAmount,
                'gold_price_info' => $goldPriceInfo,
                'is_gold_category' => $isGoldCategory,
                'is_vehicle_category' => $isVehicleCategory,
                'show_gold_difference' => false,
                'show_late_fine' => $lateFineAmount > 0,
            ];
        } elseif ($normalizedApprovalType === 'perpanjangan') {
            $summaryKey = 'perpanjangan';
            $summaryLabel = 'Perpanjangan / Bayar Sebagian';
            $summaryDescription = 'Nasabah membayar sebagian kewajiban untuk memperpanjang masa gadai, dan bila ada sisa pembayaran maka pokok pinjaman ikut berkurang.';

            if ($isGoldCategory && $goldShortfallAmount > 0) {
                $summaryKey = 'perpanjangan_emas_turun';
                $summaryLabel = 'Perpanjangan Emas Turun';
                $summaryDescription = 'Harga emas turun dari awal gadai sehingga nasabah wajib membayar selisih harga emas sebelum perpanjangan diproses.';
            } elseif ($lateFineAmount > 0) {
                $summaryKey = 'perpanjangan_terlambat';
                $summaryLabel = 'Perpanjangan Terlambat';
                $summaryDescription = 'Perpanjangan dilakukan pada masa tenggang sehingga pembayaran nasabah mencakup biaya perpanjangan dan denda keterlambatan.';
            }

            $transactionTypeSummary = [
                'key' => $summaryKey,
                'label' => $summaryLabel,
                'description' => $summaryDescription,
                'loan_before' => $previousLoanAmount,
                'loan_after' => $requestedLoanAmount,
                'loan_change' => max(0, $previousLoanAmount - $requestedLoanAmount),
                'payment_amount' => $requestedPaymentAmount,
                'topup_base_amount' => 0,
                'gold_shortfall_amount' => $goldShortfallAmount,
                'settlement_estimate' => $settlementEstimate,
                'interest_amount' => (int) ($transaction?->amount_interest ?: 0),
                'admin_amount' => $adminAmount,
                'admin_payment_type' => null,
                'admin_payment_type_label' => null,
                'late_fine_amount' => $lateFineAmount,
                'gold_price_info' => $goldPriceInfo,
                'is_gold_category' => $isGoldCategory,
                'is_vehicle_category' => $isVehicleCategory,
                'show_gold_difference' => $isGoldCategory && $goldShortfallAmount > 0,
                'show_late_fine' => $lateFineAmount > 0,
            ];
        } elseif ($isVehicleCategory) {
            $transactionTypeSummary['description'] = 'Pengajuan transaksi gadai baru dengan barang jaminan kendaraan.';
            $transactionTypeSummary['label'] = 'Pinjaman Baru Kendaraan';
            $transactionTypeSummary['key'] = 'pinjaman_kendaraan';
        }

        $isHasAction = $this->canCurrentUserActOnApproval($approval);

        return view('pages.transaksi-gadai.approval-gadai.detail', [
            'approval' => $approval,
            'isHasAction' => $isHasAction,
            'previousTransaction' => $previousTransaction,
            'normalizedApprovalType' => $normalizedApprovalType,
            'transactionTypeSummary' => $transactionTypeSummary,
            'interestRate' => $interestRate,
        ]);
    }

    public function requestHapusDenda(Request $request, int $transactionId)
    {
        $request->validate([
            'alasan' => ['required', 'string', 'max:1000'],
        ]);

        $transaction = Transaction::with('loan')->findOrFail($transactionId);
        $loan = $transaction->loan;

        if ($transaction->denda_dihapus) {
            return response()->json([
                'success' => false,
                'message' => 'Denda untuk transaksi ini sudah dihapus sebelumnya.',
            ], 422);
        }

        $isTenggang = $loan->status === 'tenggang'
            && $loan->jatuh_tempo
            && $loan->jatuh_tempo->lt(today());

        if (! $isTenggang) {
            return response()->json([
                'success' => false,
                'message' => 'Penghapusan denda hanya berlaku pada masa tenggang.',
            ], 422);
        }

        $existingPending = $transaction->approval()
            ->where('type', TransactionApproval::TYPE_HAPUS_DENDA)
            ->where('status', TransactionApproval::STATUS_PENDING)
            ->first();

        if ($existingPending) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah ada permintaan hapus denda yang sedang menunggu approval untuk transaksi ini.',
            ], 422);
        }

        $service = app(TransactionApprovalService::class);
        $approval = $service->createForHapusDenda(
            $transaction,
            Auth::user(),
            $request->input('alasan'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Permintaan hapus denda berhasil diajukan. Menunggu approval dari Supervisor.',
            'approval_id' => $approval->id,
        ]);
    }
}
