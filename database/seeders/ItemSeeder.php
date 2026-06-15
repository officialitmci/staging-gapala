<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => "Iphone",
                "category_id" => 3,
                "items" => [
                    [
                        "name" => "Iphone 13 Pro Max",
                        "specification" =>
                            "Layar 6.7 inci, RAM 6GB, penyimpanan 128GB, kamera belakang triple 12MP.",
                        "price" => 9000000,
                    ],
                    [
                        "name" => "Iphone 13 Pro",
                        "specification" =>
                            "Layar 6.7 inci, RAM 6GB, penyimpanan 128GB, kamera belakang triple 12MP.",
                        "price" => 8000000,
                    ],
                    [
                        "name" => "Iphone 13",
                        "specification" =>
                            "Layar 6.7 inci, RAM 6GB, penyimpanan 128GB, kamera belakang triple 12MP.",
                        "price" => 7000000,
                    ],
                    [
                        "name" => "Iphone 16 Pro MAX",
                        "specification" =>
                            "Layar 6.7 inci, RAM 8GB, penyimpanan 256GB, kamera belakang triple 12MP.",
                        "price" => 18_200_000,
                    ],
                ],
            ],
            [
                "name" => "Samsung",
                "category_id" => 3,
                "items" => [
                    [
                        "name" => "Samsung S22 Ultra",
                        "specification" =>
                            "Layar 6.7 inci, RAM 8GB, penyimpanan 128GB, kamera belakang triple 12MP.",
                        "price" => 7000000,
                    ],
                ],
            ],
            [
                "name" => "Oppo",
                "category_id" => 3,
                "items" => [
                    [
                        "name" => "Oppo Find X5 Pro",
                        "specification" =>
                            "Layar 6.7 inci, RAM 8GB, penyimpanan 128GB, kamera belakang triple 12MP.",
                        "price" => 4000000,
                    ],
                ],
            ],
            [
                "name" => "Sony",
                "category_id" => 1,
                "items" => [
                    [
                        "name" => "TV Sony 55 Inch",
                        "specification" =>
                            "Resolusi 4K UHD, Smart TV dengan akses ke aplikasi streaming.",
                        "price" => 7000000,
                    ],
                ],
            ],
        ];

        foreach ($data as $subCategory) {
            $brand = Brand::create([
                "name" => $subCategory["name"],
                "category_id" => $subCategory["category_id"],
            ]);

            foreach ($subCategory["items"] as $item) {
                Item::create([
                    "name" => $item["name"],
                    "specification" => $item["specification"],
                    "price" => $item["price"],
                    "brand_id" => $brand->id,
                ]);
            }
        }
    }
}
