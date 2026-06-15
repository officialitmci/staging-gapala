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
        Schema::create("branch_logs", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->cascadeOnDelete();
            $table->date("log_date");
            $table->bigInteger("opening_balance")->default(0);
            $table->bigInteger("closing_balance")->default(0);
            $table->bigInteger("closing_system_balance")->default(0);
            $table->timestamp("opening_at")->nullable();
            $table->timestamp("closing_at")->nullable();
            $table
                ->enum("status_opening", ["waiting", "approved", "rejected"])
                ->nullable();
            $table
                ->enum("status_closing", ["waiting", "approved", "rejected"])
                ->nullable();
            $table
                ->foreignId("opening_approved_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();

            $table
                ->foreignId("closing_approved_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table
                ->foreignId("created_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table
                ->foreignId("updated_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("branch_logs");
    }
};
