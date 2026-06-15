<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE transaction_approvals MODIFY type ENUM('pinjaman', 'perpanjang', 'topup', 'hapus_denda') DEFAULT 'pinjaman'");

        if (!Schema::hasColumn('transaction_approvals', 'amount_denda_sebelumnya')) {
            Schema::table('transaction_approvals', function (Blueprint $table) {
                $table->bigInteger('amount_denda_sebelumnya')->nullable()->after('notes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('transaction_approvals', 'amount_denda_sebelumnya')) {
            Schema::table('transaction_approvals', function (Blueprint $table) {
                $table->dropColumn('amount_denda_sebelumnya');
            });
        }

        DB::table('transaction_approvals')->where('type', 'hapus_denda')->delete();

        DB::statement("ALTER TABLE transaction_approvals MODIFY type ENUM('pinjaman', 'perpanjang', 'topup') DEFAULT 'pinjaman'");
    }
};
