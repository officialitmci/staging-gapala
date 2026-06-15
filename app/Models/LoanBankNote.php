<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanBankNote extends Model
{
    protected $table = "loan_bank_notes";

    protected $fillable = ["loan_id", "bank_note_id"];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function bankNote()
    {
        return $this->belongsTo(BankNote::class);
    }
}
