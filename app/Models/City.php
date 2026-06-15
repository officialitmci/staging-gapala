<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = "cities";

    protected $fillable = ["id", "name", "code", "province_code"];

    public function province()
    {
        return $this->belongsTo(Province::class, "province_code", "code");
    }

    public function subdistricts()
    {
        return $this->hasMany(Subdistrict::class, "city_code", "id"); // tetap by id
    }
}
