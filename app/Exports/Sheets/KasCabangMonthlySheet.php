<?php

namespace App\Exports\Sheets;

use App\Models\LoanPayment;
use App\Models\TransactionLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class KasCabangMonthlySheet implements FromArray, WithTitle, WithColumnWidths, WithEvents, WithStrictNullComparison
{
    private const DATA_START_ROW = 6;
    private const COLUMN_COUNT = 21;
    private const LAST_COLUMN = "U";
    private const TRANSACTION_TYPE_COLUMN = "C";
    private const PAYMENT_METHOD_COLUMN = "S";

    private const MONTH_NAMES = [
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember",
    ];

    private int $totalRow;

    private int $rekapStartRow;

    private bool $balancesPrepared = false;

    private array $rowBalances = [];

    private int $endingPrincipalTotal = 0;

    private int $endingInterestTotal = 0;

    public function __construct(
        private Collection $logs,
        private Collection $balanceLogs,
        private Carbon $month,
        private Carbon $sheetStart,
        private Carbon $sheetEnd,
        private string $branchLabel,
    ) {
        $this->totalRow = self::DATA_START_ROW + $this->logs->count();
        $this->rekapStartRow = $this->totalRow + 2;
    }

    public function title(): string
    {
        $baseTitle = $this->sheetTitleLabel() . " " . $this->branchLabel;
        $title = preg_replace('/[\\\\\\/\\?\\*\\[\\]:]+/', " ", $baseTitle);

        return substr(trim(preg_replace('/\\s+/', " ", $title)), 0, 31);
    }

    public function array(): array
    {
        $rows = [
            $this->row(["PT GADAI PASTI LANCAR"]),
            $this->row([$this->reportHeading()]),
            $this->row([]),
            $this->row([
                "No",
                "Tanggal Transaksi",
                "Jenis Transaksi",
                "Nama Nasabah",
                "No CIF",
                "Barang Jaminan",
                "Bunga %",
                "Tenor Hari",
                "No SBG",
                "Tanggal Jatuh Tempo",
                "Nominal Pinjaman",
                "Biaya Bunga",
                "Pembayaran",
                null,
                null,
                null,
                "Sisa Tagihan",
                null,
                "Alur Kas",
                "Cabang",
                "Keterangan",
            ]),
            $this->row([
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                "Pokok",
                "Perpanjangan (10%)",
                "Denda",
                "Bunga",
                "Pokok",
                "Bunga",
                null,
                null,
                null,
            ]),
        ];

        foreach ($this->logs as $index => $log) {
            $rows[] = $this->buildTransactionRow($log, $index + 1);
        }

        $rows[] = $this->buildTotalRow();
        $rows[] = $this->row([]);

        foreach ($this->buildSummaryRows() as $summaryRow) {
            $rows[] = $summaryRow;
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            "A" => 6,
            "B" => 15,
            "C" => 20,
            "D" => 24,
            "E" => 18,
            "F" => 42,
            "G" => 11,
            "H" => 12,
            "I" => 20,
            "J" => 16,
            "K" => 16,
            "L" => 15,
            "M" => 15,
            "N" => 18,
            "O" => 15,
            "P" => 15,
            "Q" => 16,
            "R" => 15,
            "S" => 14,
            "T" => 20,
            "U" => 36,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                $sheet->mergeCells("A1:D1");
                $sheet->mergeCells("A2:E2");
                foreach (array_merge(range("A", "L"), ["S", "T", "U"]) as $column) {
                    $sheet->mergeCells("{$column}4:{$column}5");
                }
                $sheet->mergeCells("M4:P4");
                $sheet->mergeCells("Q4:R4");
                $sheet->mergeCells("A{$this->totalRow}:J{$this->totalRow}");

                $sheet->freezePane("A6");
                $sheet->getRowDimension(4)->setRowHeight(24);
                $sheet->getRowDimension(5)->setRowHeight(24);

                $sheet->getStyle("A1:" . self::LAST_COLUMN . "2")->getFont()->setBold(true);
                $sheet->getStyle("A1")->getFont()->setSize(14);
                $sheet->getStyle("A2")->getFont()->setSize(12);

                $sheet->getStyle("A4:" . self::LAST_COLUMN . "5")->applyFromArray([
                    "font" => ["bold" => true, "color" => ["rgb" => "111827"]],
                    "fill" => [
                        "fillType" => Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "D9EAD3"],
                    ],
                    "alignment" => [
                        "horizontal" => Alignment::HORIZONTAL_CENTER,
                        "vertical" => Alignment::VERTICAL_CENTER,
                        "wrapText" => true,
                    ],
                    "borders" => [
                        "allBorders" => ["borderStyle" => Border::BORDER_THIN, "color" => ["rgb" => "A3A3A3"]],
                    ],
                ]);

                $sheet->getStyle("M4:P5")->applyFromArray([
                    "fill" => [
                        "fillType" => Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "DDEBF7"],
                    ],
                ]);

                $sheet->getStyle("Q4:R5")->applyFromArray([
                    "fill" => [
                        "fillType" => Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "FCE4D6"],
                    ],
                ]);

                $sheet->getStyle("A4:" . self::LAST_COLUMN . "{$highestRow}")->applyFromArray([
                    "alignment" => [
                        "vertical" => Alignment::VERTICAL_CENTER,
                        "wrapText" => true,
                    ],
                    "borders" => [
                        "allBorders" => ["borderStyle" => Border::BORDER_THIN, "color" => ["rgb" => "D1D5DB"]],
                    ],
                ]);

                $this->applyTransactionTypeCellStyles($sheet);
                $this->applyPaymentMethodCellStyles($sheet);

                $sheet->getStyle("A{$this->totalRow}:" . self::LAST_COLUMN . "{$this->totalRow}")->applyFromArray([
                    "font" => ["bold" => true],
                    "fill" => [
                        "fillType" => Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "FFF2CC"],
                    ],
                ]);

                $sheet->getStyle("A{$this->rekapStartRow}:F{$highestRow}")->applyFromArray([
                    "font" => ["bold" => true],
                ]);

                $sheet->getStyle("K6:R{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

                $sheet->getStyle("F{$this->rekapStartRow}:F{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            },
        ];
    }

    private function applyTransactionTypeCellStyles($sheet): void
    {
        foreach ($this->logs->values() as $index => $log) {
            $row = self::DATA_START_ROW + $index;
            $colors = $this->transactionTypeColors($this->transactionTypeLabel($log));

            $sheet->getStyle(self::TRANSACTION_TYPE_COLUMN . $row)->applyFromArray([
                "font" => [
                    "bold" => true,
                    "color" => ["rgb" => $colors["font"]],
                ],
                "fill" => [
                    "fillType" => Fill::FILL_SOLID,
                    "startColor" => ["rgb" => $colors["fill"]],
                ],
                "alignment" => [
                    "horizontal" => Alignment::HORIZONTAL_CENTER,
                    "vertical" => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }
    }

    private function applyPaymentMethodCellStyles($sheet): void
    {
        foreach ($this->logs->values() as $index => $log) {
            $typeLabel = $this->transactionTypeLabel($log);
            $method = $this->paymentMethodValue($log, $typeLabel);

            if (!$method) {
                continue;
            }

            $colors = $method === "transfer"
                ? ["fill" => "DDEBF7", "font" => "1D4ED8"]
                : ["fill" => "D9EAD3", "font" => "166534"];
            $row = self::DATA_START_ROW + $index;

            $sheet->getStyle(self::PAYMENT_METHOD_COLUMN . $row)->applyFromArray([
                "font" => [
                    "bold" => true,
                    "color" => ["rgb" => $colors["font"]],
                ],
                "fill" => [
                    "fillType" => Fill::FILL_SOLID,
                    "startColor" => ["rgb" => $colors["fill"]],
                ],
                "alignment" => [
                    "horizontal" => Alignment::HORIZONTAL_CENTER,
                    "vertical" => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }
    }

    private function buildTransactionRow(TransactionLog $log, int $number): array
    {
        $this->prepareBalances();

        $transaction = $log->transaction;
        $loan = $transaction?->loan;
        $customer = $loan?->customer ?? $transaction?->customer;
        $typeLabel = $this->transactionTypeLabel($log);
        $paymentMethodLabel = $this->paymentMethodLabel($log, $typeLabel);
        $rateInterest = $transaction?->rate_interest ?? $loan?->rate_loan_interest;
        $principalAmount = (int) $log->amount_pinjaman + (int) $log->amount_topup;
        $remainingPrincipal = (int) data_get($this->rowBalances, "{$log->id}.principal", 0);
        $remainingInterest = (int) data_get($this->rowBalances, "{$log->id}.interest", 0);
        $interestAmount = $this->expenseInterestAmount($log, $principalAmount, $rateInterest);

        return $this->row([
            $number,
            $this->dateValue($log->created_at),
            $typeLabel,
            $customer?->name ?? "-",
            $customer?->cif ?? "-",
            $this->collateralDescription($loan?->pawnItem),
            $rateInterest !== null ? (float) $rateInterest : null,
            $loan?->loan_period_days,
            $loan?->no_sbg ?? "-",
            $this->dateValue($loan?->jatuh_tempo),
            in_array($typeLabel, ["GADAI", "TOPUP"], true) ? $this->amountOrNull($principalAmount) : null,
            in_array($typeLabel, ["GADAI", "TOPUP"], true) ? $this->amountOrNull($interestAmount) : null,
            in_array($typeLabel, ["PELUNASAN", "LELANG"], true) ? $this->amountOrNull((int) $log->amount_pinjaman) : null,
            $typeLabel === "PERPANJANGAN" ? $this->amountOrNull((int) $log->amount_pinjaman) : null,
            $this->amountOrNull((int) $log->amount_denda),
            $this->amountOrNull((int) $log->amount_bunga),
            $this->shouldShowRunningBalance($typeLabel) ? $this->amountOrNull($remainingPrincipal) : null,
            $this->shouldShowRunningBalance($typeLabel) ? $this->amountOrNull($remainingInterest) : null,
            $paymentMethodLabel,
            $log->branch?->name ?? "-",
            $this->notes($log),
        ]);
    }

    private function buildTotalRow(): array
    {
        $this->prepareBalances();

        $row = array_fill(0, self::COLUMN_COUNT, null);
        $row[0] = "TOTAL";

        foreach (range("K", "P") as $column) {
            $row[ord($column) - ord("A")] = $this->totalFormula($column);
        }

        $row[16] = $this->amountOrNull($this->endingPrincipalTotal);
        $row[17] = $this->amountOrNull($this->endingInterestTotal);

        return $row;
    }

    private function buildSummaryRows(): array
    {
        $periodLabel = $this->periodLabel();
        $periodSubject = $this->isFullMonthPeriod()
            ? "Bulan {$periodLabel}"
            : "Periode {$periodLabel}";
        $hasLogs = $this->logs->isNotEmpty();
        $otherIncome = $hasLogs ? $this->otherIncomeTotal() : null;
        $totalCashRow = $this->rekapStartRow + 6;
        $runningPrincipalRow = $totalCashRow + 2;
        $runningInterestRow = $runningPrincipalRow + 1;

        return [
            $this->summaryRow("Kas Kantor Cabang {$this->branchLabel}"),
            $this->summaryRow("Kas Keluar {$periodSubject}", $hasLogs ? "=K{$this->totalRow}" : null),
            $this->summaryRow("Pembayaran Pokok Pinjaman", $hasLogs ? "=M{$this->totalRow}+N{$this->totalRow}" : null),
            $this->summaryRow("Pendapatan Bunga", $hasLogs ? "=P{$this->totalRow}" : null),
            $this->summaryRow("Denda Keterlambatan", $hasLogs ? "=O{$this->totalRow}" : null),
            $this->summaryRow("Pendapatan Lain", $otherIncome),
            $this->summaryRow("Total Kas Outlet {$periodLabel}", $hasLogs ? "=SUM(F" . ($this->rekapStartRow + 1) . ":F" . ($this->rekapStartRow + 5) . ")" : null),
            $this->row([]),
            $this->summaryRow("Piutang Berjalan", $hasLogs ? "=Q{$this->totalRow}" : null),
            $this->summaryRow("Bunga Berjalan", $hasLogs ? "=R{$this->totalRow}" : null),
            $this->summaryRow("Total", $hasLogs ? "=F{$runningPrincipalRow}+F{$runningInterestRow}" : null),
        ];
    }

    private function summaryRow(string $label, int|string|null $amount = null): array
    {
        $row = array_fill(0, self::COLUMN_COUNT, null);
        $row[1] = $label;
        $row[4] = ":";
        $row[5] = $amount;

        return $row;
    }

    private function totalFormula(string $column): int|string|null
    {
        if ($this->logs->isEmpty()) {
            return null;
        }

        return "=SUM({$column}" . self::DATA_START_ROW . ":{$column}" . ($this->totalRow - 1) . ")";
    }

    private function prepareBalances(): void
    {
        if ($this->balancesPrepared) {
            return;
        }

        $displayLogIds = $this->logs
            ->pluck("id")
            ->map(fn ($id) => (string) $id)
            ->flip();
        $states = [];
        $displayStates = [];

        $this->balanceLogs
            ->filter(fn ($log) => $log->created_at && Carbon::parse($log->created_at)->lte($this->sheetEnd))
            ->sortBy(fn ($log) => Carbon::parse($log->created_at)->format("YmdHis") . str_pad((string) $log->id, 20, "0", STR_PAD_LEFT))
            ->each(function (TransactionLog $log) use (&$states, &$displayStates, $displayLogIds) {
                $loanKey = $this->loanKey($log);

                if (!$loanKey) {
                    return;
                }

                $hasState = array_key_exists($loanKey, $states);
                $states[$loanKey] = $this->applyLedgerLog(
                    $log,
                    $states[$loanKey] ?? ["principal" => 0, "interest" => 0, "rate" => null],
                    $hasState,
                );

                if ($displayLogIds->has((string) $log->id)) {
                    $this->rowBalances[$log->id] = $states[$loanKey];
                    $displayStates[$loanKey] = $states[$loanKey];
                }
            });

        $this->endingPrincipalTotal = (int) collect($displayStates)->sum(fn ($state) => max(0, (int) $state["principal"]));
        $this->endingInterestTotal = (int) collect($displayStates)->sum(fn ($state) => max(0, (int) $state["interest"]));
        $this->balancesPrepared = true;
    }

    private function applyLedgerLog(TransactionLog $log, array $state, bool $hasState): array
    {
        $typeLabel = $this->transactionTypeLabel($log);
        $rateInterest = $this->rateInterest($log);

        if ($rateInterest !== null) {
            $state["rate"] = $rateInterest;
        }

        if (!$hasState && in_array($typeLabel, ["PERPANJANGAN", "PELUNASAN", "LELANG"], true)) {
            $state = $this->seedStateFromTransaction($log, $state);
        }

        if ($typeLabel === "GADAI") {
            $state["principal"] = max(0, (int) $state["principal"] + (int) $log->amount_pinjaman);
            $state["interest"] = $this->runningInterest($state);

            return $state;
        }

        if ($typeLabel === "TOPUP") {
            $topupAmount = (int) $log->amount_topup ?: (int) $log->amount_pinjaman;
            $state["principal"] = max(0, (int) $state["principal"] + $topupAmount);
            $state["interest"] = $this->runningInterest($state);

            return $state;
        }

        if ($typeLabel === "PERPANJANGAN") {
            $state["principal"] = max(0, (int) $state["principal"] - (int) $log->amount_pinjaman);
            $state["interest"] = $this->runningInterest($state);

            return $state;
        }

        if (in_array($typeLabel, ["PELUNASAN", "LELANG"], true)) {
            $state["principal"] = max(0, (int) $state["principal"] - (int) $log->amount_pinjaman);
            $state["interest"] = max(0, (int) $state["interest"] - (int) $log->amount_bunga);

            if ($typeLabel === "PELUNASAN" || $state["principal"] === 0) {
                $state["principal"] = 0;
                $state["interest"] = 0;
            }

            return $state;
        }

        if ($log->type === "income") {
            $state["principal"] = max(0, (int) $state["principal"] - (int) $log->amount_pinjaman);
            $state["interest"] = max(0, (int) $state["interest"] - (int) $log->amount_bunga);
        }

        return $state;
    }

    private function seedStateFromTransaction(TransactionLog $log, array $state): array
    {
        $transaction = $log->transaction;
        $loan = $transaction?->loan;
        $principal = (int) ($transaction?->amount_pinjaman ?? $loan?->total_pinjaman ?? 0);

        if ($principal <= 0) {
            return $state;
        }

        $state["principal"] = $principal;
        $state["rate"] = $this->rateInterest($log) ?? $state["rate"];
        $state["interest"] = $this->runningInterest($state);

        return $state;
    }

    private function runningInterest(array $state): int
    {
        $principal = max(0, (int) $state["principal"]);
        $rate = $state["rate"];

        if ($principal <= 0 || $rate === null) {
            return 0;
        }

        return (int) round($principal * ((float) $rate / 100));
    }

    private function loanKey(TransactionLog $log): ?string
    {
        $transaction = $log->transaction;
        $loan = $transaction?->loan;

        if ($loan?->id) {
            return "loan:" . $loan->id;
        }

        if ($loan?->no_sbg) {
            return "sbg:" . $loan->no_sbg;
        }

        if ($transaction?->loan_id) {
            return "loan:" . $transaction->loan_id;
        }

        return $log->transaction_id ? "transaction:" . $log->transaction_id : null;
    }

    private function rateInterest(TransactionLog $log): ?float
    {
        $transaction = $log->transaction;
        $loan = $transaction?->loan;
        $rate = $transaction?->rate_interest ?? $loan?->rate_loan_interest ?? null;

        return $rate !== null && $rate !== "" ? (float) $rate : null;
    }

    private function expenseInterestAmount(TransactionLog $log, int $principalAmount, ?float $rateInterest): int
    {
        if ($principalAmount <= 0) {
            return 0;
        }

        if ($rateInterest !== null) {
            return (int) round($principalAmount * ($rateInterest / 100));
        }

        return (int) ($log->transaction?->amount_interest ?? $log->transaction?->loan?->total_bunga ?? 0);
    }

    private function shouldShowRunningBalance(string $typeLabel): bool
    {
        return in_array($typeLabel, ["GADAI", "TOPUP", "PERPANJANGAN"], true);
    }

    private function transactionTypeLabel(TransactionLog $log): string
    {
        $transaction = $log->transaction;

        if ((int) $log->amount_cetak_sbg > 0) {
            return "CETAK SBG";
        }

        if ((int) $log->amount_lelang > 0) {
            return "LELANG";
        }

        if ($log->type === "expense") {
            return (int) $log->amount_topup > 0 ? "TOPUP" : "GADAI";
        }

        if ($transaction?->status_pinjaman === "lunas") {
            return "PELUNASAN";
        }

        if ((int) $log->amount_pinjaman > 0 || (int) $log->amount_bunga > 0 || (int) $log->amount_denda > 0) {
            return "PERPANJANGAN";
        }

        return "KAS MASUK";
    }

    private function transactionTypeColors(string $typeLabel): array
    {
        return match ($typeLabel) {
            "GADAI" => ["fill" => "FCE4D6", "font" => "9A3412"],
            "TOPUP" => ["fill" => "EADCF8", "font" => "6B21A8"],
            "PERPANJANGAN" => ["fill" => "DDEBF7", "font" => "1D4ED8"],
            "PELUNASAN" => ["fill" => "B7E1CD", "font" => "166534"],
            "LELANG" => ["fill" => "FFF2CC", "font" => "7A5200"],
            "CETAK SBG" => ["fill" => "D9EAD3", "font" => "166534"],
            default => ["fill" => "E5E7EB", "font" => "374151"],
        };
    }

    private function paymentMethodLabel(TransactionLog $log, string $typeLabel): ?string
    {
        return match ($this->paymentMethodValue($log, $typeLabel)) {
            "cash" => "Cash",
            "transfer" => "Transfer",
            default => null,
        };
    }

    private function paymentMethodValue(TransactionLog $log, string $typeLabel): ?string
    {
        if ($typeLabel === "GADAI") {
            $method = $log->transaction?->disbursement_method
                ?: $log->transaction?->loan?->disbursement_method;

            if (!$method && $log->transaction?->loan?->is_cash === false) {
                $method = "transfer";
            }

            return in_array($method, ["cash", "transfer"], true) ? $method : "cash";
        }

        if (!in_array($typeLabel, ["PELUNASAN", "PERPANJANGAN"], true)) {
            return null;
        }

        $method = $this->loanPaymentForLog($log, $typeLabel)?->payment_method;

        if (!$method && $log->transaction?->transfer_book) {
            $method = "transfer";
        }

        return in_array($method, ["cash", "transfer"], true) ? $method : null;
    }

    private function loanPaymentForLog(TransactionLog $log, string $typeLabel): ?LoanPayment
    {
        $transaction = $log->transaction;

        if (!$transaction) {
            return null;
        }

        $expectedPaymentType = $typeLabel === "PELUNASAN" ? "full" : "partial";
        $payments = collect($transaction->loanPayments ?? []);

        if ($payments->isEmpty()) {
            $payments = collect($transaction->loan?->loanPayments ?? [])
                ->where("transaction_id", $transaction->id);
        }

        $payments = $payments
            ->filter(fn ($payment) => $payment->payment_type === $expectedPaymentType)
            ->sortByDesc(fn ($payment) => $payment->id ?? 0)
            ->values();

        return $payments->first();
    }

    private function collateralDescription($pawnItem): string
    {
        if (!$pawnItem) {
            return "-";
        }

        if (!empty($pawnItem->description)) {
            return $pawnItem->description;
        }

        if ($pawnItem->item) {
            return trim(collect([
                $pawnItem->item->brand?->name,
                $pawnItem->item->name,
                $pawnItem->item->specification,
            ])->filter()->implode(" "));
        }

        if ($pawnItem->goldItem) {
            return $pawnItem->goldItem->name;
        }

        if ($pawnItem->vehicleItem) {
            return trim(collect([
                $pawnItem->vehicleItem->brand,
                $pawnItem->vehicleItem->name,
            ])->filter()->implode(" "));
        }

        return "-";
    }

    private function notes(TransactionLog $log): string
    {
        $typeLabel = $this->transactionTypeLabel($log);
        $paymentMethodLabel = $this->paymentMethodLabel($log, $typeLabel);
        $notes = collect([
            "Admin" => (int) $log->amount_admin,
            "Asuransi" => (int) $log->amount_asuransi,
            "Penitipan" => (int) $log->amount_penitipan_barang,
            "Setor" => (int) $log->amount_setor,
            "Cetak SBG" => (int) $log->amount_cetak_sbg,
            "Lelang" => (int) $log->amount_lelang,
            "Kelebihan Nasabah" => (int) $log->amount_kelebihan_nasabah,
            "Lain-lain" => (int) $log->amount_lain,
        ])
            ->filter(fn ($amount) => $amount > 0)
            ->map(fn ($amount, $label) => "{$label}: " . $this->rupiah($amount))
            ->values()
            ->implode("; ");

        if ($paymentMethodLabel) {
            $notes = trim($notes . ($notes ? "; " : "") . "Alur kas: {$paymentMethodLabel}");
        } elseif ($log->transaction?->transfer_book) {
            $notes = trim($notes . ($notes ? "; " : "") . "Alur kas: Transfer");
        }

        if ($typeLabel === "GADAI" && $this->paymentMethodValue($log, $typeLabel) === "transfer") {
            $transferAccount = $this->transferAccountDescription($log);

            if ($transferAccount) {
                $notes = trim($notes . ($notes ? "; " : "") . "Rekening transfer: {$transferAccount}");
            }
        }

        return $notes;
    }

    private function transferAccountDescription(TransactionLog $log): ?string
    {
        $transaction = $log->transaction;
        $loan = $transaction?->loan;
        $accountName = $transaction?->transfer_account_name ?: $loan?->transfer_account_name;
        $accountNumber = $transaction?->transfer_account_number ?: $loan?->transfer_account_number;
        $bankName = $transaction?->transfer_bank_name ?: $loan?->transfer_bank_name;

        $description = trim(collect([
            $accountName,
            $accountNumber,
            $bankName ? "({$bankName})" : null,
        ])->filter()->implode(" "));

        return $description !== "" ? $description : null;
    }

    private function otherIncomeTotal(): int
    {
        return (int) $this->logs->sum(function ($log) {
            return (int) $log->amount_admin
                + (int) $log->amount_asuransi
                + (int) $log->amount_penitipan_barang
                + (int) $log->amount_setor
                + (int) $log->amount_cetak_sbg
                + (int) $log->amount_lelang
                + (int) $log->amount_kelebihan_nasabah
                + (int) $log->amount_lain;
        });
    }

    private function amountOrNull(int $amount): ?int
    {
        return $amount > 0 ? $amount : null;
    }

    private function dateValue($date): ?string
    {
        return $date ? Carbon::parse($date)->format("d/m/Y") : null;
    }

    private function sheetTitleLabel(): string
    {
        if ($this->isFullMonthPeriod()) {
            return $this->monthName($this->month);
        }

        if ($this->sheetStart->isSameDay($this->sheetEnd)) {
            return $this->sheetStart->format("j") . " " . $this->monthName($this->sheetStart);
        }

        if ($this->sheetStart->isSameMonth($this->sheetEnd)) {
            return $this->sheetStart->format("j") . "-" . $this->sheetEnd->format("j") . " " . $this->monthName($this->sheetStart);
        }

        return $this->sheetStart->format("j") . " " . $this->monthName($this->sheetStart)
            . " - " . $this->sheetEnd->format("j") . " " . $this->monthName($this->sheetEnd);
    }

    private function reportHeading(): string
    {
        $periodType = $this->isFullMonthPeriod() ? "BULAN" : "PERIODE";

        return "LAPORAN {$periodType} " . strtoupper($this->periodLabel()) . " CABANG " . strtoupper($this->branchLabel);
    }

    private function periodLabel(): string
    {
        if ($this->isFullMonthPeriod()) {
            return $this->monthLabel();
        }

        if ($this->sheetStart->isSameDay($this->sheetEnd)) {
            return $this->sheetStart->format("j") . " " . $this->monthName($this->sheetStart) . " " . $this->sheetStart->format("Y");
        }

        if ($this->sheetStart->isSameMonth($this->sheetEnd)) {
            return $this->sheetStart->format("j") . "-" . $this->sheetEnd->format("j") . " " . $this->monthName($this->sheetStart) . " " . $this->sheetStart->format("Y");
        }

        return $this->sheetStart->format("j") . " " . $this->monthName($this->sheetStart) . " " . $this->sheetStart->format("Y")
            . " - " . $this->sheetEnd->format("j") . " " . $this->monthName($this->sheetEnd) . " " . $this->sheetEnd->format("Y");
    }

    private function isFullMonthPeriod(): bool
    {
        return $this->sheetStart->isSameDay($this->month->copy()->startOfMonth())
            && $this->sheetEnd->isSameDay($this->month->copy()->endOfMonth());
    }

    private function monthLabel(): string
    {
        return $this->monthName($this->month) . " " . $this->month->format("Y");
    }

    private function monthName(Carbon $date): string
    {
        return self::MONTH_NAMES[(int) $date->format("n")];
    }

    private function rupiah(int $amount): string
    {
        return "Rp " . number_format($amount, 0, ",", ".");
    }

    private function row(array $values): array
    {
        return array_pad($values, self::COLUMN_COUNT, null);
    }
}
