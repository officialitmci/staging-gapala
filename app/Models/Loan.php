<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\SbgPrintAudit;
use App\Models\SbgQuotaTopup;

class Loan extends Model
{
    use SoftDeletes;

    public const ADMIN_PAYMENT_TYPE_PAID_DIRECT = "paid_direct";
    public const ADMIN_PAYMENT_TYPE_DEDUCTED_FROM_LOAN = "deducted_from_loan";
    public const DISBURSEMENT_METHOD_CASH = "cash";
    public const DISBURSEMENT_METHOD_TRANSFER = "transfer";

    protected $table = "loans";

    protected $fillable = [
        "tanggal_pinjaman",
        "jatuh_tempo",
        "tanggal_lelang",
        "no_sbg",
        "customer_id",
        "quota_print_sbg",
        "branch_id",
        "pawn_item_id",
        "rate_loan_interest",
        "rate_frequency_interest",
        "loan_period_days",
        "frequency_period_days",
        "tipe_perhitungan_bunga",
        "is_nego",
        "status",
        "total_bunga",
        "biaya_lelang",
        "total_denda",
        "total_pinjaman",
        "total_pelunasan",
        "total_awal_pinjaman",
        "sisa_pelunasan",
        "biaya_admin",
        "admin_payment_type",
        "hps",
        "nilai_taksiran",
        "is_cash",
        "disbursement_method",
        "transfer_account_name",
        "transfer_account_number",
        "transfer_bank_name",
        "patok_taksiran_percentage",
        "plafon_pinjaman_percentage",
        "biaya_asuransi_percentage",
        "denda_keterlambatan_percentage",
        "denda_keterlambatan_perpanjangan_percentage",
        "biaya_lelang_percentage",
        "biaya_titip_percentage",
        "is_rewriten_kualitas",
        "created_by",
        "updated_by",
        "approved_at",
    ];

    protected $casts = [
        "tanggal_pinjaman" => "date",
        "jatuh_tempo" => "date",
        "tanggal_lelang" => "date",
        "is_cash" => "boolean",
        "is_nego" => "boolean",
        "status" => "string",
        "rate_loan_interest" => "decimal:2",
        "rate_frequency_interest" => "decimal:2",
        "patok_taksiran_percentage" => "decimal:2",
        "plafon_pinjaman_percentage" => "decimal:2",
        "biaya_asuransi_percentage" => "decimal:2",
        "denda_keterlambatan_percentage" => "decimal:2",
        "denda_keterlambatan_perpanjangan_percentage" => "decimal:2",
        "biaya_lelang_percentage" => "decimal:2",
        "biaya_titip_percentage" => "decimal:2",
        "total_awal_pinjaman" => "integer",
        "approved_at" => "datetime",
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            $loan->no_sbg = self::generateNoSbg();
            $loan->biaya_admin = self::resolveAdminAmount($loan);
            $loan->admin_payment_type = self::normalizeAdminPaymentType($loan->admin_payment_type);
            $loan->disbursement_method = self::normalizeDisbursementMethod($loan->disbursement_method);
            $loan->is_cash = $loan->disbursement_method === self::DISBURSEMENT_METHOD_CASH;
            $loan->total_bunga =
                ($loan->rate_loan_interest / 100) * $loan->total_pinjaman;
            $loan->total_pelunasan =
                $loan->total_pinjaman + $loan->total_bunga;
            $loan->sisa_pelunasan = $loan->total_pelunasan;
            $loan->total_awal_pinjaman = $loan->total_pinjaman;
            $loan->created_by = Auth::check() ? Auth::id() : null;
            $loan->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::created(function ($loan) {
            if ($loan->shouldCreateKualitasRecord($loan->status)) {
                CustomerKualitas::create([
                    "customer_id" => $loan->customer_id,
                    "loan_id" => $loan->id,
                    "kualitas" => "Lancar",
                ]);
            }
        });

        static::updating(function ($loan) {
            $loan->biaya_admin = self::resolveAdminAmount($loan);
            $loan->admin_payment_type = self::normalizeAdminPaymentType($loan->admin_payment_type);
            $loan->disbursement_method = self::normalizeDisbursementMethod($loan->disbursement_method);
            $loan->is_cash = $loan->disbursement_method === self::DISBURSEMENT_METHOD_CASH;
            $loan->total_bunga =
                ($loan->rate_loan_interest / 100) * $loan->total_pinjaman;
            $loan->total_pelunasan =
                $loan->total_pinjaman +
                $loan->total_bunga +
                $loan->total_denda +
                $loan->biaya_lelang;
            $loan->updated_by = Auth::check() ? Auth::id() : null;
        });
    }

