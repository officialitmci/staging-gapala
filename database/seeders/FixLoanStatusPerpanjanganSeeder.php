<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixLoanStatusPerpanjanganSeeder extends Seeder
{
    /**
     * Fix loan status for loans that were approved via perpanjangan transactions.
     *
     * Previously, the approve() logic set all perpanjangan loans to 'aktif'.
     * This seeder corrects them to 'diperpanjang'.
     *
     * Safe to re-run (idempotent): only updates loans still marked 'aktif'
     * whose latest approved approval is of type 'perpanjang'.
     */
    public function run(): void
    {
        // Find loans that are currently 'aktif' but their latest approved
        // transaction approval is of type 'perpanjang' (not 'pinjaman' or 'topup').
        //
        // Join path: loans -> transactions -> transaction_approvals
        //
        // We use a subquery to get the latest approved approval per loan,
        // then filter for type = 'perpanjang'.

        $loansToFix = DB::table('loans')
            ->where('loans.status', 'aktif')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('transaction_approvals')
                    ->join('transactions', 'transactions.id', '=', 'transaction_approvals.transaction_id')
                    ->whereColumn('transactions.loan_id', 'loans.id')
                    ->where('transaction_approvals.status', 'approved')
                    ->where('transaction_approvals.type', 'perpanjang')
                    // Ensure this is the latest approved approval for this loan
                    ->whereNotExists(function ($sub) {
                        $sub->select(DB::raw(1))
                            ->from('transaction_approvals as ta2')
                            ->join('transactions as t2', 't2.id', '=', 'ta2.transaction_id')
                            ->whereColumn('t2.loan_id', 'transactions.loan_id')
                            ->where('ta2.status', 'approved')
                            ->whereColumn('ta2.approved_at', '>', 'transaction_approvals.approved_at');
                    });
            })
            ->get(['id', 'no_sbg', 'status']);

        if ($loansToFix->isEmpty()) {
            $this->command->info('No loans need to be fixed. All statuses are correct.');
            return;
        }

        $this->command->info("Found {$loansToFix->count()} loan(s) to fix from 'aktif' to 'diperpanjang'.");

        $updated = 0;

        foreach ($loansToFix as $loan) {
            DB::table('loans')
                ->where('id', $loan->id)
                ->update(['status' => 'diperpanjang']);

            $updated++;

            $this->command->line("  - Loan #{$loan->id} (SBG: {$loan->no_sbg}): aktif -> diperpanjang");

            Log::info('FixLoanStatusPerpanjanganSeeder: Updated loan status.', [
                'loan_id' => $loan->id,
                'no_sbg' => $loan->no_sbg,
                'old_status' => 'aktif',
                'new_status' => 'diperpanjang',
            ]);
        }

        $this->command->info("Done. Updated {$updated} loan(s).");
    }
}
