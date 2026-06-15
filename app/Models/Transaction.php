<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Transaction extends Model
{
    use SoftDeletes;

    public const ADMIN_PAYMENT_TYPE_PAID_DIRECT = "paid_direct";
    public const ADMIN_PAYMENT_TYPE_DEDUCTED_FROM_LOAN = "deducted_from_loan";
    public const DISBURSEMENT_METHOD_CASH = "cash";
    public const DISBURSEMENT_METHOD_TRANSFER = "transfer";

    protected $table = "transactions";

    protected $fillable = [
        "branch_id",
        "customer_id",
        "loan_id",
        "invoice_date",
        "number",
        "client_request_id",
        "type",
        "partial_payment_type",
        "transfer_book",
        "disbursement_method",
        "transfer_account_name",
        "transfer_account_number",
        "transfer_bank_name",
        "status_pinjaman",
        "rate_interest",
        "amount_setor",
        "amount_topup",
        "amount_interest",
        "amount_denda",
        "amount_admin",
        "admin_payment_type",
        "amount_pinjaman",
        "total_pelunasan",
        'total_bayar',
        "pawn_scheme_code",
        "denda_dihapus",
        "tanggal_penghapusan_denda",
        "alasan_penghapusan_denda",
        "created_by",
        "updated_by",
    ];

    protected $casts = [
        "invoice_date" => "date",
        "total_rate" => "decimal:2",
        "total_amount" => "decimal:2",
        "denda_dihapus" => "boolean",
        "tanggal_penghapusan_denda" => "date",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            $last = static::whereDate("created_at", today())
                ->orderBy("id", "desc")
                ->first();
            $seq = $last ? intval(substr($last->number, -4)) + 1 : 111;
            $transaction->number =
                "GAP/" . now()->format("Ymd") . "/" . sprintf("%04d", $seq);


            $transaction->amount_interest =
                ($transaction->rate_interest / 100) *
                $transaction->amount_pinjaman;
            $transaction->amount_admin = self::resolveAdminAmount($transaction);
            $transaction->admin_payment_type = self::normalizeAdminPaymentType($transaction->admin_payment_type);
            $transaction->disbursement_method = self::normalizeDisbursementMethod($transaction->disbursement_method);
            $transaction->total_pelunasan = self::resolveTotalPelunasan($transaction);

            $transaction->created_by = Auth::check() ? Auth::id() : null;
            $transaction->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($transaction) {
            $transaction->amount_interest =
                ($transaction->rate_interest / 100) *
                $transaction->amount_pinjaman;
            $transaction->amount_admin = self::resolveAdminAmount($transaction);
            $transaction->admin_payment_type = self::normalizeAdminPaymentType($transaction->admin_payment_type);
            $transaction->disbursement_method = self::normalizeDisbursementMethod($transaction->disbursement_method);
            $transaction->total_pelunasan = self::resolveTotalPelunasan($transaction);
            $transaction->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    private static function resolveAdminAmount(self $transaction): float
    {
        if (
            $transaction->amount_admin !== null &&
            $transaction->amount_admin !== ""
        ) {
            return (float) $transaction->amount_admin;
        }

        return 0;
    }

    public static function normalizeAdminPaymentType(?string $value): string
    {
        return in_array($value, [
            self::ADMIN_PAYMENT_TYPE_PAID_DIRECT,
            self::ADMIN_PAYMENT_TYPE_DEDUCTED_FROM_LOAN,
        ], true)
            ? $value
            : self::ADMIN_PAYMENT_TYPE_PAID_DIRECT;
    }

    public function adminPaymentTypeLabel(): string
    {
        return match ($this->admin_payment_type) {
            self::ADMIN_PAYMENT_TYPE_DEDUCTED_FROM_LOAN => "Potong dari pinjaman",
            default => "Dibayar langsung",
        };
    }

    public static function normalizeDisbursementMethod(?string $value): string
    {
        return in_array($value, [
            self::DISBURSEMENT_METHOD_CASH,
            self::DISBURSEMENT_METHOD_TRANSFER,
        ], true)
            ? $value
            : self::DISBURSEMENT_METHOD_CASH;
    }

    public function disbursementMethodLabel(): string
    {
        return match ($this->disbursement_method) {
            self::DISBURSEMENT_METHOD_TRANSFER => "Transfer",
            default => "Cash",
        };
    }

    private static function resolveTotalPelunasan(self $transaction): float
    {
        $totalPelunasan = (float) $transaction->amount_pinjaman
            + (float) $transaction->amount_interest;

        $isOngoingTopUp = $transaction->type === "topup"
            && $transaction->status_pinjaman !== "lunas";

        if (! $isOngoingTopUp && ! $transaction->denda_dihapus) {
            $totalPelunasan += (float) $transaction->amount_denda;
        }

        return $totalPelunasan;
    }

    public function pawnScheme()
    {
        return $this->belongsTo(PawnScheme::class, "pawn_scheme_code");
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function approval()
    {
        return $this->hasMany(TransactionApproval::class);
    }

    public function pinjamanApproval()
    {
        return $this->hasOne(TransactionApproval::class)->where('type', 'pinjaman');
    }

    public function loanPayments()
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function hasDenda(): bool
    {
        return (float) $this->amount_denda > 0;
    }
}
