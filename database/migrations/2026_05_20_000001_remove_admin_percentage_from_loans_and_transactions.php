<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'biaya_admin_percentage')) {
                $table->dropColumn('biaya_admin_percentage');
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'rate_admin')) {
                $table->dropColumn('rate_admin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (! Schema::hasColumn('loans', 'biaya_admin_percentage')) {
                $table->decimal('biaya_admin_percentage', 8, 2)->default(0);
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'rate_admin')) {
                $table->decimal('rate_admin', 15, 2)->default(0)->after('rate_interest');
            }
        });
    }
};
