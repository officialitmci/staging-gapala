<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BranchLogBankNote extends Model
{
    use SoftDeletes;
    protected $table = "branch_log_bank_notes";

    protected $fillable = [
        "branch_log_id",
        "bank_note_id",
        "amount",
        "total",
        "created_by",
        "updated_by",
    ];
}
