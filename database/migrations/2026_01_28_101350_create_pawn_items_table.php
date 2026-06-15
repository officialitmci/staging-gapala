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
        Schema::create("pawn_items", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("grade_id")
                ->nullable()
                ->constrained("grades")
                ->nullOnDelete();
            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->cascadeOnDelete();
            $table
                ->foreignId("gold_item_id")
                ->nullable()
                ->constrained("gold_items")
                ->nullOnDelete();
            $table
                ->foreignId("item_id")
                ->nullable()
                ->constrained("items")
                ->nullOnDelete();
            $table->bigInteger("gold_price_per_gram")->default(0);
            $table->integer("weight")->nullable();
            $table->string("serial_number");
            $table->string("carat_type")->nullable();
            $table->bigInteger("price"); // harga pasar saat itu
            $table->decimal("grade_percentage", 5, 2)->default(0);
            $table->bigInteger("amount_grade")->default(0);
            $table->bigInteger("hps"); // setelah grade
            $table->bigInteger("nilai_taksiran");
            $table->decimal("patok_taksiran_percentage", 5, 2)->default(0);
            $table->bigInteger("plafon_pinjaman");
            $table->decimal("plafon_pinjaman_percentage", 5, 2)->default(0);
            $table->text("description")->nullable();
            $table
                ->enum("status", [
                    "disimpan",
                    "dilelang",
                    "dijual",
                    "dikembalikan",
                ])
                ->default("disimpan");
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
        Schema::dropIfExists("pawn_items");
    }
};
