<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Tarif extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "masa_tenggang_days",
        "pelunasan_min_perpanjang_percentage",
        "biaya_cetak_ulang_sbg",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $userId = Auth::check() ? Auth::user()->id : null; // Default to 1 if no authenticated user
            $model->created_by = $userId;
            $model->updated_by = $userId;
        });

        static::updating(function ($model) {
            $userId = Auth::check() ? Auth::user()->id : null; // Default to 1 if no authenticated user
            $model->updated_by = $userId;
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }
}
