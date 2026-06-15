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
        Schema::create("categories", function (Blueprint $table) {
            $table->id();
            $table->string("image")->nullable();
            $table->string("name");
            $table->boolean("is_active")->default(true);
            $table->boolean("is_gold")->default(false);
            $table->boolean("is_vehicle")->default(false);
            $table
                ->string("pawn_scheme_code")
                ->nullable()
                ->default("hps_grade_based");
            $table
                ->foreign("pawn_scheme_code")
                ->references("code")
                ->on("pawn_schemes")
                ->nullOnDelete();
            $table
                ->enum("tipe_perhitungan_bunga", ["tenor", "frekuensi"])
                ->default("tenor");
            $table->decimal("patok_taksiran_max_percentage", 5, 2)->default(0);
            $table->decimal("plafon_pinjaman_max_percentage", 8, 2)->default(0);
            $table->decimal("biaya_admin_percentage", 8, 2)->default(0);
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
                ->nullOnDelete();
            $table
                ->foreign("updated_by")
                ->references("id")
                ->on("users")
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
        Schema::dropIfExists("categories");
    }
};
