<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionApprovalAction extends Model
{
    protected $table = "transaction_approval_actions";

    protected $fillable = [
        "transaction_approval_id",
        "actor_user_id",
        "action",
        "notes",
    ];

    protected $casts = [
        "meta" => "array",
    ];

    public function transactionApproval()
    {
        return $this->belongsTo(
            TransactionApproval::class,
            "transaction_approval_id",
        );
    }

    public function actor()
    {
        return $this->belongsTo(User::class, "actor_user_id");
    }
}
