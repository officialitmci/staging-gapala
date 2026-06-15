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
        Schema::create('alokasi_uang_kelebihan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');

            $table->decimal('jumlah_uang', 15, 2)->default(0);

            $table->text('keterangan')->nullable();

            $table->foreignId('approved_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('approved_at')->nullable();

            $table->timestamp('created_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alokasi_uang_kelebihan');
    }
};
