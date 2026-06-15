<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'image',
        'name',
        'is_active',
        'is_gold',
        'is_vehicle',
        'pawn_scheme_code',
        'tipe_perhitungan_bunga',
        'patok_taksiran_max_percentage',
        'plafon_pinjaman_max_percentage',
        'biaya_admin_percentage',
        'biaya_asuransi_percentage',
        'denda_keterlambatan_percentage',
        'denda_keterlambatan_perpanjangan_percentage',
        'biaya_lelang_percentage',
        'biaya_titip_percentage',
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

        static::creating(function ($category) {
            $category->name = trim(strtolower($category->name));
            $category->created_by = Auth::check() ? Auth::user()->id : null;
            $category->updated_by = Auth::check() ? Auth::user()->id : null;
        });

        static::updating(function ($category) {
            $category->updated_by = Auth::check() ? Auth::user()->id : null;
        });
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function loanInterestRates()
    {
        return $this->hasMany(LoanInterestRate::class);
    }

    public function frequencies()
    {
        return $this->hasMany(Frequency::class);
    }

    public function pawnScheme()
    {
        return $this->belongsTo(PawnScheme::class, "pawn_scheme_code", "code");
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    public function goldItems()
    {
        return $this->hasMany(GoldItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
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
