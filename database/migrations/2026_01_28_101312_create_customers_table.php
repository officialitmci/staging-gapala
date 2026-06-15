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
        Schema::create("customers", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("phone");
            $table->string("cif")->unique();
            $table->string("nik")->unique();
            $table->string("path_ktp");
            $table->date("tanggal_lahir");
            $table->enum("jenis_kelamin", ["Laki-laki", "Perempuan"]);
            $table->text("tujuan_gadai");
            $table->string("email")->nullable();
            $table
                ->foreignId("address_domisili_id")
                ->constrained("addresses")
                ->cascadeOnDelete();
            $table
                ->foreignId("address_ktp_id")
                ->constrained("addresses")
                ->cascadeOnDelete();
            $table->string("pekerjaan")->nullable();
            $table
                ->foreign("pekerjaan")
                ->references("name")
                ->on("customer_jobs")
                ->onDelete("set null");
            $table->string("nama_perusahaan");
            $table->string("sektor_pekerjaan");
            $table->string("jabatan");
            $table->string("alamat_perusahaan");
            $table->string("sumber_penghasilan");
            $table
                ->enum("penghasilan", [
                    "< 10 Juta",
                    "10 Juta - 50 Juta",
                    "50 Juta - 100 Juta",
                    "> 100 Juta",
                ])
                ->nullable();
            $table->string("name_kontak_darurat");
            $table->enum("hubungan_kontak_darurat", [
                "Orang Tua",
                "Pasangan (Suami/Istri)",
                "Saudara",
                "Teman",
                "Lainnya",
            ]);
            $table->string("phone_kontak_darurat");
            $table
                ->enum("approval_status", ["pending", "approved", "rejected"])
                ->default("approved");
            $table->timestamp("approved_at")->nullable();
            $table
                ->foreignId("approved_by")
                ->nullable()
                ->constrained("users")
                ->nullOnDelete();
            $table->text("rejection_reason")->nullable();
            $table->json('pending_data')->nullable();
            $table->string('pending_path_ktp')->nullable();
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
        Schema::dropIfExists("customers");
    }
};
