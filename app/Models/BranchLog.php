<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BranchLog extends Model
{
    use SoftDeletes;
    protected $fillable = [
        "branch_id",
        "log_date",
        "opening_balance",
        "closing_balance",
        "closing_system_balance",
        "opening_at",
        "closing_at",
        "status_opening",
        "status_closing",
        "opening_approved_by",
        "closing_approved_by",
        "created_by",
        "updated_by",
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function bankNotes()
    {
        return $this->belongsToMany(BankNote::class, "branch_log_bank_notes")
            ->withPivot("amount", "total")
            ->withTimestamps();
    }

    public function openingApprovedBy()
    {
        return $this->belongsTo(User::class, "opening_approved_by");
    }

    public function closingApprovedBy()
    {
        return $this->belongsTo(User::class, "closing_approved_by");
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
