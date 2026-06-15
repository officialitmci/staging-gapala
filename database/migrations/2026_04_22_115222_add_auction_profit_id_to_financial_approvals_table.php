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
        Schema::table('financial_approvals', function (Blueprint $table) {
            $table->foreignId('auction_profit_id')
                ->nullable()
                ->after('to_branch_id')
                ->constrained('auction_profits')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_approvals', function (Blueprint $table) {
            $table->dropForeign(['auction_profit_id']);
            $table->dropColumn('auction_profit_id');
        });
    }
};
