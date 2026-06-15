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
        Schema::create("items", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("brand_id")
                ->constrained("brands")
                ->onDelete("cascade");
            $table->string("name");
            $table->string("specification")->nullable();
            $table->decimal("price", 10, 2);
            $table->unsignedBigInteger("created_by")->nullable();
            $table->unsignedBigInteger("updated_by")->nullable();
            $table
                ->foreign("created_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");
            $table
                ->foreign("updated_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("items");
    }
};
