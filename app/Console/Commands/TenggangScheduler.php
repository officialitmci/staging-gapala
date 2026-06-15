<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenggangScheduler extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:tenggang-scheduler';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menjalankan scheduler untuk mengubah pinjaman yang melewati jatuh tempo menjadi status tenggang';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            DB::beginTransaction();

            $updatedLoans = 0;
            $updatedTransactions = 0;
            $today = now()->toDateString();

            Loan::query()
                ->whereIn('status', ['aktif', 'diperpanjang', 'jatuh tempo'])
                ->whereDate('jatuh_tempo', '<', $today)
                ->with('latestTransaction')
                ->chunkById(100, function ($loans) use (&$updatedLoans, &$updatedTransactions) {
                    foreach ($loans as $loan) {
                        Loan::query()->whereKey($loan->id)->update([
                            'status' => 'tenggang',
                        ]);
                        $updatedLoans++;

                        if ($loan->latestTransaction) {
                            Transaction::query()->whereKey($loan->latestTransaction->id)->update([
                                'status_pinjaman' => 'tenggang',
                            ]);
                            $updatedTransactions++;
                        }
                    }
                });

            DB::commit();

            $this->info("{$updatedLoans} loan dan {$updatedTransactions} transaksi terakhir diubah ke status tenggang.");

            return Command::SUCCESS;
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error(
                'Error in TenggangScheduler: '.$th->getMessage(),
            );

            $this->error('Gagal menjalankan TenggangScheduler.');

            return Command::FAILURE;
        }
    }
}
