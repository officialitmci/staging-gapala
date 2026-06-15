<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("sbg_quota_topups", function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId("loan_id")
                ->constrained("loans")
                ->cascadeOnDelete();

            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->cascadeOnDelete();

            $table
                ->foreignId("created_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();

            $table
                ->enum("payment_method", ["cash", "transfer"])
                ->index();

            $table->bigInteger("amount")->default(10000);
            $table->integer("quota_added")->default(1);

            $table->string("proof_path")->nullable();
            $table->string("ip_address", 45)->nullable();
            $table->string("user_agent", 512)->nullable();
            $table->timestamp("confirmed_at")->nullable();
            $table->unsignedBigInteger("confirmed_by")->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("sbg_quota_topups");
    }
};

