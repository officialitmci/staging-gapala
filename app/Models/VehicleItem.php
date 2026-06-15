<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleItem extends Model
{
    protected $table = "vehicle_items";

    protected $fillable = [
        "brand",
        "name",
        "price",
        "category_id",
        "created_by",
        "updated_by",
    ];

    protected $casts = [
        "price" => "integer",
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
