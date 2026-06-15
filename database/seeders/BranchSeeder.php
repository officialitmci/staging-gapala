<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => "Polisi Istimewa",
                "balance" => 0,
                "kas_cabang" => 550000000,
                "code" => "SBY_001",
                "is_head_office" => true,
                "status" => "close",
                "address" => "Jl. Polisi Istimewa No. 21, Surabaya",
                "phone" => "031-1234567",
                "location_id" => 1,
                "longitude" => "112.74134076895459",
                "latitude" => "-7.280505331856828",
            ],
            [
                "name" => "Rungkut",
                "balance" => 0,
                "is_head_office" => false,
                "status" => "close",
                "address" => "Jl. Raya Rungkut Menanggal No. 20, Surabaya",
                "phone" => "031-7654321",
                "location_id" => 1,
                "longitude" => "112.76794740621239",
                "latitude" => "-7.3351590469969015",
            ],
            [
                "name" => "Manukan",
                "balance" => 0,
                "is_head_office" => false,
                "status" => "close",
                "address" => "Jl. Manukan Tengah Raya 6J, Surabaya",
                "phone" => "031-2345678",
                "location_id" => 1,
                "longitude" => "112.66371407503871",
                "latitude" => "-7.264971014651499",
            ],
        ];

        foreach ($data as $item) {
            $item["code"] = Branch::generateCode();
            Branch::create($item);
        }
    }
}
