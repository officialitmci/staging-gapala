<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuctionProfit extends Model
{
    protected $fillable = [
        'item_auction_id',
        'branch_id',
        'amount_kembalian',
        'amount_kelebihan',
        'amount_kerugian',
        'total_amount',
        'kembalian_released_at',
        'kelebihan_released_at',
        'freeze_start',
        'freeze_end',
        'status',
        'created_by',
        'updated_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($auctionProfit) {
            $auctionProfit->created_by = Auth::user()->id;
            $auctionProfit->updated_by = Auth::user()->id;

            $auctionProfit->freeze_start = now();
            $auctionProfit->freeze_end = now()->addYear();

            $auctionProfit->total_amount = $auctionProfit->amount_kembalian + $auctionProfit->amount_kelebihan;
        });

        static::updating(function ($auctionProfit) {
            $auctionProfit->updated_by = Auth::check() ? Auth::user()->id : $auctionProfit->updated_by;

            $auctionProfit->total_amount = $auctionProfit->amount_kembalian + $auctionProfit->amount_kelebihan;
        });
    }

    public function itemAuction()
    {
        return $this->belongsTo(ItemAuction::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
