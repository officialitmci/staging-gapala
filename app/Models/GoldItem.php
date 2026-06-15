<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldItem extends Model
{
    //
    protected $table = "gold_items";
    protected $fillable = ["name", "category_id", "created_by", "updated_by"];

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
