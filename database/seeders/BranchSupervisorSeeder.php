<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSupervisorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allBranch = Branch::all();

        foreach ($allBranch as $branch) {
            Branch::query()
                ->where("id", $branch->id)
                ->update([
                    "spv_id" => 5,
                ]);
        }
    }
}
