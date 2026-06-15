<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class ItemAuction extends Model
{
    use SoftDeletes;

    protected $table = 'item_auctions';

    protected $fillable = [
        'loan_id',
        'pawn_item_id',
        'branch_id',
        'tanggal_lelang',
        'nilai_taksiran',
        'hps',
        'harga_terjual',
        'total_pelunasan',
        'status',
        'sold_at',
        'nama_pembeli',
        'redeemed_at',
        'metode_pembayaran',
    ];

    protected $casts = [
        'tanggal_lelang' => 'date',
        'sold_at' => 'datetime',
        'redeemed_at' => 'datetime',
        'nilai_taksiran' => 'integer',
        'hps' => 'integer',
        'harga_terjual' => 'integer',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function pawnItem()
    {
        return $this->belongsTo(PawnItem::class)->withTrashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function auctionProfit()
    {
        return $this->hasOne(AuctionProfit::class, 'item_auction_id');
    }
}
