<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SbgQuotaTopup extends Model
{
    protected $table = "sbg_quota_topups";

    protected $fillable = [
        "loan_id",
        "branch_id",
        "created_by",
        "payment_method",
        "transfer_book",
        "amount",
        "quota_added",
        "proof_path",
        "ip_address",
        "user_agent",
        "confirmed_at",
    ];

    protected $casts = [
        "confirmed_at" => "datetime",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $topup) {
            $topup->created_by = Auth::check() ? Auth::id() : null;
        });
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }
}
