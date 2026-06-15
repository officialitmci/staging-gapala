<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class LoanPayment extends Model
{
    use SoftDeletes;

    protected $table = "loan_payments";

    protected $fillable = [
        "loan_id",
        "transaction_id",
        "payment_type",
        "payment_method",
        "transfer_book",
        "amount",
        "payment_date",
        "notes",
        "created_by",
        "updated_by",
    ];

    protected $casts = [
        "amount" => "decimal:2",
        "payment_date" => "date",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {

            $payment->created_by = Auth::check() ? Auth::id() : null;
            $payment->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($payment) {
            $payment->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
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
