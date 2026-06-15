<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixGoldPricePerGramPerpanjanganSeeder extends Seeder
{
    /**
     * Fix gold_price_per_gram on pawn_items for gold loans that were approved
     * via perpanjangan but didn't get their gold price updated.
     *
     * The correct gold_price_per_gram is reverse-calculated from the
     * amount_setor (selisih harga emas) stored in the transaction at the
     * time of perpanjangan, using the formula:
     *
     *   amount_setor = round(old_ppg * weight_gram) - round(new_ppg * weight_gram)
     *   new_ppg = (round(old_ppg * weight_gram) - amount_setor) / weight_gram
     *
     * If amount_setor = 0, it means the gold price was the same or higher,
     * so we cannot determine the exact price from amount_setor alone.
     * In that case we skip (the current gold_price_per_gram is still valid
     * as a lower bound).
     *
     * Safe to re-run (idempotent).
     */
    public function run(): void
    {
        // Find all gold pawn_items with approved perpanjangan transactions.
        // We need the latest perpanjangan approval per loan to get the
        // amount_setor at that time.

        $rows = DB::table('pawn_items')
            ->join('loans', 'loans.pawn_item_id', '=', 'pawn_items.id')
            ->join('transactions', 'transactions.loan_id', '=', 'loans.id')
            ->join('transaction_approvals', 'transaction_approvals.transaction_id', '=', 'transactions.id')
            ->where('transaction_approvals.type', 'perpanjang')
            ->where('transaction_approvals.status', 'approved')
            ->whereNotNull('pawn_items.carat_type')
            ->where('pawn_items.carat_type', '!=', '')
            ->select([
                'pawn_items.id as pawn_item_id',
                'pawn_items.weight',
                'pawn_items.carat_type',
                'pawn_items.gold_price_per_gram as current_ppg',
                'loans.id as loan_id',
                'loans.no_sbg',
                'transactions.id as transaction_id',
                'transactions.amount_setor',
                'transaction_approvals.approved_at',
            ])
            ->orderBy('transaction_approvals.approved_at', 'desc')
            ->get();

        if ($rows->isEmpty()) {
            $this->command->info('No gold pawn_items with perpanjangan approvals found.');
            return;
        }

        // Group by pawn_item_id and take only the latest perpanjangan per pawn_item
        $latestPerPawnItem = $rows->groupBy('pawn_item_id')->map(fn ($group) => $group->first());

        $this->command->info("Found {$latestPerPawnItem->count()} pawn_item(s) to check.");

        $updated = 0;
        $skipped = 0;

        foreach ($latestPerPawnItem as $row) {
            $weight = (int) $row->weight;
            $weightGram = $weight / 100;
            $currentPpg = (int) $row->current_ppg;
            $amountSetor = (int) $row->amount_setor;

            if ($weightGram <= 0) {
                $this->command->warn("  - PawnItem #{$row->pawn_item_id} (SBG: {$row->no_sbg}): Weight is 0, skipped.");
                $skipped++;
                continue;
            }

            if ($amountSetor <= 0) {
                // amount_setor = 0 means gold price was same or higher at perpanjangan time.
                // We can't determine the exact price, so skip.
                $this->command->line("  - PawnItem #{$row->pawn_item_id} (SBG: {$row->no_sbg}): amount_setor = 0 (harga emas tidak turun), skipped.");
                $skipped++;
                continue;
            }

            // Reverse calculate:
            // amount_setor = round(current_ppg * weight_gram) - round(new_ppg * weight_gram)
            // => round(new_ppg * weight_gram) = round(current_ppg * weight_gram) - amount_setor
            // => new_ppg = (round(current_ppg * weight_gram) - amount_setor) / weight_gram

            $oldTotal = (int) round($currentPpg * $weightGram);
            $newTotal = $oldTotal - $amountSetor;

            if ($newTotal <= 0) {
                $this->command->warn("  - PawnItem #{$row->pawn_item_id} (SBG: {$row->no_sbg}): Calculated new total <= 0 (oldTotal={$oldTotal}, amount_setor={$amountSetor}), skipped.");
                $skipped++;
                continue;
            }

            $newPpg = (int) round($newTotal / $weightGram);

            if ($newPpg === $currentPpg) {
                $this->command->line("  - PawnItem #{$row->pawn_item_id} (SBG: {$row->no_sbg}): Already correct ({$currentPpg}), skipped.");
                $skipped++;
                continue;
            }

            DB::table('pawn_items')
                ->where('id', $row->pawn_item_id)
                ->update(['gold_price_per_gram' => $newPpg]);

            $updated++;

            $this->command->line("  - PawnItem #{$row->pawn_item_id} (SBG: {$row->no_sbg}): {$currentPpg} -> {$newPpg} (amount_setor: {$amountSetor}, weight: {$weightGram}g)");

            Log::info('FixGoldPricePerGramPerpanjanganSeeder: Updated pawn_item.', [
                'pawn_item_id' => $row->pawn_item_id,
                'loan_id' => $row->loan_id,
                'no_sbg' => $row->no_sbg,
                'carat_type' => $row->carat_type,
                'old_ppg' => $currentPpg,
                'new_ppg' => $newPpg,
                'amount_setor' => $amountSetor,
                'weight_gram' => $weightGram,
                'transaction_id' => $row->transaction_id,
                'approved_at' => $row->approved_at,
            ]);
        }

        $this->command->info("Done. Updated {$updated} pawn_item(s), skipped {$skipped}.");
    }
}
