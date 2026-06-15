<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Frequency;
use App\Models\FrequencyInterestRate;
use App\Models\LoanInterestRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => "Elektronik",
                "image" => "/assets/images/categories/elektronik.png",
                "patok_taksiran_max_percentage" => 65.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "loan_interest_rates" => [
                    [
                        "rate" => 1.5,
                        "duration_days" => 7,
                    ],
                    [
                        "rate" => 3,
                        "duration_days" => 15,
                    ],
                    [
                        "rate" => 6,
                        "duration_days" => 30,
                    ],
                ],
            ],
            [
                "name" => "Emas",
                "patok_taksiran_max" => 75.0,
                "plafon_pinjaman_max" => 95.0,
                "image" => "/assets/images/categories/emas.png",
                "patok_taksiran_max_percentage" => 65.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "frequencies" => [
                    [
                        "rate" => 1.0,
                        "duration_days" => 120,
                        "frequency_interest_rates" => [
                            [
                                "rate" => 0.8,
                                "duration_days" => 7,
                            ],
                            [
                                "rate" => 1.5,
                                "duration_days" => 15,
                            ],
                            [
                                "rate" => 2.8,
                                "duration_days" => 30,
                            ],
                        ],
                    ],
                ],
            ],
            [
                "name" => "Handphone",
                "description" => "Buatan 2 tahun terakhir",
                "patok_taksiran_max" => 75.0,
                "plafon_pinjaman_max" => 95.0,

                "image" => "/assets/images/categories/handphone.png",
                "patok_taksiran_max_percentage" => 75.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "loan_interest_rates" => [
                    [
                        "rate" => 1.5,
                        "duration_days" => 7,
                    ],
                    [
                        "rate" => 3,
                        "duration_days" => 15,
                    ],
                    [
                        "rate" => 6,
                        "duration_days" => 30,
                    ],
                ],
            ],
            [
                "name" => "Laptop",
                "patok_taksiran_max" => 55.0,
                "plafon_pinjaman_max" => 95.0,

                "image" => "/assets/images/categories/laptop.png",
                "patok_taksiran_max_percentage" => 55.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "loan_interest_rates" => [
                    [
                        "rate" => 1.5,
                        "duration_days" => 7,
                    ],
                    [
                        "rate" => 3,
                        "duration_days" => 15,
                    ],
                    [
                        "rate" => 6,
                        "duration_days" => 30,
                    ],
                ],
            ],
            [
                "name" => "Motor",
                "patok_taksiran_max" => 55.0,
                "plafon_pinjaman_max" => 95.0,
                "image" => "/assets/images/categories/motor.png",
                "patok_taksiran_max_percentage" => 55.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                 "frequencies" => [
                    [
                        "rate" => 1.0,
                        "duration_days" => 120,
                        "frequency_interest_rates" => [
                            [
                                "rate" => 0.8,
                                "duration_days" => 7,
                            ],
                            [
                                "rate" => 1.5,
                                "duration_days" => 15,
                            ],
                            [
                                "rate" => 2.8,
                                "duration_days" => 30,
                            ],
                        ],
                    ],
                ],
            ],
            [
                "name" => "Mobil",
                "patok_taksiran_max" => 55.0,
                "plafon_pinjaman_max" => 95.0,
                "image" => "/assets/images/categories/mobil.png",
                "patok_taksiran_max_percentage" => 55.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "frequencies" => [
                    [
                        "rate" => 1.0,
                        "duration_days" => 120,
                        "frequency_interest_rates" => [
                            [
                                "rate" => 0.8,
                                "duration_days" => 7,
                            ],
                            [
                                "rate" => 1.5,
                                "duration_days" => 15,
                            ],
                            [
                                "rate" => 2.8,
                                "duration_days" => 30,
                            ],
                        ],
                    ],
                ],
            ],
            [
                "name" => "Sepeda",
                "patok_taksiran_max" => 50.0,
                "plafon_pinjaman_max" => 95.0,
                "image" => "/assets/images/categories/sepeda.png",
                "patok_taksiran_max_percentage" => 50.0,
                "plafon_pinjaman_max_percentage" => 95.0,
                "biaya_admin_percentage" => 0,
                "biaya_asuransi_percentage" => 0,
                "denda_keterlambatan_percentage" => 5.0,
                "denda_keterlambatan_perpanjangan_percentage" => 3.0,
                "biaya_lelang_percentage" => 20.0,
                "biaya_titip_percentage" => 0.0,
                "loan_interest_rates" => [
                    [
                        "rate" => 1.5,
                        "duration_days" => 7,
                    ],
                    [
                        "rate" => 3,
                        "duration_days" => 15,
                    ],
                    [
                        "rate" => 6,
                        "duration_days" => 30,
                    ],
                ],
            ],
        ];

        foreach ($data as $category) {
            $isEmas = $category["name"] == "Emas";
            $isVehicle = in_array($category["name"], ["Motor", "Mobil"]);
            $data = Category::create([
                "name" => $category["name"],
                "tipe_perhitungan_bunga" =>
                    $category["name"] == isset($category['frequencies']) ? "frekuensi" : "tenor",
                "pawn_scheme_code" =>
                    $category["name"] == "Emas"
                        ? "gold_weight_based"
                        : "hps_grade_based",
                "is_active" => true,
                "is_gold" => $isEmas,
                "is_vehicle" => $isVehicle,
                "image" => $category["image"],
                "patok_taksiran_max_percentage" =>
                    $category["patok_taksiran_max_percentage"],
                "plafon_pinjaman_max_percentage" =>
                    $category["plafon_pinjaman_max_percentage"],
                "biaya_admin_percentage" => $category["biaya_admin_percentage"],
                "biaya_asuransi_percentage" =>
                    $category["biaya_asuransi_percentage"],
                "denda_keterlambatan_percentage" =>
                    $category["denda_keterlambatan_percentage"],
                "denda_keterlambatan_perpanjangan_percentage" =>
                    $category["denda_keterlambatan_perpanjangan_percentage"],
                "biaya_lelang_percentage" =>
                    $category["biaya_lelang_percentage"],
                "biaya_titip_percentage" => $category["biaya_titip_percentage"],
            ]);

            if (isset($category["loan_interest_rates"])) {
                foreach (
                    $category["loan_interest_rates"]
                    as $loan_interest_rate
                ) {
                    LoanInterestRate::create([
                        "category_id" => $data->id,
                        "rate" => $loan_interest_rate["rate"],
                        "duration_days" => $loan_interest_rate["duration_days"],
                    ]);
                }
            }

            if (isset($category["frequencies"])) {
                foreach ($category["frequencies"] as $frequency) {
                    $frequencies = Frequency::create([
                        "category_id" => $data->id,
                        "duration_days" => $frequency["duration_days"],
                    ]);

                    if (isset($frequency["frequency_interest_rates"])) {
                        foreach ($frequency["frequency_interest_rates"] as $f) {
                            FrequencyInterestRate::create([
                                "frequency_id" => $frequencies->id,
                                "rate" => $f["rate"],
                                "duration_days" => $f["duration_days"],
                            ]);
                        }
                    }
                }
            }
        }
    }
}
