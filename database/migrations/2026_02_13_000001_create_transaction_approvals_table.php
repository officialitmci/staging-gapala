<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("transaction_approvals", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("transaction_id")
                ->constrained("transactions")
                ->onDelete("cascade");
            $table
                ->foreignId("branch_id")
                ->constrained("branches")
                ->onDelete("cascade");
            $table
                ->enum("type", ["pinjaman", "perpanjang", "topup"])
                ->default("pinjaman");

            $table
                ->enum("status", [
                    "pending",
                    "revision_requested",
                    "approved",
                    "rejected",
                    "canceled",
                ])
                ->default("pending");

            $table->string("required_role")->nullable();

            $table
                ->foreignId("requested_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");

            $table
                ->foreignId("approved_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");
            $table->timestamp("approved_at")->nullable();

            $table
                ->foreignId("rejected_by")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");
            $table->timestamp("rejected_at")->nullable();

            $table->text("rejection_reason")->nullable();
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

            $table->unique("transaction_id");
            $table->index(["branch_id", "status"]);
            $table->index(["status", "created_at"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transaction_approvals");
    }
};
