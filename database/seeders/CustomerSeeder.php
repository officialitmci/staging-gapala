<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Customer;
use App\Models\Province;
use App\Models\Address;
use App\Models\CustomerJob;
use App\Models\Subdistrict;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Storage;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create("id_ID");

        $penghasilanEnum = [
            "< 10 Juta",
            "10 Juta - 50 Juta",
            "50 Juta - 100 Juta",
            "> 100 Juta",
        ];

        $jobName = CustomerJob::pluck("name")->toArray();

        $sectors = [
            "Pertanian, kehutanan dan perikanan",
            "Pertambangan dan penggalian",
            "Industri pengolahan",
            "Pengadaan listrik, gas, uap/air panas dan udara dingin",
            "Pengadaan air, pengelolaan sampah dan daur ulang, pembuangan dan pembersihan limbah dan sampah",
            "Konstruksi",
            "Perdagangan besar dan eceran, reparasi mobil dan sepeda motor",
            "Transportasi dan pergudangan",
            "Penyediaan akomodasi dan penyediaan makan minum",
            "Informasi dan komunikasi",
            "Jasa keuangan dan asuransi",
            "Real Estat",
            "Jasa profesional, ilmiah dan teknis",
            "Jasa persewaan dan sewa guna usaha tanpa hak opsi, ketenagakerjaan, agen perjalanan dan penunjang usaha lainnya",
            "Administrasi pemerintahan, pertahanan dan jaminan sosial wajib",
            "Jasa Pendidikan",
            "Jasa kesehatan manusia dan kegiatan sosial",
            "Kesenian, hiburan dan rekreasi",
            "Aktivitas jasa lainnya",
            "Jasa perorangan yang melayani rumah tangga",
            "Kegiatan badan internasional dan badan ekstra internasional lainnya",
            "Rumah tangga",
            "Bukan Lapangan Usaha Lainnya",
        ];

        $sumberPenghasilan = ["Gaji", "Hasil Usaha", "Pemberian Suami"];

        $jabatan = [
            'Direktur',
            'Manager',
            'Supervisor',
            'Staff',
            'Karyawan',
        ];

        $defaultKtpPath = "ktp/default.png";
        if (!Storage::disk("public")->exists($defaultKtpPath)) {
            $defaultKtpContent = file_get_contents(
                public_path("assets/images/default-ktp.jpg"),
            );
            Storage::disk("public")->put($defaultKtpPath, $defaultKtpContent);
        }

        $provinces = Province::all();

        for ($i = 1; $i <= 10; $i++) {


            $province = $faker->randomElement($provinces);
            $cities = City::where("province_code", $province->code)->get();

            $city = $faker->randomElement($cities);
            $subdistricts = Subdistrict::where("city_code", $city->code)->get();

            $subdistrict = $faker->randomElement($subdistricts);
            $villages = Village::where(
                "subdistrict_code",
                $subdistrict->code,
            )->get();

            $village = $faker->randomElement($villages);

            $province_id = $province->id;
            $city_id = $city->id;
            $subdistrict_id = $subdistrict->id;
            $village_id = $village->id;

            $a = Address::create([
                "province_id" => $province_id,
                "city_id" => $city_id,
                "subdistrict_id" => $subdistrict_id,
                "village_id" => $village_id,
                "nomer_rumah" => $faker->buildingNumber,
                "postal_code" => $faker->postcode,
            ]);

            Customer::create([
                "name" => $faker->name,
                "phone" => str_replace(
                    ["+62", " ", "(", ")"],
                    "",
                    $faker->phoneNumber,
                ),
                "is_new" => false,
                "nik" => $faker->nik,
                "path_ktp" => "ktp/default.png",
                "tanggal_lahir" => $faker->date("Y-m-d", "-20 years"),
                "jenis_kelamin" => $faker->randomElement([
                    "Laki-laki",
                    "Perempuan",
                ]),
                "tujuan_gadai" => $faker->randomElement([
                    "Modal Usaha",
                    "Kebutuhan Mendesak",
                    "Biaya Pendidikan",
                    "Biaya Kesehatan",
                ]),
                "address_domisili_id" => $a->id,
                "address_ktp_id" => $a->id,
                "email" => $faker->unique()->safeEmail,
                "pekerjaan" => $faker->randomElement($jobName),
                "sumber_penghasilan" => $faker->randomElement(
                    $sumberPenghasilan,
                ),
                "sektor_pekerjaan" => $faker->randomElement($sectors),
                "jabatan" => $faker->randomElement($jabatan),
                "nama_perusahaan" => $faker->company,
                "alamat_perusahaan" => $faker->address,
                "penghasilan" => $faker->randomElement($penghasilanEnum),
                "name_kontak_darurat" => $faker->name,
                "hubungan_kontak_darurat" => $faker->randomElement([
                    "Orang Tua",
                    "Pasangan (Suami/Istri)",
                    "Saudara",
                    "Teman",
                    "Lainnya",
                ]),
                "phone_kontak_darurat" => $faker->phoneNumber,
                "cif" => Customer::generateCif(),
            ]);
        }
    }
}