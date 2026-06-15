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
        Schema::create('item_auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pawn_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal_lelang');
            $table->bigInteger('nilai_taksiran');
            $table->bigInteger('hps')->nullable();
            $table->bigInteger('total_pelunasan');
            $table->bigInteger('harga_terjual')->nullable();

            $table->enum('status', [
                'draft',
                'siap_lelang',
                'terjual',
                'ditebus',
                'batal'
            ])->default('draft');

            $table->timestamp('sold_at')->nullable();

            $table->string('nama_pembeli')->nullable();
            $table->timestamp('redeemed_at')->nullable();
            $table->enum('metode_pembayaran', ['cash', 'transfer'])->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['loan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_auctions');
    }
};
