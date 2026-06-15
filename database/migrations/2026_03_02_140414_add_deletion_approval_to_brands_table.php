<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->enum('deletion_status', ['pending', 'approved', 'rejected'])->nullable()->after('updated_by');
            $table->timestamp('deletion_requested_at')->nullable()->after('deletion_status');
            $table->foreignId('deletion_requested_by')->nullable()->constrained('users')->nullOnDelete()->after('deletion_requested_at');
            $table->timestamp('deletion_approved_at')->nullable()->after('deletion_requested_by');
            $table->foreignId('deletion_approved_by')->nullable()->constrained('users')->nullOnDelete()->after('deletion_approved_at');
            $table->text('deletion_rejection_reason')->nullable()->after('deletion_approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropConstrainedForeignId('deletion_requested_by');
            $table->dropConstrainedForeignId('deletion_approved_by');
    
            $table->dropColumn([
                'deletion_status',
                'deletion_requested_at',
                'deletion_approved_at',
                'deletion_rejection_reason',
            ]);
        });
    }
};
