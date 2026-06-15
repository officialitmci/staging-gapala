<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookDeletion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'loan_id',
        'auction_profit_id',
        'branch_id',
        'biaya_hapus_buku',
        'description',
        'status',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'biaya_hapus_buku' => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function auctionProfit()
    {
        return $this->belongsTo(AuctionProfit::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isWaiting(): bool
    {
        return $this->status === 'waiting';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approve';
    }

    public function isRejected(): bool
    {
        return $this->status === 'reject';
    }
}
