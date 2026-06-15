<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subdistrict extends Model
{
    protected $table = "subdistricts";

    protected $fillable = ["id", "name", "city_code"];

    public function city()
    {
        return $this->belongsTo(City::class, "city_code", "code");
    }

    public function villages()
    {
        return $this->hasMany(Village::class, "subdistrict_code", "code");
    }
}
