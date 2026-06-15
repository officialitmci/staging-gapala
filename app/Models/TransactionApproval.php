<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class TransactionApproval extends Model
{
    use SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_REVISION_REQUESTED = 'revision_requested';

    public const TYPE_HAPUS_DENDA = 'hapus_denda';

    protected $table = 'transaction_approvals';

    protected $dates = ['deleted_at', 'approved_at', 'rejected_at'];

    protected $fillable = [
        'transaction_id',
        'branch_id',
        'type',
        'status',
        'required_role',
        'requested_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'notes',
        'amount_denda_sebelumnya',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'snapshot' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($approval) {
            $approval->created_by = Auth::check() ? Auth::id() : null;
            $approval->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($approval) {
            $approval->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function isHapusDenda(): bool
    {
        return $this->type === self::TYPE_HAPUS_DENDA;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function actions()
    {
        return $this->hasMany(
            TransactionApprovalAction::class,
            'transaction_approval_id',
        );
    }

    public function workflowIndex(): int
    {
        return (int) data_get($this->snapshot, 'workflow.current_index', 0);
    }

    public function workflowSteps(): array
    {
        $steps = data_get($this->snapshot, 'workflow.steps', []);

        return is_array($steps) ? $steps : [];
    }

    public function currentWorkflowStep(): ?array
    {
        $steps = $this->workflowSteps();
        $idx = $this->workflowIndex();
        $step = $steps[$idx] ?? null;

        return is_array($step) ? $step : null;
    }

    public function currentRequiredRole(): string
    {
        $requiredRole = is_string($this->required_role)
            ? trim($this->required_role)
            : '';
        if ($requiredRole !== '') {
            return $requiredRole;
        }

        $stepRole = data_get($this->currentWorkflowStep(), 'required_role');
        if (is_string($stepRole) && $stepRole !== '') {
            return $stepRole;
        }

        $fallback = data_get($this->snapshot, 'rule.required_role', 'Admin');

        return is_string($fallback) && $fallback !== '' ? $fallback : 'Admin';
    }
}
