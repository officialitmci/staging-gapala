<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProvinceSeeder::class,
            CitySeeder::class,
            SubdistrictSeeder::class,
            VillageSeeder::class,
            LocationSeeder::class,
            PawnSchemeSeeder::class,
            BranchSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
            TarifSeeder::class,
            GradeSeeder::class,
            GoldItemSeeder::class,
            BankNoteSeeder::class,
            CustomerJobSeeder::class,
            CustomerSeeder::class,
            TransactionApprovalSeeder::class,
            BranchSpvSeeder::class,
            PolicySbgSeeder::class
        ]);
    }
}
