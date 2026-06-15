<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Location extends Model
{
    use SoftDeletes;

    protected $table = "locations";

    protected $fillable = [
        "name",
        "province",
        "city",
        "code",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($location) {
            $location->created_by = Auth::check() ? Auth::id() : null;
            $location->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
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
