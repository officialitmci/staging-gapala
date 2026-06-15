<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category_id',
        'created_by',
        'updated_by',
        'deletion_status',
        'deletion_requested_at',
        'deletion_requested_by',
        'deletion_approved_at',
        'deletion_approved_by',
        'deletion_rejection_reason',
    ];


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($brand) {
            $brand->name = trim(strtolower($brand->name));
            $brand->created_by = Auth::check() ? Auth::user()->id : null;
            $brand->updated_by = Auth::check() ? Auth::user()->id : null;
        });

        static::updating(function ($brand) {
            $brand->updated_by = Auth::check() ? Auth::user()->id : null;
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function deletionRequester()
    {
        return $this->belongsTo(User::class, 'deletion_requested_by');
    }

    public function deletionApprover()
    {
        return $this->belongsTo(User::class, 'deletion_approved_by');
    }
}
