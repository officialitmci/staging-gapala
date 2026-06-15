<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->dropForeignIf();
        $this->dropIndexIf('transaction_approvals_transaction_id_unique');
        $this->dropIndexIf('transaction_approvals_transaction_id_type_unique');

        DB::statement("ALTER TABLE `transaction_approvals` ADD UNIQUE `transaction_approvals_transaction_id_type_unique` (`transaction_id`, `type`)");
        DB::statement("ALTER TABLE `transaction_approvals` ADD CONSTRAINT `transaction_approvals_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE");
    }

    public function down(): void
    {
        $this->dropForeignIf();
        $this->dropIndexIf('transaction_approvals_transaction_id_type_unique');
        $this->dropIndexIf('transaction_approvals_transaction_id_unique');

        DB::statement("ALTER TABLE `transaction_approvals` ADD CONSTRAINT `transaction_approvals_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE");
    }

    private function dropForeignIf(): void
    {
        $fks = DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'transaction_approvals' AND REFERENCED_TABLE_NAME IS NOT NULL"
        );
        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `transaction_approvals` DROP FOREIGN KEY `" . $fk->CONSTRAINT_NAME . "`");
        }
    }

    private function dropIndexIf(string $name): void
    {
        $exists = DB::select(
            "SHOW INDEX FROM `transaction_approvals` WHERE Key_name = ?",
            [$name]
        );
        if (count($exists) > 0) {
            DB::statement("ALTER TABLE `transaction_approvals` DROP INDEX `" . $name . "`");
        }
    }
};
