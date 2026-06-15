<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionApprovalRule extends Model
{
    protected $table = "transaction_approval_rules";

    protected $fillable = [
        "min_amount",
        "max_amount",
        "decision_type",
        "required_role",
        "priority",
        "is_active",
    ];

    protected $casts = [
        "min_amount" => "integer",
        "max_amount" => "integer",
        "is_active" => "boolean",
        "priority" => "integer",
    ];
}
