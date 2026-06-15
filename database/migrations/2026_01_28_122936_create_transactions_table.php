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
        Schema::create("transactions", function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->cascadeOnDelete();

            $table
                ->foreignId("customer_id")
                ->constrained("customers")
                ->cascadeOnDelete();

            $table->string("pawn_scheme_code")->nullable();
            $table->string("transfer_book")->nullable();
            $table
                ->foreign("pawn_scheme_code")
                ->references("code")
                ->on("pawn_schemes")
                ->nullOnDelete();

            $table
                ->foreignId("loan_id")
                ->constrained("loans")
                ->cascadeOnDelete();

            $table->string("number")->unique();
            $table->date("invoice_date");
            $table
                ->enum("type", allowed: ["pinjaman", "perpanjangan", "topup"])
                ->default("pinjaman");

            $table
                ->enum("status_pinjaman", [
                    "pending",
                    "aktif",
                    "tenggang",
                    "diperpanjang",
                    "jatuh tempo",
                    "gagal pelunasan",
                    "lunas",
                    "ditolak",
                ])
                ->default("pending");

            $table->decimal("rate_interest", 15, 2)->default(0);

            $table->bigInteger("amount_topup")->default(0);
            $table->bigInteger("amount_setor")->default(0);
            $table->bigInteger("amount_pinjaman")->default(0);
            $table->bigInteger("amount_interest")->default(0);
            $table->bigInteger("amount_admin")->default(0);
            $table->bigInteger("amount_denda")->default(0);
            $table->bigInteger("total_pelunasan")->default(0);
            $table->bigInteger("total_bayar")->default(0);

            $table->unsignedBigInteger("created_by")->nullable();
            $table->unsignedBigInteger("updated_by")->nullable();

            $table
                ->foreign("created_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");

            $table
                ->foreign("updated_by")
                ->references("id")
                ->on("users")
                ->onDelete("set null");

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("transactions");
    }
};
