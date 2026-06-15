<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BranchBankNote extends Model
{
    use SoftDeletes;
    protected $table = "branch_bank_notes";

    protected $fillable = [
        "branch_id",
        "bank_note_id",
        "amount",
        "total",
        "created_by",
        "updated_by",
    ];
}
