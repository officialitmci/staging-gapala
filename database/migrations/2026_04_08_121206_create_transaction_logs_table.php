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
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->enum('type', ['income', 'expense']);

            // amount expense
            $table->bigInteger('amount_pinjaman')->default(0);
            $table->bigInteger('amount_topup')->default(0);

            // amount income
            $table->bigInteger('amount_bunga')->default(0);
            $table->bigInteger('amount_admin')->default(0);
            $table->bigInteger('amount_asuransi')->default(0);
            $table->bigInteger('amount_penitipan_barang')->default(0);
            $table->bigInteger('amount_setor')->default(0);
            $table->bigInteger('amount_denda')->default(0);
            $table->bigInteger('amount_cetak_sbg')->default(0);
            $table->bigInteger('amount_lelang')->default(0);
            $table->bigInteger('amount_kelebihan_nasabah')->default(0);
            $table->bigInteger('amount_lain')->default(0);

            $table->bigInteger('amount_total')->default(0);

            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_logs');
    }
};
