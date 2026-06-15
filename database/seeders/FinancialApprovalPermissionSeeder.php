<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class FinancialApprovalPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            "view_financial_approvals",
            "update_financial_approvals",
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                "name" => $permission,
                "guard_name" => "web",
            ]);
        }

        $this->command->info(
            "Financial approval permissions created successfully.",
        );
    }
}
