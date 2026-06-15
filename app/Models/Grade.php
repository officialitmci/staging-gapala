<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Grade extends Model
{
    protected $fillable = [
        "name",
        "category_id",
        "title",
        "hps_percentage",
        "is_default",
        "description",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($grade) {
            $grade->title = self::getTitle($grade->name);
            $grade->created_by = Auth::check() ? Auth::id() : null;
            $grade->updated_by = Auth::check() ? Auth::id() : null;
        });
        static::updating(function ($grade) {
            $grade->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public static function getTitle($name): string
    {
        if ($name == "A") {
            return "Grade A (90% ke atas)";
        } elseif ($name == "B") {
            return "Grade B (80% sd 90%)";
        } elseif ($name == "C") {
            return "Grade C (70% sd 80%)";
        }

        return "Grade D (60% sd 70%)";
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
