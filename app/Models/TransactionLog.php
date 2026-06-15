<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TransactionLog extends Model
{
    protected $fillable = [
        'transaction_id',
        'branch_id',
        'type',

        'amount_pinjaman',
        'amount_topup',

        'amount_bunga',
        'amount_admin',
        'amount_asuransi',
        'amount_penitipan_barang',
        'amount_setor',
        'amount_denda',
        'amount_cetak_sbg',
        'amount_lelang',
        'amount_kelebihan_nasabah',
        'amount_lain',
        'amount_total',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];


    protected static function boot()
    {
        parent::boot();

        function sum($transactionLog) {

            $amount_total = 0;

            if($transactionLog->type == 'expense') {
                $amount_total = $transactionLog->amount_pinjaman + $transactionLog->amount_topup;
            }

            if($transactionLog->type == 'income') {
                $amount_total =$transactionLog->amount_pinjaman + $transactionLog->amount_bunga + $transactionLog->amount_admin + $transactionLog->amount_asuransi    +$transactionLog->amount_penitipan_barang + $transactionLog->amount_setor + $transactionLog->amount_denda + $transactionLog->amount_cetak_sbg   +$transactionLog->amount_lelang + $transactionLog->amount_kelebihan_nasabah + $transactionLog->amount_lain;
            }

            return $amount_total;
        }

        static::creating(function ($transactionLog) {
            $transactionLog->created_by = Auth::user()->id;
            $transactionLog->updated_by = Auth::user()->id;


            if($transactionLog->type == 'expense') {
                $transactionLog->amount_total = sum($transactionLog);
            }

            if($transactionLog->type == 'income') {
                $transactionLog->amount_total = sum($transactionLog);
            }
        });

        static::updating(function ($transactionLog) {
            $transactionLog->updated_by = Auth::check() ? Auth::id() : $transactionLog->updated_by;
        });
    }

    public static function recordAdminFee(Transaction $transaction, ?Loan $loan = null): ?self
    {
        $loan ??= $transaction->loan;
        $adminAmount = (int) round((float) (
            $transaction->amount_admin ?: ($loan?->biaya_admin ?? 0)
        ));

        if ($adminAmount <= 0) {
            return null;
        }

        $branchId = (int) ($transaction->branch_id ?: ($loan?->branch_id ?? 0));

        if ($branchId <= 0) {
            return null;
        }

        $existingLog = static::query()
            ->where('transaction_id', $transaction->id)
            ->where('type', 'income')
            ->where('amount_admin', $adminAmount)
            ->where('amount_pinjaman', 0)
            ->where('amount_bunga', 0)
            ->where('amount_setor', 0)
            ->where('amount_denda', 0)
            ->first();

        if ($existingLog) {
            return $existingLog;
        }

        $log = static::create([
            'transaction_id' => $transaction->id,
            'branch_id' => $branchId,
            'type' => 'income',
            'amount_admin' => $adminAmount,
        ]);

        Branch::incrementGadaiPaymentReceipt('cash', $branchId, $adminAmount);

        return $log;
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
