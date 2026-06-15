<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class LoanDetailBreakdownService
{
    public static function calculate(
        array $loan,
        array $interestPayments,
    ): array {
        $principal = (int) ($loan["total_pinjaman"] ?? 0);
        $adminFee = (int) round((float) ($loan["biaya_admin"] ?? 0));
        $totalRepayment = (int) ($loan["total_pelunasan"] ?? 0);
        $totalInterest = max(0, $totalRepayment - $principal);

        $interestPaidRaw = (int) round(
            array_sum(
                array_map(static fn($v) => (float) $v, $interestPayments),
            ),
        );
        $interestPaid = max(0, $interestPaidRaw);
        $interestRemaining = max(0, $totalInterest - $interestPaid);

        $interestPaidForProgress = min($interestPaid, $totalInterest);
        $interestProgressPercent =
            $totalInterest > 0
                ? min(
                    100,
                    (int) round(
                        ($interestPaidForProgress / $totalInterest) * 100,
                    ),
                )
                : 0;

        $interestType = (string) ($loan["tipe_perhitungan_bunga"] ?? "tenor");
        $tenorDays = (int) ($loan["loan_period_days"] ?? 0);
        $frequencyDays = (int) ($loan["frequency_period_days"] ?? 0);
        $totalRate = (float) ($loan["rate_loan_interest"] ?? 0);
        $ratePerFrequency = (float) ($loan["rate_frequency_interest"] ?? 0);

        $scheduleFrequencyDays =
            $interestType === "frekuensi" && $frequencyDays > 0
                ? $frequencyDays
                : 30;
        $periodCount = 1;
        if ($tenorDays > 0 && $scheduleFrequencyDays > 0) {
            $periodCount = (int) ceil($tenorDays / $scheduleFrequencyDays);
            if ($periodCount <= 0) {
                $periodCount = 1;
            }
        }

        $principalParts = self::splitAmount($principal, $periodCount);
        $interestParts = self::splitAmount($totalInterest, $periodCount);

        $paidPeriods = 0;
        if ($totalInterest <= 0) {
            $paidPeriods = min(count($interestPayments), $periodCount);
        } else {
            $remainingPaid = $interestPaid;
            foreach ($interestParts as $amount) {
                if ($amount <= 0) {
                    break;
                }
                if ($remainingPaid < $amount) {
                    break;
                }
                $paidPeriods++;
                $remainingPaid -= $amount;
            }
        }

        $principalPaid = (int) array_sum(
            array_slice($principalParts, 0, $paidPeriods),
        );
        $principalRemaining = max(0, $principal - $principalPaid);
        $remainingPayment = $principalRemaining + $interestRemaining;

        $loanDate = self::toCarbonOrNull($loan["tanggal_pinjaman"] ?? null);
        $dueDateLimit = self::toCarbonOrNull($loan["jatuh_tempo"] ?? null);

        $schedule = [];
        for ($i = 1; $i <= $periodCount; $i++) {
            $principalAmount = (int) ($principalParts[$i - 1] ?? 0);
            $interestAmount = (int) ($interestParts[$i - 1] ?? 0);

            $dueDate = null;
            if ($loanDate && $dueDateLimit) {
                $candidate = $loanDate
                    ->copy()
                    ->addDays($scheduleFrequencyDays * $i);
                $dueDate = $candidate->greaterThan($dueDateLimit)
                    ? $dueDateLimit
                    : $candidate;
            }

            $isFrequency = $interestType === "frekuensi" && $frequencyDays > 0;
            $scheduleDays = $isFrequency ? $scheduleFrequencyDays : null;
            $label = $isFrequency
                ? self::frequencyLabel($scheduleFrequencyDays)
                : "Tenor";

            $schedule[] = [
                "period" => $i,
                "tenor_days" => $tenorDays,
                "frequency_days" => $scheduleDays,
                "frequency_label" => $label,
                "principal_amount" => $principalAmount,
                "interest_amount" => $interestAmount,
                "repayment_amount" => $principalAmount + $interestAmount,
                "due_date" => $dueDate?->toDateString(),
            ];
        }

        return [
            "summary" => [
                "principal" => $principal,
                "principal_paid" => $principalPaid,
                "principal_remaining" => $principalRemaining,
                "admin_fee" => $adminFee,
                "total_interest" => $totalInterest,
                "total_repayment" => $totalRepayment,
                "interest_paid" => $interestPaid,
                "interest_remaining" => $interestRemaining,
                "remaining_payment" => $remainingPayment,
                "interest_progress_percent" => $interestProgressPercent,
                "interest_type" => $interestType,
                "tenor_days" => $tenorDays,
                "frequency_days" => $frequencyDays,
                "rate_total" => $totalRate,
                "rate_per_frequency" => $ratePerFrequency,
                "installments_total" => $periodCount,
                "installments_paid" => $paidPeriods,
            ],
            "schedule" => $schedule,
        ];
    }

    private static function splitAmount(int $amount, int $parts): array
    {
        if ($parts <= 0) {
            return [$amount];
        }

        $base = (int) floor($amount / $parts);
        $result = [];
        for ($i = 1; $i <= $parts; $i++) {
            $result[] =
                $i === $parts ? max(0, $amount - $base * ($parts - 1)) : $base;
        }

        return $result;
    }

    private static function frequencyLabel(int $frequencyDays): string
    {
        if ($frequencyDays >= 28) {
            return "Bulanan";
        }

        if ($frequencyDays >= 7) {
            return "Mingguan";
        }

        return "Harian";
    }

    private static function toCarbonOrNull($value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value);
        }

        if (is_string($value) && trim($value) !== "") {
            return Carbon::parse($value);
        }

        return null;
    }
}
