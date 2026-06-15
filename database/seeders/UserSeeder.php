<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /**
         * =========================================================
         * 1. DAFTAR PERMISSION PER MODUL
         * =========================================================
         */
        $permissionGroups = [
            'dashboard' => [
                'view_dashboard',
            ],

            'financial' => [
                'view_financial',
                'edit_financial',
            ],

            'transactions' => [
                'view_data_transactions',
                'create_data_transactions',
                'update_data_transactions',
                'delete_data_transactions',

                'view_appraisals',
                'create_appraisals',
                'update_appraisals',
                'delete_appraisals',

                'view_history_gadai',
                'create_history_gadai',
                'update_history_gadai',
                'delete_history_gadai',
            ],

            'approvals' => [
                'view_approvals_gadai',
                'create_approvals_gadai',
                'update_approvals_gadai',
                'delete_approvals_gadai',

                'view_approvals_customer',
                'create_approvals_customer',
                'update_approvals_customer',
                'delete_approvals_customer',

                'view_kasir_approvals',
                'create_kasir_approvals',
                'update_kasir_approvals',
                'delete_kasir_approvals',

                'view_financial_approvals',
                'create_financial_approvals',
                'update_financial_approvals',
                'delete_financial_approvals',

                'view_item_approvals',
                'create_item_approvals',
                'update_item_approvals',
                'delete_item_approvals',

                'view_opening_approvals',
                'create_opening_approvals',
                'update_opening_approvals',
                'delete_opening_approvals',

                'view_line_approvals',
                'create_line_approvals',
                'update_line_approvals',
                'delete_line_approvals',

                'view_kas_cabang',

                'view_hapus_buku',
                'create_hapus_buku',
                'update_hapus_buku',
                'delete_hapus_buku',
            ],

            'customers' => [
                'view_customers',
                'update_customers',
            ],

            'goods' => [
                'view_collateral_goods',
                'create_collateral_goods',
                'update_collateral_goods',
                'delete_collateral_goods',

                'view_goods_categories',
                'create_goods_categories',
                'update_goods_categories',
                'delete_goods_categories',

                'view_goods_conditions',
                'create_goods_conditions',
                'update_goods_conditions',
                'delete_goods_conditions',

                'view_goods_list',
                'create_goods_list',
                'update_goods_list',
                'delete_goods_list',
            ],

            'auctions' => [
                'view_auctions',
                'create_auctions',
                'update_auctions',
                'delete_auctions',

                'view_auction_results',
                'create_auction_results',
                'update_auction_results',
                'delete_auction_results',
            ],

            'master_data' => [
                'view_gold_prices',
                'create_gold_prices',
                'update_gold_prices',
                'delete_gold_prices',

                'view_branch_offices',
                'create_branch_offices',
                'update_branch_offices',
                'delete_branch_offices',
            ],

            'user_management' => [
                'view_user_management',
                'create_user_management',
                'update_user_management',
                'delete_user_management',

                'view_role_permissions',
                'create_role_permissions',
                'update_role_permissions',
            ],

            'settings' => [
                'view_tarif_settings',
                'create_tarif_settings',
                'update_tarif_settings',
                'delete_tarif_settings',

                'view_bunga_adm_settings',
                'create_bunga_adm_settings',
                'update_bunga_adm_settings',
                'delete_bunga_adm_settings',

                'view_hps_settings',
                'create_hps_settings',
                'update_hps_settings',
                'delete_hps_settings',

                'view_patok_taksiran_settings',
                'create_patok_taksiran_settings',
                'update_patok_taksiran_settings',
                'delete_patok_taksiran_settings',

                'view_policy_surat_bukti_gadai',
                'create_policy_surat_bukti_gadai',
            ],

            'reports' => [
                'view_reports',
                'view_transaction_reports',
                'view_auction_reports',
                'view_financial_reports',
            ],
        ];

        /**
         * =========================================================
         * 2. FLATTEN SEMUA PERMISSION
         * =========================================================
         */
        $allPermissions = collect($permissionGroups)
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /**
         * =========================================================
         * 3. DAFTAR ROLE
         * =========================================================
         */
        $roles = [
            'Superadmin',
            'Admin',
            'Supervisor',
            'Staff',
            'Kepala Cabang',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        /**
         * =========================================================
         * 4. MAPPING ROLE => PERMISSION
         * =========================================================
         *
         * Catatan:
         * - Superadmin ambil semua
         * - Role lain ambil berdasarkan grup / permission spesifik
         */
        $rolePermissions = [
            'Superadmin' => $allPermissions,

            'Admin' => array_values(array_unique(array_merge(
                $permissionGroups['dashboard'],
                $permissionGroups['transactions'],
                $permissionGroups['approvals'],
                $permissionGroups['customers'],
                $permissionGroups['goods'],
                $permissionGroups['auctions'],
                $permissionGroups['master_data'],
                $permissionGroups['settings'],
                $permissionGroups['reports'],
                [
                    'view_user_management',
                    'create_user_management',
                    'update_user_management',
                    // sengaja tidak kasih delete_user_management jika ingin dibatasi
                    'view_role_permissions',
                    'view_policy_surat_bukti_gadai',
                ]
            ))),

            'Supervisor' => array_values(array_unique(array_merge(
                $permissionGroups['dashboard'],
                $permissionGroups['user_management'],
                $permissionGroups['transactions'],
                $permissionGroups['master_data'],
                $permissionGroups['auctions'],
                $permissionGroups['customers'],
                $permissionGroups['goods'],
                [

                    // approval
                    'view_approvals_gadai',
                    'create_approvals_gadai',
                    'update_approvals_gadai',
                    'delete_approvals_gadai',

                    'view_approvals_customer',
                    'create_approvals_customer',
                    'update_approvals_customer',
                    'delete_approvals_customer',

                    'view_kasir_approvals',
                    'create_kasir_approvals',
                    'update_kasir_approvals',
                    'delete_kasir_approvals',

                    'view_financial_approvals',
                    'create_financial_approvals',
                    'update_financial_approvals',
                    'delete_financial_approvals',

                    'view_item_approvals',
                    'create_item_approvals',
                    'update_item_approvals',
                    'delete_item_approvals',

                    'view_line_approvals',
                    'create_line_approvals',
                    'update_line_approvals',
                    'delete_line_approvals',

                ]
            ))),

            'Staff' => array_values(array_unique(array_merge(
                $permissionGroups['dashboard'],
                $permissionGroups['transactions'],
                $permissionGroups['auctions'],
                $permissionGroups['customers'],
                $permissionGroups['goods'],
                [
                    // approval buka kasir
                    'view_opening_approvals',
                    'create_opening_approvals',
                    'update_opening_approvals',
                    'delete_opening_approvals',

                    // approval keuangan
                    'view_financial_approvals',
                    'create_financial_approvals',
                    'update_financial_approvals',
                    'delete_financial_approvals',

                    // Harga Emas
                    'view_gold_prices',
                    'create_gold_prices',
                    'update_gold_prices',
                    'delete_gold_prices',
                ]
            ))),

            'Kepala Cabang' => array_values(array_unique(array_merge(
                $permissionGroups['dashboard'],
                [
                    // approval
                ]
            ))),
        ];

        /**
         * =========================================================
         * 5. SYNC PERMISSION KE ROLE
         * =========================================================
         *
         * syncPermissions() lebih bagus daripada givePermissionTo()
         * karena hasilnya selalu sesuai mapping terbaru.
         */
        foreach ($rolePermissions as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->first();
            $role->syncPermissions($permissions);
        }

        /**
         * =========================================================
         * 6. USER DEFAULT
         * =========================================================
         */
        $users = [
            [
                'name' => 'Superadmin User',
                'email' => 'superadmin@gapala.co.id',
                'password' => Hash::make('password123'),
                'nik' => '1111111111111111',
                'role' => 'Superadmin',
                'branch_id' => 1,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@gapala.co.id',
                'password' => Hash::make('password123'),
                'nik' => '1234567890123456',
                'role' => 'Admin',
                'branch_id' => 1,
            ],
            [
                'name' => 'Supervisor User',
                'email' => 'supervisor@gapala.co.id',
                'password' => Hash::make('password123'),
                'nik' => '1234567890123452',
                'role' => 'Supervisor',
                'branch_id' => 1,
            ],
            [
                'name' => 'Staff User',
                'email' => 'staff@gapala.co.id',
                'password' => Hash::make('password123'),
                'nik' => '1234567890123453',
                'role' => 'Staff',
                'branch_id' => 1,
            ],
            [
                'name' => 'Staff Rungkut',
                'email' => 'rungkut@gapala.co.id',
                'password' => Hash::make('password123'),
                'nik' => '1234567890123454',
                'role' => 'Staff',
                'branch_id' => 2,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                    'nik' => $userData['nik'],
                    'branch_id' => $userData['branch_id'],
                ]
            );

            $user->syncRoles([$userData['role']]);
        }
    }
}
