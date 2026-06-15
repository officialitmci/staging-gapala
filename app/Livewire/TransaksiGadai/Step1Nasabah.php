<?php

namespace App\Livewire\TransaksiGadai;

use App\Models\Address;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerJob;
use App\Models\Province;
use App\Models\Subdistrict;
use App\Models\Village;
use App\Support\NasabahInputValidator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

class Step1Nasabah extends Component
{
    use WithFileUploads;

    public ?Customer $customer = null;
    public ?Customer $selectedCustomer = null;

    public string $name = "";
    public string $nik = "";
    public string $phone = "";
    public ?string $email = null;
    public ?string $tanggal_lahir = null;
    public ?string $jenis_kelamin = null;
    public ?string $pekerjaan = null;
    public ?string $sumber_penghasilan = null;
    public ?string $jabatan = null;

    public ?string $alamat_perusahaan = null;
    public ?string $sektor_pekerjaan = null;
    public ?string $nama_perusahaan = null;
    public ?string $penghasilan = null;
    public ?string $tujuan_gadai = null;
    public ?string $name_kontak_darurat = null;
    public ?string $hubungan_kontak_darurat = null;
    public ?string $phone_kontak_darurat = null;

    public ?array $provinces;
    public ?array $ktp_cities;
    public ?array $ktp_subdistricts;
    public ?array $ktp_villages;
    public ?array $domisili_cities;
    public ?array $domisili_subdistricts;
    public ?array $domisili_villages;

    public ?bool $is_sumber_penghasilan_custom = false;

    public ?bool $is_jabatan_pekerjaan_custom = false;

    public ?bool $is_tujuan_gadai_custom = false;

    // address ktp

    public ?string $selected_ktp_province = null;
    public ?string $selected_ktp_city = null;
    public ?string $selected_ktp_subdistrict = null;

    public ?string $selected_ktp_village = null;

    public ?string $nomer_rumah_ktp = null;
    public ?string $postal_code_ktp = null;

    // address domisili
    public ?string $selected_domisili_province = null;
    public ?string $selected_domisili_city = null;
    public ?string $selected_domisili_subdistrict = null;

    public ?string $selected_domisili_village = null;

    public ?string $nomer_rumah_domisili = null;
    public ?string $postal_code_domisili = null;

    public bool $domisiliSameAsKtp = false;

    public $ktp = null;
    public ?string $path_ktp = null;
    public ?string $ktp_preview_url = null;
    public bool $isProcessing = false;

    public array $pekerjaanOptions = [];

    public array $sumberPenghasilanOptions = [
        "Gaji",
        "Hasil Usaha",
        "Pemberian Suami",
        "Lainnya",
    ];

    public array $jabatanOptions = [
        "Direktur",
        "Manajer",
        "Supervisor",
        "Staff",
        "Karyawan",
        "Lainnya",
    ];

    public array $tujuanGadaiOptions = [
        "Modal Usaha",
        "Biaya Pendidikan",
        "Kebutuhan Sehari-hari",
        "Lainnya",
    ];

