<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SbgQuotaTopupTest extends TestCase
{
    use RefreshDatabase;

    private function createBranch(): Branch
    {
        $now = now();

        $locationId = DB::table("locations")->insertGetId([
            "name" => "Lokasi Test",
            "province" => "Provinsi Test",
            "city" => "Kota Test",
            "code" => "LOC-" . uniqid(),
            "deleted_at" => null,
            "created_by" => null,
            "updated_by" => null,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        return Branch::create([
            "name" => "Cabang Test",
            "kas_cabang" => 0,
            "balance" => 0,
            "code" => "BR-" . uniqid(),
            "is_head_office" => false,
            "status" => "open",
            "address" => "Alamat Cabang",
            "phone" => "08123456789",
            "location_id" => $locationId,
            "longitude" => null,
            "latitude" => null,
            "head_branch_id" => null,
            "spv_id" => null,
            "created_by" => null,
            "updated_by" => null,
        ]);
    }

    private function createWilayah(): array
    {
        $now = now();

        $provinceCode = "PROV-" . uniqid();
        $cityCode = "CITY-" . uniqid();
        $subdistrictCode = "SUB-" . uniqid();
        $villageCode = "VIL-" . uniqid();

        $provinceId = DB::table("provinces")->insertGetId([
            "name" => "Provinsi Test",
            "code" => $provinceCode,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        $cityId = DB::table("cities")->insertGetId([
            "name" => "Kota Test",
            "code" => $cityCode,
            "province_code" => $provinceCode,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        $subdistrictId = DB::table("subdistricts")->insertGetId([
            "name" => "Kecamatan Test",
            "code" => $subdistrictCode,
            "city_code" => $cityCode,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        $villageId = DB::table("villages")->insertGetId([
            "name" => "Kelurahan Test",
            "code" => $villageCode,
            "subdistrict_code" => $subdistrictCode,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        return [
            "province" => ["id" => $provinceId, "code" => $provinceCode],
            "city" => ["id" => $cityId, "code" => $cityCode],
            "subdistrict" => ["id" => $subdistrictId, "code" => $subdistrictCode],
            "village" => ["id" => $villageId, "code" => $villageCode],
        ];
    }

    private function createAddress(array $wilayah): int
    {
        $now = now();

        return DB::table("addresses")->insertGetId([
            "province_id" => $wilayah["province"]["id"],
            "city_id" => $wilayah["city"]["id"],
            "subdistrict_id" => $wilayah["subdistrict"]["id"],
            "village_id" => $wilayah["village"]["id"],
            "nomer_rumah" => "RT 01/RW 01 No 1",
            "postal_code" => "12345",
            "created_by" => null,
            "updated_by" => null,
            "deleted_at" => null,
            "created_at" => $now,
            "updated_at" => $now,
        ]);
    }

    private function createCustomer(int $addressId): int
    {
        $now = now();

        return DB::table("customers")->insertGetId([
            "name" => "Nasabah Test",
            "phone" => "081111111111",
            "cif" => "CIF-" . uniqid(),
            "nik" => "NIK-" . uniqid(),
            "path_ktp" => "private/temp/ktp/test.jpg",
            "tanggal_lahir" => "1990-01-01",
            "jenis_kelamin" => "Laki-laki",
            "tujuan_gadai" => "Test",
            "email" => null,
            "address_domisili_id" => $addressId,
            "address_ktp_id" => $addressId,
            "pekerjaan" => null,
            "nama_perusahaan" => "PT Test",
            "sektor_pekerjaan" => "Test",
            "jabatan" => "Staff",
            "alamat_perusahaan" => "Alamat PT Test",
            "sumber_penghasilan" => "Gaji",
            "penghasilan" => "< 10 Juta",
            "name_kontak_darurat" => "Kontak Test",
            "hubungan_kontak_darurat" => "Teman",
            "phone_kontak_darurat" => "082222222222",
            "created_by" => null,
            "updated_by" => null,
            "deleted_at" => null,
            "created_at" => $now,
            "updated_at" => $now,
        ]);
    }

    private function createPawnItem(int $branchId): int
    {
        $now = now();

        return DB::table("pawn_items")->insertGetId([
            "grade_id" => null,
            "branch_id" => $branchId,
            "gold_item_id" => null,
            "item_id" => null,
            "weight" => null,
            "serial_number" => "SN-" . uniqid(),
            "carat_type" => null,
            "price" => 200000,
            "grade_percentage" => 0,
            "amount_grade" => 0,
            "hps" => 150000,
            "nilai_taksiran" => 150000,
            "patok_taksiran_percentage" => 0,
            "plafon_pinjaman" => 100000,
            "plafon_pinjaman_percentage" => 0,
            "description" => "Test",
            "status" => "disimpan",
            "created_by" => null,
            "updated_by" => null,
            "deleted_at" => null,
            "created_at" => $now,
            "updated_at" => $now,
        ]);
    }

    private function createLoan(int $branchId, int $customerId, int $pawnItemId, int $quota): Loan
    {
        $now = now();
        $noSbg = "SBG-" . uniqid();

        $loanId = DB::table("loans")->insertGetId([
            "no_sbg" => $noSbg,
            "branch_id" => $branchId,
            "customer_id" => $customerId,
            "pawn_item_id" => $pawnItemId,
            "jatuh_tempo" => $now->copy()->addDays(7)->toDateString(),
            "tanggal_pinjaman" => $now->toDateString(),
            "tanggal_lelang" => $now->copy()->addDays(21)->toDateString(),
            "loan_period_days" => null,
            "frequency_period_days" => null,
            "rate_loan_interest" => 0,
            "rate_frequency_interest" => null,
            "tipe_perhitungan_bunga" => "tenor",
            "is_nego" => false,
            "total_denda" => 0,
            "total_pelunasan" => 100000,
            "total_pinjaman" => 100000,
            "total_awal_pinjaman" => 100000,
            "total_bunga" => 0,
            "sisa_pelunasan" => 100000,
            "biaya_admin" => 0,
            "quota_print_sbg" => $quota,
            "status" => "aktif",
            "nilai_taksiran" => 150000,
            "hps" => 150000,
            "is_cash" => true,
            "patok_taksiran_percentage" => 0,
            "plafon_pinjaman_percentage" => 0,
            "biaya_asuransi_percentage" => 0,
            "denda_keterlambatan_percentage" => 0,
            "denda_keterlambatan_perpanjangan_percentage" => 0,
            "biaya_lelang_percentage" => 0,
            "biaya_titip_percentage" => 0,
            "created_by" => null,
            "updated_by" => null,
            "approved_at" => null,
            "deleted_at" => null,
            "created_at" => $now,
            "updated_at" => $now,
        ]);

        return Loan::query()->whereKey($loanId)->firstOrFail();
    }

    public function test_topup_cash_menambah_quota_dan_balance(): void
    {
        $branch = $this->createBranch();
        $user = User::factory()->create(["branch_id" => $branch->id]);

        $wilayah = $this->createWilayah();
        $addressId = $this->createAddress($wilayah);
        $customerId = $this->createCustomer($addressId);
        $pawnItemId = $this->createPawnItem($branch->id);
        $loan = $this->createLoan($branch->id, $customerId, $pawnItemId, 0);

        $this->actingAs($user);
        $this->withoutMiddleware();

        $this->post(route("transaksi.sbg.topup", ["no_sbg" => $loan->no_sbg]), [
            "payment_method" => "cash",
        ])->assertRedirect();

        $loan->refresh();
        $branch->refresh();

        $this->assertSame(1, (int) $loan->quota_print_sbg);
        $this->assertSame(10000, (int) $branch->balance);

        $this->assertDatabaseHas("sbg_quota_topups", [
            "loan_id" => $loan->id,
            "branch_id" => $branch->id,
            "payment_method" => "cash",
            "status" => "paid",
            "amount" => 10000,
            "quota_added" => 1,
        ]);
    }

    public function test_topup_transfer_pending_tanpa_mengubah_balance_quota(): void
    {
        Storage::fake("public");

        $branch = $this->createBranch();
        $user = User::factory()->create(["branch_id" => $branch->id]);

        $wilayah = $this->createWilayah();
        $addressId = $this->createAddress($wilayah);
        $customerId = $this->createCustomer($addressId);
        $pawnItemId = $this->createPawnItem($branch->id);
        $loan = $this->createLoan($branch->id, $customerId, $pawnItemId, 0);

        $this->actingAs($user);
        $this->withoutMiddleware();

        $this->post(route("transaksi.sbg.topup", ["no_sbg" => $loan->no_sbg]), [
            "payment_method" => "transfer",
            "proof" => UploadedFile::fake()->image("proof.jpg"),
        ])->assertRedirect();

        $loan->refresh();
        $branch->refresh();

        $this->assertSame(0, (int) $loan->quota_print_sbg);
        $this->assertSame(0, (int) $branch->balance);

        $topup = DB::table("sbg_quota_topups")
            ->where("loan_id", $loan->id)
            ->where("payment_method", "transfer")
            ->first();

        $this->assertNotNull($topup);
        $this->assertSame("pending", (string) $topup->status);
        $this->assertSame(10000, (int) $topup->amount);
        $this->assertNotEmpty((string) $topup->proof_path);

        $this->assertTrue(Storage::disk("public")->exists($topup->proof_path));
    }

    public function test_approve_transfer_menambah_balance_quota_setelah_sukses(): void
    {
        Storage::fake("public");

        $branch = $this->createBranch();
        $user = User::factory()->create(["branch_id" => $branch->id]);

        $wilayah = $this->createWilayah();
        $addressId = $this->createAddress($wilayah);
        $customerId = $this->createCustomer($addressId);
        $pawnItemId = $this->createPawnItem($branch->id);
        $loan = $this->createLoan($branch->id, $customerId, $pawnItemId, 0);

        $this->actingAs($user);
        $this->withoutMiddleware();

        $this->post(route("transaksi.sbg.topup", ["no_sbg" => $loan->no_sbg]), [
            "payment_method" => "transfer",
            "proof" => UploadedFile::fake()->image("proof.jpg"),
        ])->assertRedirect();

        $topupId = (int) DB::table("sbg_quota_topups")
            ->where("loan_id", $loan->id)
            ->value("id");

        $branch->refresh();
        $loan->refresh();
        $this->assertSame(0, (int) $branch->balance);
        $this->assertSame(0, (int) $loan->quota_print_sbg);

        $this->post(route("transaksi.sbg.topup.approve", ["topupId" => $topupId]))
            ->assertRedirect();

        $branch->refresh();
        $loan->refresh();

        $this->assertSame(10000, (int) $branch->balance);
        $this->assertSame(1, (int) $loan->quota_print_sbg);

        $this->assertDatabaseHas("sbg_quota_topups", [
            "id" => $topupId,
            "status" => "paid",
            "confirmed_by" => $user->id,
        ]);
    }

    public function test_menolak_topup_jika_quota_tidak_nol(): void
    {
        $branch = $this->createBranch();
        $user = User::factory()->create(["branch_id" => $branch->id]);

        $wilayah = $this->createWilayah();
        $addressId = $this->createAddress($wilayah);
        $customerId = $this->createCustomer($addressId);
        $pawnItemId = $this->createPawnItem($branch->id);
        $loan = $this->createLoan($branch->id, $customerId, $pawnItemId, 1);

        $this->actingAs($user);
        $this->withoutMiddleware();

        $this->postJson(route("transaksi.sbg.topup", ["no_sbg" => $loan->no_sbg]), [
            "payment_method" => "cash",
        ])->assertStatus(422);
    }
}
