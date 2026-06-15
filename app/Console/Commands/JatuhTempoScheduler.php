<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JatuhTempoScheduler extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "app:jatuh-tempo-scheduler";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Menjalankan scheduler untuk memeriksa transaksi yang jatuh tempo setiap hari pada pukul 00:00";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            DB::beginTransaction();


            $loans = Loan::query()
                ->whereIn("status", ["diperpanjang", "aktif"])
                ->whereDate("jatuh_tempo", now()->toDateString())
                ->get();
        

            foreach ($loans as $loan) {
                
                Loan::where("id", $loan->id)->update([
                    'status' => 'jatuh tempo',
                ]);

                $transaction = Transaction::where("loan_id", $loan->id)->latest()->first();
                $transaction->update([
                    "status_pinjaman" => "jatuh tempo",
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error($e->getMessage());
        }
    }
}
