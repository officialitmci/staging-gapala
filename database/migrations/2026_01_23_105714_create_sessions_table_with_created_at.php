<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table("sessions", function (Blueprint $table) {
            // Add created_at column if it doesn't exist
            if (!Schema::hasColumn("sessions", "created_at")) {
                $table
                    ->timestamp("created_at")
                    ->useCurrent()
                    ->after("last_activity");
            }
            // Add updated_at column if it doesn't exist
            if (!Schema::hasColumn("sessions", "updated_at")) {
                $table
                    ->timestamp("updated_at")
                    ->useCurrent()
                    ->useCurrentOnUpdate()
                    ->after("created_at");
            }
        });

        if (DB::getDriverName() !== "sqlite") {
            DB::statement(
                "UPDATE sessions SET created_at = FROM_UNIXTIME(last_activity), updated_at = FROM_UNIXTIME(last_activity) WHERE created_at IS NULL",
            );
        } else {
            DB::statement(
                "UPDATE sessions SET created_at = datetime(last_activity, 'unixepoch'), updated_at = datetime(last_activity, 'unixepoch') WHERE created_at IS NULL",
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("sessions", function (Blueprint $table) {
            $table->dropColumn(["created_at", "updated_at"]);
        });
    }
};
