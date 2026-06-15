<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table("customers", function (Blueprint $table) {
            if (!Schema::hasColumn("customers", "is_new")) {
                $table
                    ->boolean("is_new")
                    ->default(true)
                    ->after("approval_status");
            }
        });

        DB::table("customers")
            ->whereExists(function ($query) {
                $query
                    ->selectRaw("1")
                    ->from("loans")
                    ->whereColumn("loans.customer_id", "customers.id")
                    ->whereNotNull("loans.approved_at")
                    ->whereNull("loans.deleted_at");
            })
            ->update(["is_new" => false]);

        if (Schema::hasColumn("transaction_approvals", "is_new")) {
            Schema::table("transaction_approvals", function (Blueprint $table) {
                $table->dropColumn("is_new");
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn("transaction_approvals", "is_new")) {
            Schema::table("transaction_approvals", function (Blueprint $table) {
                $table
                    ->boolean("is_new")
                    ->default(false)
                    ->after("required_role");
            });
        }

        if (Schema::hasColumn("customers", "is_new")) {
            Schema::table("customers", function (Blueprint $table) {
                $table->dropColumn("is_new");
            });
        }
    }
};
