<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => "Surabaya",
                "province" => "Jawa Timur",
                "city" => "Surabaya",
                "code" => "SBY",
            ],
            [
                "name" => "Jakarta",
                "province" => "DKI Jakarta",
                "city" => "Jakarta",
                "code" => "JKT",
            ],
            [
                "name" => "Bandung",
                "province" => "Jawa Barat",
                "city" => "Bandung",
                "code" => "BDG",
            ],
        ];

        foreach ($data as $item) {
            \App\Models\Location::create($item);
        }
    }
}
