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
        Schema::create("tarifs", function (Blueprint $table) {
            $table->id();
            $table->decimal("masa_tenggang_days", 5, 2)->default(0);
            $table
                ->decimal("pelunasan_min_perpanjang_percentage", 8, 2)
                ->default(0);
            $table->decimal("biaya_cetak_ulang_sbg", 8, 2)->default(0);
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
        Schema::dropIfExists("tarifs");
    }
};
