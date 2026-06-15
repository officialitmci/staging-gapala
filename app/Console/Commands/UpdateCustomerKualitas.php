<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\CustomerKualitas;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class UpdateCustomerKualitas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-customer-kualitas';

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
        $todayFormatted = $today->toDateString();

        Customer::with('kualitas')
            ->select(['id'])
            ->chunkById(100, function ($customers) use ($todayFormatted) {
                foreach ($customers as $customer) {
                    $maxLateLoan = $customer->loans()
                        ->whereNotNull('jatuh_tempo')
                        ->whereNotIn('status', ['lunas', 'pending', 'ditolak'])
                        ->where('jatuh_tempo', '<', $todayFormatted)
                        ->where('is_rewriten_kualitas', false)
                        ->selectRaw('id, DATEDIFF(?, jatuh_tempo) as late_days', [$todayFormatted])
                        ->orderByDesc('late_days')
                        ->first();

                    if (!$maxLateLoan) {
                        continue;
                    }

                    $maxLateDays = (int) ($maxLateLoan?->late_days ?? 0);

                    $newKualitas = match (true) {
                        $maxLateDays <= 10 => 'Lancar',
                        $maxLateDays <= 90 => 'Dalam Perhatian Khusus',
                        $maxLateDays <= 120 => 'Kurang Lancar',
                        $maxLateDays <= 180 => 'Diragukan',
                        default => 'Macet',
                    };
                    $this->info($newKualitas);

                    if ($this->shouldUpdateKualitas($customer, $newKualitas)) {

                        CustomerKualitas::create([
                            'customer_id' => $customer->id,
                            'loan_id' => $maxLateLoan?->id,
                            'kualitas' => $newKualitas,
                        ]);

                        $customer->forceFill([
                            'kualitas' => $newKualitas,
                        ])->save();
                    }
                }
            });

        $this->info('Kualitas customer berhasil diperbarui.');
    }

    private function shouldUpdateKualitas($customer, $newKualitas)
    {
        $currentKualitas = $customer->kualitas?->kualitas ?? 'Lancar';

        $statusLevels = [
            'Lancar' => 1,
            'Dalam Perhatian Khusus' => 2,
            'Kurang Lancar' => 3,
            'Diragukan' => 4,
            'Macet' => 5
        ];

        $currentLevel = $statusLevels[$currentKualitas] ?? 1;
        $newLevel = $statusLevels[$newKualitas] ?? 1;

        $this->info("Customer ID: {$customer->id}, Current Kualitas: {$currentKualitas}, New Kualitas: {$newKualitas}");

        return $newLevel > $currentLevel;
    }
}
