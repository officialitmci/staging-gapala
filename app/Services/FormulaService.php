<?php

namespace App\Services;

class FormulaService
{
    public static function calculatePercentageValue($base, $percentage)
    {
        return $base * ($percentage / 100);
    }

    public static function applyPercentage($base, $percentage)
    {
        return $base + self::calculatePercentageValue($base, $percentage);
    }

    public static function calculateTaksiran($hpsAfterGrade, $patokPercentage)
    {
        return $hpsAfterGrade * ($patokPercentage / 100);
    }

    public static function calculateMaxLoan($nilaiTaksiran, $plafonPercentage)
    {
        return $nilaiTaksiran * ($plafonPercentage / 100);
    }

    public static function roundDownToBase($value, $base = 10000)
    {
        if ($base <= 0) {
            return 0;
        }

        return floor($value / $base) * $base;
    }

    public static function calculateGoldEstimate(
        $caratValue,
        $goldPrice,
        $weight,
    ) {
        return $goldPrice * $weight;
    }

    public static function calculateGoldMaxLoan($estimate, $loanPlafondRatio)
    {
        return $estimate * $loanPlafondRatio;
    }

    public static function calculateAdminFee($loanAmount, $adminPercentage)
    {
        return $loanAmount * ($adminPercentage / 100);
    }

    public static function calculateInterestAmount($principal, $ratePercentage)
    {
        return self::calculatePercentageValue($principal, $ratePercentage);
    }

    public static function calculateTotalRepayment(
        $principal,
        $interestAmount,
        $adminFee = 0,
    ) {
        return $principal + $interestAmount + $adminFee;
    }

    public static function calculateTotalRepaymentByTenorFrequency(
        $principal,
        $interestAmount,
        $tenorDays,
        $frequencyDays,
        $adminFee,
    ) {
        if ($tenorDays <= 0 || $frequencyDays <= 0) {
            return null;
        }

        return $principal +
            $interestAmount * ($tenorDays / $frequencyDays) +
            $adminFee;
    }

    public static function calculatePaymentsCount($periodDays, $frequencyDays)
    {
        if ($frequencyDays <= 0) {
            return 0;
        }

        return $periodDays / $frequencyDays;
    }

    public static function calculateTotalRate($paymentsCount, $ratePercentage)
    {
        return $paymentsCount * $ratePercentage;
    }

    public static function calculateHpsGradeBased(
        $hps,
        $grade,
        $patok_taksiran,
        $plafon_pinjaman,
    ) {
        return $hps * $grade * $patok_taksiran * $plafon_pinjaman;
    }

    public static function calculateGoldWeightBased(
        $carat,
        $harga_emas,
        $berat,
        $plafon_pinjaman,
    ) {
        return $harga_emas * $berat * $plafon_pinjaman;
    }

    public static function calculateRepaymentPerFrequency(
        $rateFrequencyInterest,
        $loanAmount,
        $adminFee = 0,
    ) {
        return $loanAmount +
            ($rateFrequencyInterest * $loanAmount) / 100 +
            $adminFee;
    }
}
