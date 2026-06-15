<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (! Schema::hasColumn('loans', 'admin_payment_type')) {
                $table
                    ->string('admin_payment_type', 50)
                    ->default('paid_direct')
                    ->after('biaya_admin');
            }

            if (! Schema::hasColumn('loans', 'disbursement_method')) {
                $table
                    ->string('disbursement_method', 20)
                    ->default('cash')
                    ->after('is_cash');
            }

            if (! Schema::hasColumn('loans', 'transfer_account_name')) {
                $table
                    ->string('transfer_account_name')
                    ->nullable()
                    ->after('disbursement_method');
            }

            if (! Schema::hasColumn('loans', 'transfer_account_number')) {
                $table
                    ->string('transfer_account_number', 100)
                    ->nullable()
                    ->after('transfer_account_name');
            }

            if (! Schema::hasColumn('loans', 'transfer_bank_name')) {
                $table
                    ->string('transfer_bank_name')
                    ->nullable()
                    ->after('transfer_account_number');
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'admin_payment_type')) {
                $table
                    ->string('admin_payment_type', 50)
                    ->default('paid_direct')
                    ->after('amount_admin');
            }

            if (! Schema::hasColumn('transactions', 'disbursement_method')) {
                $table
                    ->string('disbursement_method', 20)
                    ->default('cash')
                    ->after('transfer_book');
            }

            if (! Schema::hasColumn('transactions', 'transfer_account_name')) {
                $table
                    ->string('transfer_account_name')
                    ->nullable()
                    ->after('disbursement_method');
            }

            if (! Schema::hasColumn('transactions', 'transfer_account_number')) {
                $table
                    ->string('transfer_account_number', 100)
                    ->nullable()
                    ->after('transfer_account_name');
            }

            if (! Schema::hasColumn('transactions', 'transfer_bank_name')) {
                $table
                    ->string('transfer_bank_name')
                    ->nullable()
                    ->after('transfer_account_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'admin_payment_type')) {
                $table->dropColumn('admin_payment_type');
            }

            foreach ([
                'disbursement_method',
                'transfer_account_name',
                'transfer_account_number',
                'transfer_bank_name',
            ] as $column) {
                if (Schema::hasColumn('transactions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'admin_payment_type')) {
                $table->dropColumn('admin_payment_type');
            }

            foreach ([
                'disbursement_method',
                'transfer_account_name',
                'transfer_account_number',
                'transfer_bank_name',
            ] as $column) {
                if (Schema::hasColumn('loans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
