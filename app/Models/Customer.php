<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Customer extends Model
{
    use SoftDeletes;

    protected $table = "customers";

    protected $fillable = [
        "name",
        "phone",
        "cif",
        "nik",
        "path_ktp",
        "tanggal_lahir",
        "jenis_kelamin",
        "tujuan_gadai",
        "address_domisili_id",
        "address_ktp_id",
        "email",
        "pekerjaan",
        "sumber_penghasilan",
        "jabatan",
        "sektor_pekerjaan",
        "nama_perusahaan",
        "alamat_perusahaan",
        "penghasilan",
        "name_kontak_darurat",
        "hubungan_kontak_darurat",
        "phone_kontak_darurat",
        "approval_status",
        "is_new",
        "approved_at",
        "approved_by",
        "rejection_reason",
        "pending_data",
        "pending_path_ktp",
        "created_by",
        "updated_by",
    ];

    protected $casts = [
        "tanggal_lahir" => "date",
        "is_new" => "boolean",
        "approved_at" => "datetime",
        "pending_data" => "array",
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function boot(): void
    {
        parent::boot();
        // Event 'creating' berjalan SEBELUM data baru di-insert ke DB
        static::creating(function ($customer) {
            // Generate CIF jika kosong
            if (empty($customer->cif)) {
                $customer->cif = self::generateCif();
            }

            // Set created_by jika kosong
            if (empty($customer->created_by)) {
                $customer->created_by = Auth::check() ? Auth::id() : null;
            }

            // Set updated_by saat create awal
            if (empty($customer->updated_by)) {
                $customer->updated_by = Auth::check() ? Auth::id() : null;
            }
        });

        // Event 'updating' berjalan sebelum data lama di-update
        static::updating(function ($customer) {
            $customer->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    public static function generateCif()
    {
        $bulan = date("m");
        $tahun = date("y");
        $prefix = "G{$tahun}{$bulan}";

        $lastCustomer = self::where("cif", "like", $prefix . "%")
            ->orderBy("cif", "desc")
            ->first();

        $lastCif = $lastCustomer ? $lastCustomer->cif : null;

        $increment = $lastCif ? intval(substr($lastCif, -2)) + 1 : 11;

        return $prefix . str_pad($increment, 3, "0", STR_PAD_LEFT);
    }

    public function kualitas()
    {
        return $this->hasOne(CustomerKualitas::class)->latestOfMany();
    }

    // ... (sisa relasi biarkan sama)
    public function addressDomisili()
    {
        return $this->belongsTo(Address::class, "address_domisili_id");
    }

    public function customerKualitas()
    {
        return $this->hasMany(CustomerKualitas::class);
    }
    public function addressKtp()
    {
        return $this->belongsTo(Address::class, "address_ktp_id");
    }
    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function pekerjaan()
    {
        return $this->belongsTo(CustomerJob::class, "pekerjaan", "name");
    }
}