    private static function resolveAdminAmount(self $loan): float
    {
        if ($loan->biaya_admin !== null && $loan->biaya_admin !== "") {
            return (float) $loan->biaya_admin;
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

    public function isAdminDeductedFromLoan(): bool
    {
        return $this->admin_payment_type === self::ADMIN_PAYMENT_TYPE_DEDUCTED_FROM_LOAN;
    }

    public function netDisbursementAmount(): int
    {
        $principal = (int) ($this->total_pinjaman ?? 0);

        if (! $this->isAdminDeductedFromLoan()) {
            return $principal;
        }

        return max(0, $principal - (int) round((float) ($this->biaya_admin ?? 0)));
    }

    public function shouldCreateKualitasRecord()
    {
        return ! CustomerKualitas::where("customer_id", $this->customer_id)
            ->exists();
    }

    public static function generateNoSbg()
    {
        $branchCode =
            Branch::where("id", Auth::user()->branch_id)->value("code") ??
            "001";

        $lastLoan = "GPL" . $branchCode . date("Y");

        $lastNoSbg = $lastLoan
            ? Loan::where("no_sbg", "like", $lastLoan . "%")
                ->latest()
                ->value("no_sbg")
            : null;

        $lastNumber = $lastNoSbg ? (int) substr($lastNoSbg, -3) : 110;

        $nextNumber = $lastNumber + 1;

        return $lastLoan . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
    }

    public function minAmountPaymentPerpanjangan()
    {
        if ($this->isGoldCollateral()) {
            return $this->goldShortfallAmount() + $this->extensionChargesAmount();
        }

        return $this->total_pinjaman * 0.1 + $this->total_bunga;
    }

    public function minAmountPaymentDendaPelunasan() {
        if ($this->denda_dihapus) {
            return $this->total_pinjaman + $this->total_bunga;
        }
        $dendaAmount = $this->total_pinjaman * $this->denda_keterlambatan_percentage / 100;

        return $this->total_pinjaman + $this->total_bunga + $dendaAmount;
    }

    public function minAmountPaymentDendaPerpanjangan() {
        if ($this->denda_dihapus) {
            return $this->minAmountPaymentPerpanjangan();
        }
        if ($this->isGoldCollateral()) {
            return $this->goldShortfallAmount() + $this->extensionChargesAmount(true);
        }

        return $this->total_pinjaman * 0.1 + $this->extensionChargesAmount(true);
    }

    public function isGoldCollateral(): bool
    {
        return (bool) ($this->pawnItem?->goldItem?->category?->is_gold ?? false);
    }

    public function getDendaDihapusAttribute(): bool
    {
        return (bool) $this->transactions()
            ->latest()
            ->first()
            ?->denda_dihapus ?? false;
    }

    public function extensionChargesAmount(bool $includeLateFine = false): int
    {
        $charges = (int) $this->total_bunga;

        if ($includeLateFine && !$this->denda_dihapus) {
            $charges += $this->extensionLateFineAmount();
        }

        return $charges;
    }

    public function extensionLateFineAmount(): int
    {
        return (int) round($this->total_pinjaman * ((float) $this->denda_keterlambatan_perpanjangan_percentage / 100));
    }

    public function selisihHargaEmas(): int
    {
        return (int) $this->goldShortfallAmount() + (int) $this->goldTopUpBaseAmount();
    }

    public function goldPriceInfo(): ?array
    {
        if (!$this->pawnItem?->goldItem) {
            return null;
        }

        $weightGram = $this->pawnItem?->weight
            ? ((float) $this->pawnItem->weight / 100)
            : 0;

        $initialPricePerGram = (int) ($this->pawnItem?->gold_price_per_gram ?? 0);
        $initialTotalPrice = (int) round($initialPricePerGram * $weightGram);

        $latestPriceGold = PriceGold::query()
            ->when(
                $this->pawnItem?->carat_type,
                fn($q) => $q->where("carat_type", $this->pawnItem?->carat_type)
            )
            ->latest()
            ->first();

        $latestPricePerGram = (int) ($latestPriceGold->price_per_gram ?? 0);
        $latestTotalPrice = (int) round($latestPricePerGram * $weightGram);
        $differencePerGram = $latestPricePerGram - $initialPricePerGram;
        $differenceTotal = $latestTotalPrice - $initialTotalPrice;

        return [
            "is_updated" => $latestPriceGold?->date_by_tokoemas
                && !Carbon::parse($latestPriceGold->date_by_tokoemas)->isBefore(today()),
            "carat_type" => $this->pawnItem?->carat_type ?? "-",
            "weight_gram" => $weightGram,
            "initial_price_per_gram" => $initialPricePerGram,
            "initial_total_price" => $initialTotalPrice,
            "latest_price_per_gram" => $latestPricePerGram,
            "latest_total_price" => $latestTotalPrice,
            "difference_per_gram" => $differencePerGram,
            "difference_total" => $differenceTotal,
            "status" => $differenceTotal > 0 ? "up" : ($differenceTotal < 0 ? "down" : "same"),
        ];
    }

    public function goldShortfallAmount(): int
    {
        $differenceTotal = (int) data_get($this->goldPriceInfo(), "difference_total", 0);

        return $differenceTotal < 0 ? abs($differenceTotal) : 0;
    }

    public function goldTopUpBaseAmount(): int
    {
        $differenceTotal = (int) data_get($this->goldPriceInfo(), "difference_total", 0);

        return $differenceTotal > 0 ? $differenceTotal : 0;
    }

    public function goldTopUpNetAmount(bool $includeLateFine = false): int
    {
        return max(0, $this->goldTopUpBaseAmount() - $this->extensionChargesAmount($includeLateFine));
    }

    public function totalPelunasan(){
        return (int) $this->total_pelunasan;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function pawnItem()
    {
        return $this->belongsTo(PawnItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function updater()
    {
        return $this->belongsTo(User::class, "updated_by");
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function latestTransaction()
    {
        return $this->hasOne(Transaction::class)->latestOfMany();
    }

    public function approvals()
    {
        return $this->hasManyThrough(
            TransactionApproval::class,
            Transaction::class,
            "loan_id",
            "transaction_id",
            "id",
            "id",
        );
    }

    public function latestRejectedApproval()
    {
        return $this->hasOneThrough(
            TransactionApproval::class,
            Transaction::class,
            "loan_id",
            "transaction_id",
            "id",
            "id",
        )
            ->where("transaction_approvals.status", TransactionApproval::STATUS_REJECTED)
            ->latest("transaction_approvals.rejected_at");
    }

    public function loanBankNotes()
    {
        return $this->hasMany(LoanBankNote::class);
    }

    public function loanPayments()
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function itemAuction()
    {
        return $this->hasOne(ItemAuction::class);
    }

    public function sbgAudits(){
        return $this->hasMany(SbgPrintAudit::class);
    }

    public function sbgQuotaTopups()
    {
        return $this->hasMany(SbgQuotaTopup::class);
    }

}
