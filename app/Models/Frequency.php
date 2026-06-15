<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Frequency extends Model
{
    protected $table = "frequencies";

    protected $fillable = [
        "category_id",
        "duration_days",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($frequency) {
            $frequency->created_by = Auth::check() ? Auth::id() : null;
            $frequency->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($frequency) {
            $frequency->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function frequencyInterestRates()
    {
        return $this->hasMany(FrequencyInterestRate::class);
    }
}
