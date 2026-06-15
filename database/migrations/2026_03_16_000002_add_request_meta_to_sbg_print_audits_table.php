<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table("sbg_print_audits", function (Blueprint $table) {
            $table->string("number", 100)->nullable()->after("loan_id");
            $table->string("ip_address", 45)->nullable()->after("printed_at");
            $table->string("user_agent", 512)->nullable()->after("ip_address");
        });
    }

    public function down(): void
    {
        Schema::table("sbg_print_audits", function (Blueprint $table) {
            if (Schema::hasColumn('sbg_print_audits', 'ip_address')) {
                $table->dropColumn(["ip_address", "user_agent"]);
            }
            if (Schema::hasColumn('sbg_print_audits', 'number')) {
                $table->dropColumn("number");
            }
        });
    }
};

