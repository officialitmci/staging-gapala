<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table("items", function (Blueprint $table) {
            $table
                ->enum("deletion_status", ["pending", "approved", "rejected"])
                ->nullable()
                ->after("rejection_reason");
            $table
                ->timestamp("deletion_requested_at")
                ->nullable()
                ->after("deletion_status");
            $table
                ->unsignedBigInteger("deletion_requested_by")
                ->nullable()
                ->after("deletion_requested_at");
            $table
                ->timestamp("deletion_approved_at")
                ->nullable()
                ->after("deletion_requested_by");
            $table
                ->unsignedBigInteger("deletion_approved_by")
                ->nullable()
                ->after("deletion_approved_at");
            $table
                ->string("deletion_rejection_reason")
                ->nullable()
                ->after("deletion_approved_by");

            $table
                ->foreign("deletion_requested_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");
            $table
                ->foreign("deletion_approved_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("items", function (Blueprint $table) {
            $table->dropForeign(["deletion_requested_by"]);
            $table->dropForeign(["deletion_approved_by"]);
            $table->dropColumn([
                "deletion_status",
                "deletion_requested_at",
                "deletion_requested_by",
                "deletion_approved_at",
                "deletion_approved_by",
                "deletion_rejection_reason",
            ]);
        });
    }
};
