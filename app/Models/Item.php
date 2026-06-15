<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "brand_id",
        "name",
        "specification",
        "price",
        "image",
        "approval_status",
        "approved_at",
        "approved_by",
        "rejection_reason",
        "deleted_at",
        "created_by",
        "updated_by",
        "deletion_status",
        "deletion_requested_at",
        "deletion_requested_by",
        "deletion_approved_at",
        "deletion_approved_by",
        "deletion_rejection_reason",
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function approver()
    {
        return $this->belongsTo(User::class, "approved_by");
    }

    public function deletionRequester()
    {
        return $this->belongsTo(User::class, "deletion_requested_by");
    }

    public function deletionApprover()
    {
        return $this->belongsTo(User::class, "deletion_approved_by");
    }
}
