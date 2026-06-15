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
        Schema::create("grades", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("title");
            $table
                ->foreignId("category_id")
                ->constrained("categories")
                ->cascadeOnDelete();
            $table->decimal("hps_percentage", 5, 2)->nullable();
            $table->boolean("is_default")->default(false);
            $table->text("description")->nullable();
            $table->unsignedBigInteger("created_by")->nullable();
            $table->unsignedBigInteger("updated_by")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("grades");
    }
};
