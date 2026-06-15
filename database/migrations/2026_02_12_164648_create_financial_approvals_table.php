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
        Schema::create("financial_approvals", function (Blueprint $table) {
            $table->id();
            $table->enum("type", ["topup", "setor", "auction", "penarikan_uang_kelebihan", "alokasi_uang_kelebihan"]);
            $table->decimal("amount", 20, 2);
            $table
                ->foreignId("from_branch_id")
                ->constrained("branches")
                ->onDelete("cascade");
            $table
                ->foreignId("to_branch_id")
                ->constrained("branches")
                ->onDelete("cascade");
            $table
                ->enum("status", ["pending", "approved", "rejected"])
                ->default("pending");
            $table
                ->foreignId("approved_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");
            $table->timestamp("approved_at")->nullable();
            $table->text("notes")->nullable();
            $table
                ->foreignId("created_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");
            $table
                ->foreignId("updated_by")
                ->nullable()
                ->constrained("users")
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
        Schema::dropIfExists("financial_approvals");
    }
};
