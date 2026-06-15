<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Branch extends Model
{
    use SoftDeletes;
    protected $table = "branches";
    protected $dates = ["deleted_at"];

    protected $fillable = [
        "name",
        "balance",
        "kas_cabang",
        "balance_auction_head_office",
        "balance_auction_branch",
        "kelebihan_nasabah",
        "code",
        "is_head_office",
        "status",
        "address",
        "phone",
        "location_id",
        "spv_id",
        "head_branch_id",
        "longitude",
        "latitude",
        "created_by",
        "updated_by",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($branch) {
            $branch->created_by = Auth::check() ? Auth::id() : null;
            $branch->updated_by = Auth::check() ? Auth::id() : null;

            if (empty($branch->code)) {
                $branch->code = self::generateCode();
            }
        });

        static::updating(function ($branch) {
            $branch->updated_by = Auth::id();
        });
    }

    public static function generateCode()
    {
        $branchTotal = Branch::count();

        $nextNumber = $branchTotal + 1;

        Log::info("Branch Code", ["nextNumber" => $nextNumber]);

        return str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
    }

    public static function incrementGadaiPaymentReceipt(
        string $paymentMethod,
        int $branchId,
        int $amount,
    ): self {
        if ($amount <= 0) {
            return static::findOrFail($branchId);
        }

        if ($paymentMethod === "transfer") {
            $headOffice = static::query()
                ->where("is_head_office", true)
                ->lockForUpdate()
                ->first();

            if (!$headOffice) {
                throw new \RuntimeException("Branch head office tidak ditemukan.");
            }

            $headOffice->increment("kas_cabang", $amount);

            return $headOffice;
        }

        $branch = static::query()
            ->whereKey($branchId)
            ->lockForUpdate()
            ->firstOrFail();

        $branch->increment("balance", $amount);

        return $branch;
    }

    public function getTotalPendapatanLelangUnrealizedAttribute()
    {
        return $this->balance_auction_head_office;
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, "spv_id");
    }

    public function headBranch()
    {
        return $this->belongsTo(User::class, "head_branch_id");
    }

    public function itemAuctions()
    {
        return $this->hasMany(ItemAuction::class, "branch_id");
    }
}
