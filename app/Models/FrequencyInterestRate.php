<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class FrequencyInterestRate extends Model
{
    use SoftDeletes;

    protected $table = "frequency_interest_rates";

    protected $fillable = [
        "frequency_id",
        "rate",
        "duration_days",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $userId = Auth::check() ? Auth::id() : null;
            $model->created_by = $userId;
            $model->updated_by = $userId;
        });

        static::updating(function ($model) {
            $userId = Auth::check() ? Auth::id() : null;
            $model->updated_by = $userId;
        });
    }

    public function frequency()
    {
        return $this->belongsTo(Frequency::class);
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
