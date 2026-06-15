<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            // Handphone
            [
                "category_id" => 3,
                "name" => "A",
                "title" => "Grade A (90% ke atas)",
                "hps_percentage" => 0,
                "is_default" => true,
                "description" =>
                    "<ul><li>Kondisi seperti baru</li><li>Masa garansi aktif</li><li>Kelengkapan semua ada</li><li>Tidak ada baret / dent</li><li>jika ada dent dan baret maka masuk Grade B</li></ul>",
            ],
            [
                "category_id" => 3,
                "name" => "B",
                "title" => "Grade B (80% sd 90%)",
                "hps_percentage" => -10.0,
                "is_default" => false,
                "description" =>
                    "<ul><li>Kondisi normal dan terawat</li><li>Masa garansi habis</li><li>Kelengkapan ada / tidak ada sebagian</li><li>Jika ada dent dan baret maka masuk ke Grade C</li></ul>",
            ],
            [
                "category_id" => 3,
                "name" => "C",
                "title" => "Grade C (70% sd 80%)",
                "hps_percentage" => -20.0,
                "is_default" => false,
                "description" =>
                    "<ul><li>Kondisi ada minus minor / tidak fatal</li><li>Garansi tidak ada</li><li>Ada sebagian kelangkapan</li></ul>",
            ],
            [
                "category_id" => 3,
                "name" => "D",
                "title" => "Grade D (60% sd 70%)",
                "hps_percentage" => -50.0,
                "is_default" => false,
                "description" =>
                    "<ul><li>Tidak ada box</li></li><li>Garansi tidak ada</li><li>Ada sebagian kelangkapan</li></ul>",
            ],

            // Laptop
            [
                "category_id" => 4,
                "name" => "A",
                "title" => "Grade A (90% ke atas)",
                "hps_percentage" => 0,
                "is_default" => true,
                "description" =>
                    "<ul><li>Kondisi seperti baru</li><li>Masa garansi aktif</li><li>Kelengkapan semua ada</li><li>Tidak ada baret / dent</li><li>Jika ada dent dan baret maka masuk Grade B</li></ul>",
            ],
            [
                "category_id" => 4,
                "name" => "B",
                "title" => "Grade B (80% sd 90%)",
                "hps_percentage" => 0,
                "is_default" => false,
                "description" =>
                    "<ul><li>Kondisi normal dan terawat</li><li>Masa garansi habis</li><li>Kelengkapan ada / tidak ada sebagian</li><li>Jika ada dent dan baret maka masuk Grade C</li></ul>",
            ],
            [
                "category_id" => 4,
                "name" => "C",
                "title" => "Grade C (70% sd 80%)",
                "hps_percentage" => -20.0,
                "is_default" => false,
                "description" =>
                    "<ul><li>Kondisi baret/fisik kurang</li><li>Masa garansi tidak ada</li><li>Kelengkapan ada / tidak ada sebagian</li></ul>",
            ],
        ];

        foreach ($grades as $grade) {
            Grade::create($grade);
        }
    }
}
