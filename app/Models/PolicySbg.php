<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PolicySbg extends Model
{
    protected $table = 'policy_sbgs';
    protected $fillable = [
        'name',
        'created_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($policySbg) {
            $policySbg->created_by = Auth::check() ? Auth::user()->id : null;
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function points()
    {
        return $this->hasMany(PointPolicySbg::class, 'policy_sbg_id');
    }
}
