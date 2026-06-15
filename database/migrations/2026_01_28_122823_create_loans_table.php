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
        Schema::create("loans", function (Blueprint $table) {
            $table->id();

            $table->string("no_sbg")->unique();
            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->cascadeOnDelete();
            $table
                ->foreignId("customer_id")
                ->constrained("customers")
                ->cascadeOnDelete();
            $table
                ->foreignId("pawn_item_id")
                ->constrained("pawn_items")
                ->cascadeOnDelete();
            $table->date("jatuh_tempo");
            $table->date("tanggal_pinjaman");
            $table->date("tanggal_lelang");

            // mencatat pinjaman.
            $table->integer("loan_period_days")->nullable();
            $table->integer("frequency_period_days")->nullable();

            $table->decimal("rate_loan_interest", 5, 2)->default(0);
            $table->decimal("rate_frequency_interest", 5, 2)->nullable();

            $table
                ->enum("tipe_perhitungan_bunga", ["tenor", "frekuensi"])
                ->default("tenor");
            $table->boolean("is_nego")->default(false);
            $table->boolean("is_rewriten_kualitas")->default(false);

            $table->bigInteger("total_denda")->default(0);
            $table->bigInteger("total_pelunasan")->default(0);
            $table->bigInteger("total_pinjaman");
            $table->bigInteger("total_awal_pinjaman")->default(0);
            $table->bigInteger("total_bunga")->default(0);
            $table->bigInteger("biaya_lelang")->default(0);
            $table->bigInteger("sisa_pelunasan")->default(0);
            $table->decimal("biaya_admin", 15, 2)->default(0);
            $table->integer("quota_print_sbg")->default(1);
            $table
                ->enum("status", [
                    "pending",
                    "aktif",
                    "lunas",
                    "lelang",
                    "gagal lelang",
                    "terjual di lelang",
                    "ditolak",
                    "jatuh tempo",
                    'tenggang',
                    "diperpanjang",
                    "hapus buku",
                ])
                ->default("aktif");

            $table->bigInteger("nilai_taksiran");
            $table->bigInteger("hps");
            $table->boolean("is_cash")->default(true);

            // mencatat biaya bedasarkan category

            $table->decimal("patok_taksiran_percentage", 5, 2)->default(0);
            $table->decimal("plafon_pinjaman_percentage", 8, 2)->default(0);
            $table->decimal("biaya_asuransi_percentage", 8, 2)->default(0);
            $table->decimal("denda_keterlambatan_percentage", 8, 2)->default(0);
            $table
                ->decimal("denda_keterlambatan_perpanjangan_percentage", 8, 2)
                ->default(0);
            $table->decimal("biaya_lelang_percentage", 8, 2)->default(0);
            $table->decimal("biaya_titip_percentage", 8, 2)->default(0);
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
            $table->timestamp("approved_at")->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("loans");
    }
};
