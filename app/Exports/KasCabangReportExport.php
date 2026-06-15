<?php

namespace App\Exports;

use App\Exports\Sheets\KasCabangMonthlySheet;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class KasCabangReportExport implements WithMultipleSheets
{
    public function __construct(
        private Collection $logs,
        private Collection $balanceLogs,
        private Carbon $startDate,
        private Carbon $endDate,
        private string $branchLabel,
    ) {
    }

    public function sheets(): array
    {
        $sheets = [];
        $cursor = $this->startDate->copy()->startOfMonth();
        $lastMonth = $this->endDate->copy()->startOfMonth();

        while ($cursor->lte($lastMonth)) {
            $sheetStart = $cursor->copy()->startOfMonth();
            $sheetEnd = $cursor->copy()->endOfMonth();

            if ($sheetStart->lt($this->startDate)) {
                $sheetStart = $this->startDate->copy();
            }

            if ($sheetEnd->gt($this->endDate)) {
                $sheetEnd = $this->endDate->copy();
            }

            $monthLogs = $this->logs
                ->filter(fn ($log) => $log->created_at
                    && $log->created_at->gte($sheetStart)
                    && $log->created_at->lte($sheetEnd))
                ->values();

            $sheets[] = new KasCabangMonthlySheet(
                $monthLogs,
                $this->balanceLogs,
                $cursor->copy(),
                $sheetStart->copy(),
                $sheetEnd->copy(),
                $this->branchLabel,
            );

            $cursor->addMonthNoOverflow();
        }

        return $sheets;
    }
}
