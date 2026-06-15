<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->boolean('denda_dihapus')->default(false)->after('amount_denda');
            $table->date('tanggal_penghapusan_denda')->nullable()->after('denda_dihapus');
            $table->string('alasan_penghapusan_denda')->nullable()->after('tanggal_penghapusan_denda');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('denda_dihapus');
            $table->dropColumn('tanggal_penghapusan_denda');
            $table->dropColumn('alasan_penghapusan_denda');
        });
    }
};
