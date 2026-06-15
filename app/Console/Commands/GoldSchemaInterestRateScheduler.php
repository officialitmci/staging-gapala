<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GoldSchemaInterestRateScheduler extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "app:gold-schema-interest-rate-scheduler";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Menjalankan scheduler untuk memperbarui suku bunga pada skema emas setiap hari pada pukul 00:00";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            Log::info("berjalan");
            //code...
            DB::beginTransaction();
            $loans = Loan::query()
                ->where("tipe_perhitungan_bunga", "frekuensi")
                ->where("rate_frequency_interest", "!=", null)
                ->whereHas("transactions", function ($query) {
                    $query->where("status_pinjaman", "aktif");
                })
                ->get();

            foreach ($loans as $loan) {

                if ($this->shouldAddInterestRateToday($loan)) {
                    $bungaBerubah =
                        $loan->rate_loan_interest + $loan->rate_frequency_interest;


                    Log::info($bungaBerubah);
                    $loan->update([
                        "rate_loan_interest" => $bungaBerubah,
                    ]);

                    $loan->transactions()->latest()->first()->update([
                        "rate_interest" => $bungaBerubah,
                    ]);
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error(
                "Error in GoldSchemaInterestRateScheduler: " .
                    $th->getMessage(),
            );
        }
    }

    private function shouldAddInterestRateToday($loan)
    {
        $taggalPinjaman = $loan->tanggal_pinjaman;
        $today = now();
        $tanggalJatuhTempo = $loan->tanggal_jatuh_tempo;

        if ($tanggalJatuhTempo > $today) {
            return false;
        }

        $diffDay = $taggalPinjaman->diff($today)->days;

        return ($diffDay > 0 &&
            $diffDay % $loan->frequency_period_days === 0) || $diffDay === 0;
    }
}
