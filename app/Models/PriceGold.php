<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceGold extends Model
{
    protected $table = "price_gold";

    protected $fillable = [
        "carat_type",
        "price_per_gram",
        "date_by_tokoemas",
        "time_by_tokoemas",
        "created_by",
        "updated_by",
    ];
}
