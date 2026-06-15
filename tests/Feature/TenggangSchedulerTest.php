<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

function createTenggangSchedulerBranch(): int
{
    $now = now();

    $locationId = DB::table('locations')->insertGetId([
        'name' => 'Lokasi Test',
        'province' => 'Provinsi Test',
        'city' => 'Kota Test',
        'code' => 'LOC-'.uniqid(),
        'deleted_at' => null,
        'created_by' => null,
        'updated_by' => null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    return DB::table('branches')->insertGetId([
        'name' => 'Cabang Test',
        'kas_cabang' => 0,
        'balance' => 0,
        'code' => 'BR-'.uniqid(),
        'is_head_office' => false,
        'status' => 'open',
        'address' => 'Alamat Cabang',
        'phone' => '08123456789',
        'location_id' => $locationId,
        'longitude' => null,
        'latitude' => null,
        'head_branch_id' => null,
        'spv_id' => null,
        'created_by' => null,
        'updated_by' => null,
        'deleted_at' => null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function createTenggangSchedulerCustomer(): int
{
    $now = now();
    $wilayah = createTestWilayah();
    $addressId = createTestAddress($wilayah);

    return DB::table('customers')->insertGetId([
        'name' => 'Nasabah Test',
        'phone' => '081111111111',
        'cif' => 'CIF-'.uniqid(),
        'nik' => 'NIK-'.uniqid(),
        'path_ktp' => 'private/temp/ktp/test.jpg',
        'tanggal_lahir' => '1990-01-01',
        'jenis_kelamin' => 'Laki-laki',
        'tujuan_gadai' => 'Test',
        'email' => null,
        'address_domisili_id' => $addressId,
        'address_ktp_id' => $addressId,
        'pekerjaan' => null,
        'nama_perusahaan' => 'PT Test',
        'sektor_pekerjaan' => 'Test',
        'jabatan' => 'Staff',
        'alamat_perusahaan' => 'Alamat PT Test',
        'sumber_penghasilan' => 'Gaji',
        'penghasilan' => '< 10 Juta',
        'name_kontak_darurat' => 'Kontak Test',
        'hubungan_kontak_darurat' => 'Teman',
        'phone_kontak_darurat' => '082222222222',
        'approval_status' => 'approved',
        'approved_at' => null,
        'approved_by' => null,
        'rejection_reason' => null,
        'pending_data' => null,
        'pending_path_ktp' => null,
        'created_by' => null,
        'updated_by' => null,
        'deleted_at' => null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function createTenggangSchedulerPawnItem(int $branchId): int
{
    $now = now();

    return DB::table('pawn_items')->insertGetId([
        'grade_id' => null,
        'branch_id' => $branchId,
        'gold_item_id' => null,
        'item_id' => null,
        'vehicle_item_id' => null,
        'gold_price_per_gram' => 0,
        'weight' => null,
        'serial_number' => 'SN-'.uniqid(),
        'carat_type' => null,
        'price' => 200000,
        'grade_percentage' => 0,
        'amount_grade' => 0,
        'hps' => 150000,
        'nilai_taksiran' => 150000,
        'patok_taksiran_percentage' => 0,
        'plafon_pinjaman' => 100000,
        'plafon_pinjaman_percentage' => 0,
        'description' => 'Test',
        'status' => 'disimpan',
        'created_by' => null,
        'updated_by' => null,
        'deleted_at' => null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function createTenggangSchedulerLoan(
    int $branchId,
    int $customerId,
    int $pawnItemId,
    string $status,
    string $dueDate,
): int {
    $now = now();

    return DB::table('loans')->insertGetId([
        'no_sbg' => 'SBG-'.uniqid(),
        'branch_id' => $branchId,
        'customer_id' => $customerId,
        'pawn_item_id' => $pawnItemId,
        'jatuh_tempo' => $dueDate,
        'tanggal_pinjaman' => $now->copy()->subDays(10)->toDateString(),
        'tanggal_lelang' => $now->copy()->addDays(14)->toDateString(),
        'status' => $status,
        'total_pinjaman' => 100000,
        'total_pelunasan' => 100000,
        'total_awal_pinjaman' => 100000,
        'sisa_pelunasan' => 100000,
        'nilai_taksiran' => 150000,
        'hps' => 150000,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function createTenggangSchedulerTransaction(
    int $branchId,
    int $customerId,
    int $loanId,
    string $status,
    int $daysAgo,
): int {
    $createdAt = now()->subDays($daysAgo);

    return DB::table('transactions')->insertGetId([
        'branch_id' => $branchId,
        'customer_id' => $customerId,
        'loan_id' => $loanId,
        'number' => 'TRX-'.uniqid(),
        'invoice_date' => $createdAt->toDateString(),
        'status_pinjaman' => $status,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);
}

it('updates overdue active loans and their latest transactions to tenggang', function () {
    $branchId = createTenggangSchedulerBranch();
    $customerId = createTenggangSchedulerCustomer();
    $pawnItemId = createTenggangSchedulerPawnItem($branchId);

    $overdueStatuses = ['aktif', 'diperpanjang', 'jatuh tempo'];
    $overdueLoanIds = [];
    $latestTransactionIds = [];
    $olderTransactionIds = [];

    foreach ($overdueStatuses as $status) {
        $loanId = createTenggangSchedulerLoan(
            $branchId,
            $customerId,
            $pawnItemId,
            $status,
            now()->subDay()->toDateString(),
        );

        $olderTransactionIds[] = createTenggangSchedulerTransaction($branchId, $customerId, $loanId, $status, 2);
        $latestTransactionIds[] = createTenggangSchedulerTransaction($branchId, $customerId, $loanId, $status, 1);
        $overdueLoanIds[] = $loanId;
    }

    $dueTodayLoanId = createTenggangSchedulerLoan(
        $branchId,
        $customerId,
        $pawnItemId,
        'aktif',
        now()->toDateString(),
    );
    $dueTodayTransactionId = createTenggangSchedulerTransaction($branchId, $customerId, $dueTodayLoanId, 'aktif', 1);

    Artisan::call('app:tenggang-scheduler');

    foreach ($overdueLoanIds as $loanId) {
        expect(DB::table('loans')->where('id', $loanId)->value('status'))->toBe('tenggang');
    }

    foreach ($latestTransactionIds as $transactionId) {
        expect(DB::table('transactions')->where('id', $transactionId)->value('status_pinjaman'))->toBe('tenggang');
    }

    foreach ($olderTransactionIds as $transactionId) {
        expect(DB::table('transactions')->where('id', $transactionId)->value('status_pinjaman'))->not->toBe('tenggang');
    }

    expect(DB::table('loans')->where('id', $dueTodayLoanId)->value('status'))->toBe('aktif')
        ->and(DB::table('transactions')->where('id', $dueTodayTransactionId)->value('status_pinjaman'))->toBe('aktif');
});