    public array $sektorPekerjaanOptions = [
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

    public function mount(?Customer $customer = null): void
    {
        $this->customer = $customer;
        $this->selectedCustomer = $customer;

        $this->pekerjaanOptions = CustomerJob::orderBy("name", "asc")
            ->pluck("name")
            ->toArray();
        $this->provinces = Province::orderBy("name", "asc")->get()->toArray();
        if ($customer) {
            $ktpAddressCustomer = Address::with(
                "province",
                "city",
                "subdistrict",
                "village",
            )->find($customer->address_ktp_id);
            $domisiliAddressCustomer = Address::with(
                "province",
                "city",
                "subdistrict",
                "village",
            )->find($customer->address_domisili_id);

            $this->selected_ktp_province = $ktpAddressCustomer
                ? $ktpAddressCustomer->province->code
                : null;
            $this->selected_ktp_city = $ktpAddressCustomer
                ? $ktpAddressCustomer->city->code
                : null;
            $this->selected_ktp_subdistrict = $ktpAddressCustomer
                ? $ktpAddressCustomer->subdistrict->code
                : null;
            $this->selected_ktp_village = $ktpAddressCustomer
                ? $ktpAddressCustomer->village->code
                : null;
            $this->nomer_rumah_ktp = $ktpAddressCustomer
                ? $ktpAddressCustomer->nomer_rumah
                : null;
            $this->postal_code_ktp = $ktpAddressCustomer
                ? $ktpAddressCustomer->postal_code
                : null;

            $this->selected_domisili_province = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->province->code
                : null;
            $this->selected_domisili_city = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->city->code
                : null;
            $this->selected_domisili_subdistrict = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->subdistrict->code
                : null;
            $this->selected_domisili_village = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->village->code
                : null;
            $this->nomer_rumah_domisili = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->nomer_rumah
                : null;
            $this->postal_code_domisili = $domisiliAddressCustomer
                ? $domisiliAddressCustomer->postal_code
                : null;

            if ($ktpAddressCustomer?->province?->code) {
                $this->ktp_cities = City::where(
                    "province_code",
                    $ktpAddressCustomer->province->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }
            if ($ktpAddressCustomer?->city?->code) {
                $this->ktp_subdistricts = Subdistrict::where(
                    "city_code",
                    $ktpAddressCustomer->city->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }
            if ($ktpAddressCustomer?->subdistrict?->code) {
                $this->ktp_villages = Village::where(
                    "subdistrict_code",
                    $ktpAddressCustomer->subdistrict->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }

            if ($domisiliAddressCustomer?->province?->code) {
                $this->domisili_cities = City::where(
                    "province_code",
                    $domisiliAddressCustomer->province->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }
            if ($domisiliAddressCustomer?->city?->code) {
                $this->domisili_subdistricts = Subdistrict::where(
                    "city_code",
                    $domisiliAddressCustomer->city->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }
            if ($domisiliAddressCustomer?->subdistrict?->code) {
                $this->domisili_villages = Village::where(
                    "subdistrict_code",
                    $domisiliAddressCustomer->subdistrict->code,
                )
                    ->orderBy("name", "asc")
                    ->get(["code", "name"])
                    ->toArray();
            }

            $this->name = $customer->name ?? "";
            $this->nik = $customer->nik ?? "";
            $this->phone = $customer->phone ?? "";
            $this->email = $customer->email ?? null;
            $this->tanggal_lahir = $customer->tanggal_lahir ?? null;
            $this->jenis_kelamin = $customer->jenis_kelamin ?? null;
            $this->pekerjaan = $customer->pekerjaan ?? null;
            $this->sektor_pekerjaan = $customer->sektor_pekerjaan ?? null;
            $this->nama_perusahaan = $customer->nama_perusahaan ?? null;
            $this->penghasilan = $customer->penghasilan ?? null;
            $this->tujuan_gadai = $customer->tujuan_gadai ?? null;
            $this->name_kontak_darurat = $customer->name_kontak_darurat ?? null;
            $this->hubungan_kontak_darurat =
                $customer->hubungan_kontak_darurat ?? null;
            $this->phone_kontak_darurat =
                $customer->phone_kontak_darurat ?? null;
            $this->path_ktp = $customer->path_ktp ?? null;
            $this->jabatan = $customer->jabatan ?? null;
            $this->pekerjaan = $customer->pekerjaan ?? null;
            $this->sumber_penghasilan = $customer->sumber_penghasilan ?? null;
            $this->tujuan_gadai = $customer->tujuan_gadai ?? null;
            $this->alamat_perusahaan = $customer->alamat_perusahaan ?? null;

            $this->is_sumber_penghasilan_custom =
                $this->sumber_penghasilan &&
                !in_array(
                    $this->sumber_penghasilan,
                    $this->sumberPenghasilanOptions,
                    true,
                );

            $this->is_jabatan_pekerjaan_custom =
                $this->jabatan &&
                !in_array($this->jabatan, $this->jabatanOptions, true);

            $this->is_tujuan_gadai_custom =
                $this->tujuan_gadai &&
                !in_array($this->tujuan_gadai, $this->tujuanGadaiOptions, true);
        }

        if ($this->path_ktp) {
            $this->ktp_preview_url = $this->buildKtpPreviewUrl($this->path_ktp);
        }
    }

    private function buildKtpPreviewUrl(string $path): ?string
    {
        $path = ltrim($path, "/");

        if ($path === "") {
            return null;
        }

        if (str_starts_with($path, "private/")) {
            $resolved = $path;

            if (!Storage::disk("local")->exists($resolved)) {
                $legacy = "private/" . $path;
                if (Storage::disk("local")->exists($legacy)) {
                    $resolved = $legacy;
                }
            }

            return route("transaksi.private-file", ["path" => $resolved]);
        }

        return asset("storage/" . $path);
    }

    protected function rules(): array
    {
        $nikRules = ["required", "string", "size:16"];

        $ktpRules = ["image", "max:2048"];

        if ($this->customer && $this->customer->path_ktp) {
            array_unshift($ktpRules, "nullable");
        } elseif ($this->path_ktp) {
            array_unshift($ktpRules, "nullable");
        } else {
            array_unshift($ktpRules, "required");
        }

        return [
            "name" => ["required", "string", "max:255"],
            "nik" => $nikRules,
            "phone" => ["required", "string", 'regex:/^62[0-9]{8,13}$/'],
            "email" => ["nullable", "email"],
            "ktp" => $ktpRules,
            "tanggal_lahir" => [
                "required",
                "date",
                function (string $attribute, mixed $value, \Closure $fail) {
                    try {
                        $isValid = NasabahInputValidator::validateTanggalLahirTidakDiMasaDepan(
                            (string) $value,
                        );
                    } catch (\InvalidArgumentException $e) {
                        $fail("Format tanggal lahir tidak valid.");

                        return;
                    }

                    if (!$isValid) {
                        $fail(
                            "Tanggal lahir tidak boleh lebih besar dari hari ini.",
                        );
                    }
                },
            ],
            "jenis_kelamin" => ["required", "in:Laki-laki,Perempuan"],
            "pekerjaan" => [
                "required",
                "in:" . implode(",", $this->pekerjaanOptions),
            ],
            "sektor_pekerjaan" => ["required", "string", "max:255"],
            "nama_perusahaan" => ["required", "string", "max:255"],
            "penghasilan" => [
                "required",
                "in:< 10 Juta,10 Juta - 50 Juta,50 Juta - 100 Juta,> 100 Juta",
            ],
            "tujuan_gadai" => ["required", "string"],
            "selected_ktp_province" => ["required", "string"],
            "selected_ktp_city" => ["required", "string"],
            "selected_ktp_subdistrict" => ["required", "string"],
            "selected_ktp_village" => ["required", "string"],
            "nomer_rumah_ktp" => ["required", "string", "max:255"],
            "postal_code_ktp" => ["required", "string", "max:20"],
            "selected_domisili_province" => ["required", "string"],
            "selected_domisili_city" => ["required", "string"],
            "selected_domisili_subdistrict" => ["required", "string"],
            "selected_domisili_village" => ["required", "string"],
            "nomer_rumah_domisili" => ["required", "string", "max:255"],
            "postal_code_domisili" => ["required", "string", "max:20"],
            "name_kontak_darurat" => ["required", "string", "max:255"],
            "hubungan_kontak_darurat" => [
                "required",
                "in:Orang Tua,Pasangan (Suami/Istri),Saudara,Teman,Lainnya",
            ],
            "phone_kontak_darurat" => [
                "nullable",
                "string",
                'regex:/^62[0-9]{8,13}$/',
            ],
            "jabatan" => ["required", "string"],
            "alamat_perusahaan" => ["required", "string", "max:255"],
            "sumber_penghasilan" => ["required", "string"],
        ];
    }

    protected function messages(): array
    {
        return [
            "name.required" => "Nama wajib diisi.",
            "nik.required" => "NIK wajib diisi.",
            "nik.size" => "NIK harus terdiri dari 16 digit.",
            "nik.unique" => "NIK sudah terdaftar.",
            "phone.required" => "No. telp wajib diisi.",
            "phone.regex" =>
                "No. telp harus diawali 62 dan berisi 8-13 digit angka.",
            "email.email" => "Format email tidak valid.",
            "ktp.required" => "Foto KTP wajib diunggah.",
            "ktp.image" => "Foto KTP harus berupa file gambar.",
            "ktp.max" =>
                "File foto KTP terlalu besar. Maksimal ukuran file adalah 2MB. Silakan kompres atau pilih file lain",
            "tanggal_lahir.required" => "Tanggal lahir wajib diisi.",
            "jenis_kelamin.required" => "Jenis kelamin wajib dipilih.",
            "pekerjaan.required" => "Pekerjaan wajib dipilih.",
            "pekerjaan.in" => "Pekerjaan tidak valid.",
            "sektor_pekerjaan.required" => "Sektor pekerjaan wajib dipilih.",
            "nama_perusahaan.required" => "Nama perusahaan wajib diisi.",
            "penghasilan.required" => "Penghasilan per tahun wajib dipilih.",
            "tujuan_gadai.required" => "Tujuan gadai wajib diisi.",
            "selected_ktp_province.required" => "Provinsi KTP wajib dipilih.",
            "selected_ktp_city.required" => "Kota/Kabupaten KTP wajib dipilih.",
            "selected_ktp_subdistrict.required" =>
                "Kecamatan KTP wajib dipilih.",
            "selected_ktp_village.required" => "Kelurahan KTP wajib dipilih.",
            "nomer_rumah_ktp.required" => "RT/RW / No. Rumah KTP wajib diisi.",
            "postal_code_ktp.required" => "Kode pos KTP wajib diisi.",
            "selected_domisili_province.required" =>
                "Provinsi domisili wajib dipilih.",
            "selected_domisili_city.required" =>
                "Kota/Kabupaten domisili wajib dipilih.",
            "selected_domisili_subdistrict.required" =>
                "Kecamatan domisili wajib dipilih.",
            "selected_domisili_village.required" =>
                "Kelurahan domisili wajib dipilih.",
            "nomer_rumah_domisili.required" =>
                "RT/RW / No. Rumah domisili wajib diisi.",
            "postal_code_domisili.required" => "Kode pos domisili wajib diisi.",
            "phone_kontak_darurat.regex" =>
                "No. telp kontak darurat harus diawali 62 dan berisi 8-13 digit angka.",
            "hubungan_kontak_darurat.required" =>
                "Hubungan kontak darurat wajib dipilih.",
            "name_kontak_darurat.required" =>
                "Nama kontak darurat wajib diisi.",
            "jabatan.required" => "Jabatan wajib dipilih.",
            "alamat_perusahaan.required" => "Alamat perusahaan wajib diisi.",
            "alamat_perusahaan.max" =>
                "Alamat perusahaan maksimal 255 karakter.",
            "sumber_penghasilan.required" =>
                "Sumber penghasilan wajib dipilih.",
        ];
    }

    public function updatedDomisiliSameAsKtp(bool $value): void
    {
        if (!$value) {
            return;
        }

        $this->copyAlamatKtpToDomisili();
    }

    private function copyAlamatKtpToDomisili(): void
    {
        $province = $this->selected_ktp_province;
        $city = $this->selected_ktp_city;
        $subdistrict = $this->selected_ktp_subdistrict;
        $village = $this->selected_ktp_village;

        if ($province) {
            $this->changeDomisiliProvince($province);
        }

        if ($city) {
            $this->changeDomisiliCity($city);
        }

        if ($subdistrict) {
            $this->changeDomisiliSubdistrict($subdistrict);
        }

        $this->selected_domisili_village = $village;
        $this->nomer_rumah_domisili = $this->nomer_rumah_ktp;
        $this->postal_code_domisili = $this->postal_code_ktp;
    }

    public function updated($propertyName): void
    {
        if ($propertyName === "name") {
            $this->name = NasabahInputValidator::sanitizeName($this->name);
        }

        if ($propertyName === "nik") {
            $this->nik = NasabahInputValidator::sanitizeNik($this->nik);
        }

        if ($propertyName === "phone") {
            $this->phone = NasabahInputValidator::normalizePhone($this->phone);
        }

        if ($propertyName === "phone_kontak_darurat") {
            $this->phone_kontak_darurat = NasabahInputValidator::normalizePhone(
                $this->phone_kontak_darurat ?? "",
            );
        }

        if ($propertyName === "ktp") {
            $this->resetErrorBag("ktp");
        }

        if ($this->domisiliSameAsKtp) {
            if (
                in_array(
                    $propertyName,
                    ["nomer_rumah_ktp", "postal_code_ktp"],
                    true,
                )
            ) {
                $this->nomer_rumah_domisili = $this->nomer_rumah_ktp;
                $this->postal_code_domisili = $this->postal_code_ktp;
            }

            if ($propertyName === "selected_ktp_village") {
                $this->selected_domisili_village = $this->selected_ktp_village;
            }
        }

        if ($propertyName === "sumber_penghasilan") {
            if ($this->sumber_penghasilan == "Lainnya") {
                $this->is_sumber_penghasilan_custom = true;
                $this->sumber_penghasilan = null;
                return;
            }
        }

        if ($propertyName === "jabatan") {
            if ($this->jabatan == "Lainnya") {
                $this->is_jabatan_pekerjaan_custom = true;
                $this->jabatan = null;
                return;
            }
        }

        if ($propertyName === "tujuan_gadai") {
            if ($this->tujuan_gadai == "Lainnya") {
                $this->is_tujuan_gadai_custom = true;
                $this->tujuan_gadai = null;
                return;
            }
        }

        $rules = $this->rules();
        if (array_key_exists($propertyName, $rules)) {
            $this->validateOnly($propertyName);
        }

        if ($propertyName === "nik" && !$this->customer) {
            $this->validateNikUnique();
        }
    }

    public function getIsNextDisabledProperty(): bool
    {
        $required = [
            "name",
            "nik",
            "phone",
            "tanggal_lahir",
            "jenis_kelamin",
            "pekerjaan",
            "sektor_pekerjaan",
            "nama_perusahaan",
            "penghasilan",
            "tujuan_gadai",
            "selected_ktp_province",
            "selected_ktp_city",
            "selected_ktp_subdistrict",
            "selected_ktp_village",
            "nomer_rumah_ktp",
            "postal_code_ktp",
            "selected_domisili_province",
            "selected_domisili_city",
            "selected_domisili_subdistrict",
            "selected_domisili_village",
            "nomer_rumah_domisili",
            "postal_code_domisili",
            "name_kontak_darurat",
            "hubungan_kontak_darurat",
            "phone_kontak_darurat",
        ];

        foreach ($required as $field) {
            if (blank($this->{$field})) {
                return true;
            }
        }

        if ($this->getErrorBag()->any()) {
            return true;
        }

        return false;
    }

    public function validateNikUnique(): void
    {
        if (!$this->nik || $this->customer) {
            return;
        }

        $customer = Customer::where("nik", $this->nik)->first();

        if ($customer) {
            $this->addError(
                "nik",
                "NIK sudah terdaftar dengan nama " . $customer->name . ".",
            );
        }
    }

    public function submit(): void
    {
        if ($this->isProcessing) {
            return;
        }

        $this->isProcessing = true;

        try {
            $this->name = NasabahInputValidator::sanitizeName($this->name);
            $this->nik = NasabahInputValidator::sanitizeNik($this->nik);
            $this->phone = NasabahInputValidator::normalizePhone($this->phone);
            $this->phone_kontak_darurat = NasabahInputValidator::normalizePhone(
                $this->phone_kontak_darurat ?? "",
            );

            try {
                $validated = $this->validate();
            } catch (ValidationException $e) {
                $this->setErrorBag($e->validator->errors());
                $this->dispatch("scroll-to-top");

                return;
            }

            $pathKtp = $this->path_ktp;

            if ($this->ktp) {
                $pathKtp = $this->ktp->store("livewire-tmp", "public");
                $this->ktp = null;

                if ($pathKtp && !Storage::disk("public")->exists($pathKtp)) {
                    $this->addError(
                        "ktp",
                        "Upload foto KTP gagal disimpan. Silakan coba lagi.",
                    );
                    $this->dispatch("scroll-to-top");
                    return;
                }
            }

            if (!$this->customer) {
                $this->validateNikUnique();

                if ($this->getErrorBag()->has("nik")) {
                    $this->dispatch("scroll-to-top");
                    return;
                }
            }

            $payload = $validated;
            unset($payload["ktp"]);

            if ($pathKtp) {
                $payload["path_ktp"] = $pathKtp;
            }

            if ($this->customer) {
                $payload["customer_id"] = $this->customer->id;
            }

            $payload["alamat_ktp"] = $this->buildAlamatString(
                $this->selected_ktp_province,
                $this->selected_ktp_city,
                $this->selected_ktp_subdistrict,
                $this->selected_ktp_village,
                $this->nomer_rumah_ktp,
                $this->postal_code_ktp,
            );
            $payload["alamat_domisili"] = $this->buildAlamatString(
                $this->selected_domisili_province,
                $this->selected_domisili_city,
                $this->selected_domisili_subdistrict,
                $this->selected_domisili_village,
                $this->nomer_rumah_domisili,
                $this->postal_code_domisili,
            );

            $this->path_ktp = $pathKtp;

            if ($this->path_ktp) {
                $this->ktp_preview_url = $this->buildKtpPreviewUrl(
                    $this->path_ktp,
                );
            }

            // Log::debug('Payload step 1', ['payload' => $payload]);

            session(["transaksi_gadai.step1" => $payload]);

            $this->dispatch("step-1-validated", data: $payload);
        } finally {
            $this->isProcessing = false;
        }
    }

    public function changeDomisiliProvince($code)
    {
        $this->domisili_cities = City::where("province_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_domisili_city = null;
        $this->domisili_subdistricts = [];
        $this->selected_domisili_subdistrict = null;
        $this->domisili_villages = [];
        $this->selected_domisili_village = null;
        $this->postal_code_domisili = null;

        $this->selected_domisili_province = $code;
    }

    public function changeDomisiliCity($code)
    {
        $this->domisili_subdistricts = Subdistrict::where("city_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_domisili_subdistrict = null;
        $this->domisili_villages = [];
        $this->selected_domisili_village = null;
        $this->postal_code_domisili = null;

        $this->selected_domisili_city = $code;
    }

    public function changeDomisiliSubdistrict($code)
    {
        $this->domisili_villages = Village::where("subdistrict_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_domisili_village = null;
        $this->postal_code_domisili = null;
        $this->selected_domisili_subdistrict = $code;
    }

    public function changeDomisiliVillage($code)
    {
        $this->selected_domisili_village = $code;
        $this->postal_code_domisili = Village::where("code", $code)->value(
            "postalcode",
        );
    }

    public function changeKtpProvince($code)
    {
        $this->ktp_cities = City::where("province_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_ktp_city = null;
        $this->ktp_subdistricts = [];
        $this->selected_ktp_subdistrict = null;
        $this->ktp_villages = [];
        $this->selected_ktp_village = null;
        $this->postal_code_ktp = null;
        $this->selected_ktp_province = $code;

        if ($this->domisiliSameAsKtp) {
            $this->copyAlamatKtpToDomisili();
        }
    }

    public function changeKtpCity($code)
    {
        $this->ktp_subdistricts = Subdistrict::where("city_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_ktp_subdistrict = null;
        $this->ktp_villages = [];
        $this->selected_ktp_village = null;
        $this->postal_code_ktp = null;
        $this->selected_ktp_city = $code;

        if ($this->domisiliSameAsKtp) {
            $this->copyAlamatKtpToDomisili();
        }
    }

    public function changeKtpSubdistrict($code)
    {
        $this->ktp_villages = Village::where("subdistrict_code", $code)
            ->orderBy("name", "asc")
            ->get(["code", "name"])
            ->toArray();
        $this->selected_ktp_village = null;
        $this->postal_code_ktp = null;
        $this->selected_ktp_subdistrict = $code;

        if ($this->domisiliSameAsKtp) {
            $this->copyAlamatKtpToDomisili();
        }
    }

    public function changeKtpVillage($code)
    {
        $this->selected_ktp_village = $code;
        $this->postal_code_ktp = Village::where("code", $code)->value(
            "postalcode",
        );
        if ($this->domisiliSameAsKtp) {
            $this->copyAlamatKtpToDomisili();
        }
    }

    private function buildAlamatString(
        ?string $provinceCode,
        ?string $cityCode,
        ?string $subdistrictCode,
        ?string $villageCode,
        ?string $nomerRumah,
        ?string $postalCode,
    ): ?string {
        if (
            blank($provinceCode) ||
            blank($cityCode) ||
            blank($subdistrictCode) ||
            blank($villageCode) ||
            blank($nomerRumah) ||
            blank($postalCode)
        ) {
            return null;
        }

        $province = Province::where("code", $provinceCode)->value("name");
        $city = City::where("code", $cityCode)->value("name");
        $subdistrict = Subdistrict::where("code", $subdistrictCode)->value(
            "name",
        );
        $village = Village::where("code", $villageCode)->value("name");

        $parts = array_filter(
            [
                $nomerRumah,
                $village ? "Kel. " . $village : null,
                $subdistrict ? "Kec. " . $subdistrict : null,
                $city,
                $province,
                $postalCode,
            ],
            fn($value) => is_string($value) && trim($value) !== "",
        );

        return implode(", ", $parts);
    }

    public function render()
    {
        return view(
            "pages.transaksi-gadai.input-data-transaksi.partials.step-1-nasabah",
        );
    }
}
