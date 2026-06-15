<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{

    use SoftDeletes;

    protected $table = "bank_accounts";

    protected $fillable = [
        'id',
        'balance',
        'account_name',
        'bank_name',
        'account_number',
        'created_at',
        'updated_at',
        'deleted_at',
    ];



    public function transactionApprovals()
    {
        return $this->hasMany(TransactionApproval::class);
    }

    public function loanPayments()
    {
        return $this->hasMany(LoanPayment::class);
    }
}
