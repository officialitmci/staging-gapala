<?php

namespace Database\Seeders;

use App\Models\TransactionApprovalRule;
use Illuminate\Database\Seeder;

class TransactionApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "min_amount" => 0,
                "max_amount" => 10000000,
                "decision_type" => "role",
                "required_role" => "Supervisor",
                "priority" => 10,
                "is_active" => true,
            ],
            [
                "min_amount" => 10000001,
                "max_amount" => 100000000,
                "decision_type" => "role",
                "required_role" => "Admin",
                "priority" => 20,
                "is_active" => true,
            ],
            [
                "min_amount" => 100000001,
                "max_amount" => null,
                "decision_type" => "role",
                "required_role" => "Admin",
                "priority" => 30,
                "is_active" => true,
            ],
        ];

        foreach ($data as $d) {
            $query = TransactionApprovalRule::query()
                ->where("min_amount", $d["min_amount"])
                ->where("decision_type", $d["decision_type"]);

            if ($d["max_amount"] === null) {
                $query->whereNull("max_amount");
            } else {
                $query->where("max_amount", $d["max_amount"]);
            }

            if ($d["required_role"] === null) {
                $query->whereNull("required_role");
            } else {
                $query->where("required_role", $d["required_role"]);
            }

            $existing = $query->first();

            if ($existing) {
                $existing->update([
                    "priority" => $d["priority"],
                    "is_active" => $d["is_active"],
                ]);
                continue;
            }

            TransactionApprovalRule::create($d);
        }
    }
}
