<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlokasiUangKelebihan extends Model
{
    protected $table = 'alokasi_uang_kelebihan';

    public $timestamps = false;

    protected $fillable = [
        'branch_id',
        'jumlah_uang',
        'keterangan',
        'approved_by',
        'approved_at',
        'created_at',
        'created_by',
    ];

    protected $casts = [
        'jumlah_uang' => 'decimal:2',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
