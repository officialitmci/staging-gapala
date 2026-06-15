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
        Schema::create("loan_bank_notes", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("loan_id")
                ->constrained("loans")
                ->cascadeOnDelete();
            $table
                ->foreignId("bank_note_id")
                ->constrained("bank_notes")
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("loan_bank_notes");
    }
};
