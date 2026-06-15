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
        Schema::create("addresses", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("province_id")
                ->constrained("provinces")
                ->cascadeOnDelete();
            $table
                ->foreignId("city_id")
                ->constrained("cities")
                ->cascadeOnDelete();
            $table
                ->foreignId("subdistrict_id")
                ->constrained("subdistricts")
                ->cascadeOnDelete();
            $table
                ->foreignId("village_id")
                ->constrained("villages")
                ->cascadeOnDelete();
            $table->string("nomer_rumah");
            $table->string("postal_code");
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
        Schema::dropIfExists("addresses");
    }
};
