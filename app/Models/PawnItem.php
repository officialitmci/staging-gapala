<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class PawnItem extends Model
{
    use SoftDeletes;

    protected $table = "pawn_items";

    protected $fillable = [
        "grade_id",
        "branch_id",
        "item_id",
        "gold_item_id",
        "vehicle_item_id",
        "weight",
        "serial_number",
        "carat_type",
        "price",
        "gold_price_per_gram",
        "grade_percentage",
        "amount_grade",
        "hps",
        "nilai_taksiran",
        "patok_taksiran_percentage",
        "plafon_pinjaman",
        "plafon_pinjaman_percentage",
        "description",
        "status",
        "created_by",
        "updated_by",
    ];

    protected $casts = [
        "weight" => "integer",
        "price" => "integer",
        "grade_percentage" => "decimal:2",
        "amount_grade" => "integer",
        "hps" => "integer",
        "nilai_taksiran" => "integer",
        "patok_taksiran_percentage" => "decimal:2",
        "plafon_pinjaman" => "integer",
        "plafon_pinjaman_percentage" => "decimal:2",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pawnItem) {
            $pawnItem->gold_price_per_gram = PriceGold::where('carat_type', $pawnItem->carat_type)->first()->price_per_gram ?? 0;
            $pawnItem->created_by = Auth::check() ? Auth::id() : null;
            $pawnItem->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($pawnItem) {
            $pawnItem->updated_by = Auth::check() ? Auth::id() : null;
        });
    }


    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function goldItem()
    {
        return $this->belongsTo(GoldItem::class);
    }

    public function vehicleItem()
    {
        return $this->belongsTo(VehicleItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function images()
    {
        return $this->hasMany(PawnItemImage::class);
    }
}
