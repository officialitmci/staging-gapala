<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SbgPrintAudit extends Model
{
    protected $table = 'sbg_print_audits';

    protected $fillable = [
        'number',
        'loan_id',
        'printed_by',
        'printed_at',
        'ip_address',
        'user_agent',
    ];

    protected $dates = [
        'printed_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sbgPrintAudit) {
            $sbgPrintAudit->number = 'SBG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $sbgPrintAudit->printed_by = Auth::check() ? Auth::user()->id : null;
            $sbgPrintAudit->printed_at = now();
        });
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function printerBy()
    {
        return $this->belongsTo(User::class, 'printed_by');
    }
}
