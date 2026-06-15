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
        Schema::create("branch_log_bank_notes", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("branch_log_id")
                ->constrained("branch_logs")
                ->cascadeOnDelete();
            $table
                ->foreignId("bank_note_id")
                ->constrained("bank_notes")
                ->cascadeOnDelete();
            $table->integer("amount")->default(0);
            $table->integer("total")->default(0);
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
        Schema::dropIfExists("branch_log_bank_notes");
    }
};
