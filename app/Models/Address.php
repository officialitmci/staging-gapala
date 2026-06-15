<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        "province_id",
        "city_id",
        "subdistrict_id",
        "village_id",
        "nomer_rumah",
        "postal_code",
        "created_by",
        "updated_by",
    ];

    public function detail(){
        $province = $this->province->name;
        $city = $this->city->name;
        $subdistrict = $this->subdistrict->name;
        $village = $this->village->name;
        $noRumah = $this->nomer_rumah;

        return "$village, $noRumah, $subdistrict, $city, $province";
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }
}
