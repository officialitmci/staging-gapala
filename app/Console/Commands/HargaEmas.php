<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Browsershot\Browsershot;
use App\Services\GoldPriceService;

class HargaEmas extends Command
{
    protected $signature = "harga-emas";
    protected $description = "Scraping harga emas dari tokoemas.co.id";

    public function handle()
    {
        $this->info("Mengambil data harga emas...");

        $service = app(GoldPriceService::class);
        $service->scrapeAndSave(1); // SYSTEM USER

        $this->info("Harga emas berhasil diperbarui.");
        return Command::SUCCESS;
    }
}
