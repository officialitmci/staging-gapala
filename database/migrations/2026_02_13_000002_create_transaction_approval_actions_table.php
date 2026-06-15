<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("transaction_approval_actions", function (
            Blueprint $table,
        ) {
            $table->id();
            $table
                ->foreignId("transaction_approval_id")
                ->constrained("transaction_approvals")
                ->onDelete("cascade");
            $table
                ->foreignId("actor_user_id")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");

            $table->enum("action", ["requested", "approved", "rejected"]);
            $table->text("notes")->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transaction_approval_actions");
    }
};
