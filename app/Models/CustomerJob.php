<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerJob extends Model
{
    protected $fillable = ["name", "resiko"];

    public function customers()
    {
        return $this->hasMany(Customer::class, "pekerjaan", "name");
    }
}
