<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "image_path" => "assets/images/money/100000.png",
                "denomination" => 100000,
            ],
            [
                "image_path" => "assets/images/money/75000.png",
                "denomination" => 75000,
            ],
            [
                "image_path" => "assets/images/money/50000.png",
                "denomination" => 50000,
            ],
            [
                "image_path" => "assets/images/money/20000.png",
                "denomination" => 20000,
            ],
            [
                "image_path" => "assets/images/money/10000.png",
                "denomination" => 10000,
            ],
            [
                "image_path" => "assets/images/money/5000.png",
                "denomination" => 5000,
            ],
            [
                "image_path" => "assets/images/money/2000.png",
                "denomination" => 2000,
            ],
            [
                "image_path" => "assets/images/money/1000.png",
                "denomination" => 1000,
            ],
            [
                "image_path" => "assets/images/money/500.png",
                "denomination" => 500,
            ],
            [
                "image_path" => "assets/images/money/200.png",
                "denomination" => 200,
            ],
            [
                "image_path" => "assets/images/money/100.png",
                "denomination" => 100,
            ],
        ];

        foreach ($data as $item) {
            \App\Models\BankNote::create($item);
        }
    }
}
