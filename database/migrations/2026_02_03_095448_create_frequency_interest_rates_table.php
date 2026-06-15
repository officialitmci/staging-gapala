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
        Schema::create("frequency_interest_rates", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("frequency_id")
                ->constrained("frequencies")
                ->onDelete("cascade");
            $table->decimal("rate", 8, 2)->default(0);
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
        Schema::dropIfExists("frequency_interest_rates");
    }
};
