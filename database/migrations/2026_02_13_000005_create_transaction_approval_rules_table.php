<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("transaction_approval_rules", function (
            Blueprint $table,
        ) {
            $table->id();
            $table->bigInteger("min_amount")->default(0);
            $table->bigInteger("max_amount")->nullable();
            $table
                ->enum("decision_type", ["auto_approve", "role"])
                ->default("role");
            $table->string("required_role")->nullable();
            $table->unsignedSmallInteger("priority")->default(100);
            $table->boolean("is_active")->default(true);
            $table->timestamps();

            $table->index(["is_active", "priority"]);
            $table->index(["min_amount", "max_amount"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transaction_approval_rules");
    }
};
