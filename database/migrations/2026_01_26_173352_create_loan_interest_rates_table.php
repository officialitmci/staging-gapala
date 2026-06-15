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
        Schema::create("loan_interest_rates", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("category_id")
                ->constrained("categories")
                ->onDelete("cascade");
            $table->decimal("rate", 8, 2)->nullable();
            $table->integer("duration_days")->default(1);
            $table
                ->foreignId("created_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("cascade")
                ->nullOnDelete();
            $table
                ->foreignId("updated_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("cascade")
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
        Schema::dropIfExists("loan_interest_rates");
    }
};
