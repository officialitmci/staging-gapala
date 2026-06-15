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
        Schema::create('auction_profits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_auction_id')->constrained('item_auctions')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->bigInteger('amount_kembalian')->default(0);
            $table->bigInteger('amount_kelebihan')->default(0);
            $table->bigInteger('amount_kerugian')->default(0);
            $table->bigInteger('total_amount')->default(0);
            $table->timestamp('kembalian_released_at')->nullable();
            $table->timestamp('kelebihan_released_at')->nullable();
            $table->date('freeze_start');
            $table->date('freeze_end');
            $table->enum('status', ['frozen', 'available', 'waiting', 'taken'])->default('frozen');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_profits');
    }
};
