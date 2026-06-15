<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerJobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "Petani" => "Rendah",
            "Nelayan" => "Rendah",
            "Peternak" => "Rendah",
            "Pedagang" => "Sedang",
            "Pekerja Lepas" => "Tinggi",
            "PNS" => "Rendah",
            "TNI/Polri" => "Tinggi",
            "Pegawai Swasta" => "Sedang",
            "Wirausaha" => "Tinggi",
            "Wiraswasta" => "Tinggi",
            "BUMN" => "Rendah",
        ];

        foreach ($data as $name => $resiko) {
            \App\Models\CustomerJob::create([
                "name" => $name,
                "resiko" => $resiko,
            ]);
        }
    }
}
