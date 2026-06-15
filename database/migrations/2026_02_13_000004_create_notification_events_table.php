<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("notification_events", function (Blueprint $table) {
            $table->id();
            $table->uuid("notification_id");
            $table
                ->foreignId("user_id")
                ->nullable()
                ->constrained("users")
                ->onDelete("set null");
            $table->enum("event", ["delivered", "read", "clicked"]);
            $table->json("meta")->nullable();
            $table->timestamps();

            $table
                ->foreign("notification_id")
                ->references("id")
                ->on("notifications")
                ->onDelete("cascade");
            $table->index(["notification_id", "event"]);
            $table->index(["user_id", "event"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("notification_events");
    }
};
