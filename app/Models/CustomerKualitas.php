<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerKualitas extends Model
{
    protected $table = 'customer_kualitas';

    protected $fillable = [
        'customer_id',
        'loan_id',
        'rewriten_by',
        'kualitas',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function rewritenBy()
    {
        return $this->belongsTo(User::class, 'rewriten_by');
    }
}
