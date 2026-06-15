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
        Schema::create("pawn_item_images", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("pawn_item_id")
                ->constrained("pawn_items")
                ->cascadeOnDelete();
            $table->string("image");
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
        Schema::dropIfExists("pawn_item_images");
    }
};
