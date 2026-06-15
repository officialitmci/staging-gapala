<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pawn_items', function (Blueprint $table) {
            $table->foreignId('vehicle_item_id')
                  ->nullable()
                  ->after('gold_item_id')
                  ->constrained('vehicle_items')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawn_items', function (Blueprint $table) {
            $table->dropForeign(['vehicle_item_id']);

            $table->dropColumn('vehicle_item_id');
        });
    }
};
