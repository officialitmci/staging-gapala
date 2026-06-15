<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table("branches", function (Blueprint $table) {
            if (!Schema::hasColumn("branches", "spv_id")) {
                $table
                    ->foreignId("spv_id")
                    ->nullable()
                    ->after("location_id")
                    ->constrained("users")
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table("branches", function (Blueprint $table) {
            if (Schema::hasColumn("branches", "spv_id")) {
                $table->dropForeign(["spv_id"]);
                $table->dropColumn("spv_id");
            }
        });
    }
};
