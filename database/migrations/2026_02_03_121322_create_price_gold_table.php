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
        Schema::create("price_gold", function (Blueprint $table) {
            $table->id();
            $table->string("carat_type");
            $table->unsignedBigInteger("price_per_gram");
            $table->date("date_by_tokoemas");
            $table->time("time_by_tokoemas");
            $table->unsignedBigInteger("created_by")->nullable();
            $table->unsignedBigInteger("updated_by")->nullable();
            $table->timestamps();

            $table->unique("carat_type");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("price_gold");
    }
};
