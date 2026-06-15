<?php

namespace Database\Seeders;

use App\Models\PawnScheme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PawnSchemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        PawnScheme::create([
            "name" => "HPS Grade Based",
            "code" => PawnScheme::generateCode("HPS Grade Based"),
            "description" => "(HPS x Grade) x Patok Taksiran x Plafon Pinjaman",
        ]);

        PawnScheme::create([
            "name" => "Gold Weight Based",
            "code" => PawnScheme::generateCode("Gold Weight Based"),
            "description" =>
                "(Carat / 24) x Harga emas x Berat x Plafon Pinjaman",
        ]);
    }
}
