<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankNote extends Model
{
    use SoftDeletes;
    protected $fillable = ["denomination", "currency", "image_path"];

    public function branchBankNotes()
    {
        return $this->belongsToMany(Branch::class, "branch_bank_notes")
            ->withPivot("amount", "total")
            ->withTimestamps();
    }

    public function branchLogBankNotes()
    {
        return $this->belongsToMany(BranchLog::class, "branch_log_bank_notes")
            ->withPivot("amount", "total")
            ->withTimestamps();
    }
}
