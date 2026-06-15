<?php

namespace App\Console\Commands;

use App\Models\AuctionProfit;
use App\Models\Branch;
use App\Models\TransactionLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReleaseKelebihanNasabah extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:release-kelebihan-nasabah';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        $auctionProvit = AuctionProfit::whereNotNull('freeze_end')
            ->whereDate('freeze_end', $today)
            ->where('amount_kelebihan', '>', 0)
            ->where('status', 'frozen')
            ->get();

        DB::transaction(function () use ($auctionProvit, $today) {
            foreach ($auctionProvit as $ap) {
                $branch = Branch::lockForUpdate()->find($ap->branch_id);

                if (!$branch) {
                    continue;
                }

                $branch->increment('kelebihan_nasabah', $ap->amount_kelebihan);

                $ap->update([
                    'kelebihan_released_at' => $today,
                    'status' => 'available',
                ]);
            }
        });

        $this->info('Release kelebihan nasabah berhasil dijalankan.');
    }
}
