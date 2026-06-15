<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PawnItemImage extends Model
{
    protected $fillable = ["pawn_item_id", "image"];

    public function pawnItem()
    {
        return $this->belongsTo(PawnItem::class);
    }
}
