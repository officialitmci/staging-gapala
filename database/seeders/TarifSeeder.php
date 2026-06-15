<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tarif::create([
            "masa_tenggang_days" => 14,
            "pelunasan_min_perpanjang_percentage" => 10.0,
            "biaya_cetak_ulang_sbg" => 10_000,
        ]);
    }
}
