<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use App\Models\ItemAuction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class GenerateAuctionFromLoans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auction:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate auction items from due loans';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        $loans = Loan::with('pawnItem')
            ->whereDate('tanggal_lelang', '<=', $today)
            ->whereDoesntHave('itemAuction')
            ->get();

        DB::transaction(function () use ($loans) {
            foreach ($loans as $loan) {

                if (!$loan->pawnItem) {
                    continue;
                }

                $biayaLelang = ($loan->biaya_lelang_percentage / 100) * $loan->total_pinjaman;
                $totalPelunasan = $loan->total_pelunasan + $biayaLelang;

                $loan->update([
                    'status' => 'lelang',
                    'biaya_lelang' => $biayaLelang,
                    'sisa_pelunasan' => $totalPelunasan,
                ]);

                $loan->pawnItem->update([
                    'status' => 'dilelang'
                ]);

                $loan->transactions()->update([
                    'status_pinjaman' => 'gagal pelunasan'
                ]);

                ItemAuction::create([
                    'loan_id' => $loan->id,
                    'pawn_item_id' => $loan->pawn_item_id,
                    'branch_id' => $loan->branch_id,
                    'tanggal_lelang' => $loan->tanggal_lelang,
                    'nilai_taksiran' => $loan->nilai_taksiran,
                    'total_pelunasan' => $loan->total_pelunasan,
                    'hps' => $loan->hps,
                    'status' => 'siap_lelang',
                    'biaya_lelang' => $biayaLelang,
                ]);
            }
        });

        $this->info('Auction generated successfully.');
    }
}
