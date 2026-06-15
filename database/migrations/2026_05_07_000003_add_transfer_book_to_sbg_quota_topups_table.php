<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table("sbg_quota_topups", function (Blueprint $table) {
            $table->string("transfer_book")->nullable()->after("payment_method");
        });
    }

    public function down(): void
    {
        Schema::table("sbg_quota_topups", function (Blueprint $table) {
            $table->dropColumn("transfer_book");
        });
    }
};
