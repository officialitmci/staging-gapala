<?php

namespace Database\Seeders;

use App\Models\GoldItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GoldItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $goldCategoryId = 2;

        $dataEmas = [
            [
                "name" => "Emas Batangan",
            ],
            [
                "name" => "Kalung Emas",
            ],
            [
                "name" => "Cincin Emas",
            ],
            [
                "name" => "Gelang Emas",
            ],
        ];

        foreach ($dataEmas as $data) {
            GoldItem::create([
                "name" => $data["name"],
                "category_id" => $goldCategoryId,
            ]);
        }
    }
}
