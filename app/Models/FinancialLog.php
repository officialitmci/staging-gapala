<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class FinancialLog extends Model
{
    protected $table = 'financial_logs';

    protected $fillable = [
        'branch_id',
        'amount',
        'source',
        'created_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($log) {
            $log->created_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
