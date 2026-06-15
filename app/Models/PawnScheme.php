<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PawnScheme extends Model
{
    protected $table = "pawn_schemes";

    protected $fillable = ["name", "code", "description"];

    public static function booted()
    {
        static::creating(function ($model) {
            $model->code = self::generateCode($model->name);
        });
    }

    public static function generateCode($name)
    {
        return strtolower(str_replace(" ", "_", $name));
    }
}
