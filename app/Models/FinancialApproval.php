<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class FinancialApproval extends Model
{
    use SoftDeletes;

    protected $table = "financial_approvals";
    protected $dates = ["deleted_at", "approved_at"];

    protected $fillable = [
        "type",
        "amount",
        "from_branch_id",
        "to_branch_id",
        "auction_profit_id",
        "status",
        "approved_by",
        "approved_at",
        "notes",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($approval) {
            $approval->created_by = Auth::check() ? Auth::id() : null;
            $approval->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($approval) {
            $approval->updated_by = Auth::id();
        });
    }

    public function fromBranch()
    {
        return $this->belongsTo(Branch::class, "from_branch_id");
    }

    public function toBranch()
    {
        return $this->belongsTo(Branch::class, "to_branch_id");
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, "approved_by");
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }
}
