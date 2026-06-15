<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TransactionPrintAudit extends Model
{
    protected $table = 'transaction_print_audits';

    protected $fillable = [
        'transaction_id',
        'printed_by',
        'printed_at',
    ];

    protected $dates = [
        'printed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sbgPrintAudit) {
            $sbgPrintAudit->printed_by = Auth::check() ? Auth::user()->id : null;
            $sbgPrintAudit->printed_at = now();
        });
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function printerBy()
    {
        return $this->belongsTo(User::class, 'printed_by');
    }
}
