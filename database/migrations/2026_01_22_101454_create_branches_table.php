<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("branches", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->bigInteger("kas_cabang")->default(0);
            $table->bigInteger("balance")->default(0);
            $table->bigInteger("balance_auction_head_office")->default(0);
            $table->bigInteger("balance_auction_branch")->default(0);
            $table->bigInteger("kelebihan_nasabah")->default(0);
            $table->string("code")->unique();
            $table->boolean("is_head_office")->default(false);
            $table->enum("status", ["open", "close"])->default("open");
            $table->string("address");
            $table->string("phone")->nullable();
            $table->foreignId("location_id")->constrained()->cascadeOnDelete();
            $table->string("longitude")->nullable();
            $table->string("latitude")->nullable();
            $table
                ->foreignId("head_branch_id")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table
                ->foreignId("spv_id")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table
                ->foreignId("created_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table
                ->foreignId("updated_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("branches");
    }
};
