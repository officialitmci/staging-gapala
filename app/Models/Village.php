<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $table = "villages";

    protected $fillable = ["name", "code", "subdistrict_code"];

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class, "subdistrict_code", "code");
    }
}
