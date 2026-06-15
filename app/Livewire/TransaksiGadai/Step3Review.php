<?php

namespace App\Livewire\TransaksiGadai;

use App\Models\Branch;
use App\Models\PriceGold;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Step3Review extends Component
{
    public array $step1 = [];
    public array $step2 = [];

    public ?string $branchName = null;
    public array $validationErrors = [];
    public bool $readyForReview = false;
    public ?string $ktpUrl = null;
    public bool $ktpExists = false;
    public ?string $tanggalKredit = null;
    public ?string $tanggalJatuhTempo = null;
    public ?string $tanggalLelang = null;
    public array $itemPhotos = [];
    public ?string $submitError = null;
    public bool $isSubmitting = false;

    protected $listeners = [
        "step-1-validated" => "onStep1Validated",
        "step-2-validated" => "onStep2Validated",
    ];

    public function mount(): void
    {
        $this->step1 = session("transaksi_gadai.step1", []);
        $this->step2 = session("transaksi_gadai.step2", []);

        $user = Auth::user();

        if ($user && $user->branch_id) {
            $this->branchName = Branch::where("id", $user->branch_id)->value(
                "name",
            );
        }
        $this->prepareKtpData();
        $this->prepareTanggalData();
        $this->prepareItemPhotos();
        $this->validateData();
    }

    public function onStep1Validated(array $data): void
    {
        $this->step1 = $data;

        session(["transaksi_gadai.step1" => $data]);

        $this->prepareKtpData();
        $this->validateData();
    }

    public function onStep2Validated(array $data): void
    {
        $this->step2 = $data;

        session(["transaksi_gadai.step2" => $data]);

        $this->prepareTanggalData();
        $this->prepareItemPhotos();
        $this->validateData();
    }

    public function submit()
    {
        if ($this->isSubmitting) {
            return;
        }

        $this->submitError = null;
        $this->isSubmitting = true;

        try {
            $this->validateData();

            if (!$this->readyForReview) {
                Log::warning(
                    "Step3Review submit blocked because data is not ready for review",
                    [
                        "has_step1" => !empty($this->step1),
                        "has_step2" => !empty($this->step2),
                        "validation_errors" => $this->validationErrors,
                    ],
                );
                return;
            }

            $payload = [
                "step1" => $this->step1,
                "step2" => $this->step2,
            ];

            session(["transaksi_gadai.review" => $payload]);

            $this->dispatch("transaksi-gadai-submitted", payload: $payload);
        } finally {
            $this->isSubmitting = false;
        }
    }

    private function prepareKtpData(): void
    {
        $pathKtp = $this->step1["path_ktp"] ?? null;

        if (!is_string($pathKtp) || $pathKtp === "") {
            if ($pathKtp !== null) {
                Log::warning(
                    "Step3Review prepareKtpData: invalid path_ktp value",
                    [
                        "path_ktp" => $pathKtp,
                    ],
                );
            }

            $this->ktpUrl = null;
            $this->ktpExists = false;

            return;
        }

        $disk = str_starts_with($pathKtp, "private/") ? "local" : "public";
        $resolvedPath = $pathKtp;

        $this->ktpExists = Storage::disk($disk)->exists($resolvedPath);

        if (
            !$this->ktpExists &&
            $disk === "local" &&
            str_starts_with($pathKtp, "private/")
        ) {
            $legacy = "private/" . $pathKtp;
            if (Storage::disk("local")->exists($legacy)) {
                $resolvedPath = $legacy;
                $this->ktpExists = true;
            }
        }

        if ($this->ktpExists) {
            $this->ktpUrl =
                $disk === "local"
                    ? route("transaksi.private-file", ["path" => $resolvedPath])
                    : Storage::url($resolvedPath);
            return;
        }

        Log::warning(
            "Step3Review prepareKtpData: KTP file not found in storage",
            [
                "path_ktp" => $pathKtp,
                "disk" => $disk,
            ],
        );

        $this->ktpUrl = null;
    }

    private function prepareTanggalData(): void
    {
        $this->tanggalKredit = $this->step2["tanggal_kredit"] ?? null;
        $this->tanggalJatuhTempo = $this->step2["tanggal_jatuh_tempo"] ?? null;

        $this->tanggalLelang = $this->computeTanggalLelang(
            $this->tanggalJatuhTempo,
        );
    }

    private function computeTanggalLelang(?string $tanggalJatuhTempo): ?string
    {
        if (!$tanggalJatuhTempo) {
            return null;
        }

        $formats = ["d-m-Y", "Y-m-d"];

        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, $tanggalJatuhTempo);

                return $date->addDays(14)->format("d-m-Y");
            } catch (\Throwable $e) {
            }
        }

        try {
            $date = Carbon::parse($tanggalJatuhTempo);

            return $date->addDays(14)->format("d-m-Y");
        } catch (\Throwable $e) {
        }

        return null;
    }

    private function prepareItemPhotos(): void
    {
        $rawPhotos = $this->step2["foto_barang"] ?? [];

        if (!is_array($rawPhotos)) {
            $this->itemPhotos = [];

            return;
        }

        $prepared = [];

        foreach ($rawPhotos as $photo) {
            $path = null;

            if (is_string($photo)) {
                $path = $photo;
            } elseif (is_array($photo)) {
                $path = $photo["path"] ?? ($photo["url"] ?? null);
            }

            if (!is_string($path) || $path === "") {
                continue;
            }

            $exists = Storage::disk("public")->exists($path);

            $prepared[] = [
                "path" => $path,
                "url" => $exists ? Storage::url($path) : null,
                "exists" => $exists,
            ];
        }

        $this->itemPhotos = $prepared;
    }

    private function validateData(): void
    {
        $errors = [];

        $requiredStep1 = [
            "name" => "Nama nasabah",
            "nik" => "NIK nasabah",
            "phone" => "Nomor telepon nasabah",
            "alamat_domisili" => "Alamat domisili nasabah",
            "path_ktp" => "Foto KTP",
        ];

        foreach ($requiredStep1 as $field => $label) {
            if (
                !array_key_exists($field, $this->step1) ||
                $this->step1[$field] === null ||
                $this->step1[$field] === ""
            ) {
                $errors[] = $label . " belum diisi.";
            }
        }

        if ($this->step1["path_ktp"] ?? null) {
            if (!$this->ktpExists) {
                $errors[] = "File foto KTP tidak ditemukan di server.";
                Log::info("masuk");
            }
        }

        $schemeType = $this->step2["scheme_type"] ?? null;

        $requiredStep3 = [
            "tanggal_kredit" => "Tanggal kredit",
            "jangka_waktu" => "Jangka waktu pinjaman",
            "tanggal_jatuh_tempo" => "Tanggal jatuh tempo",
            "nama_barang" => "Nama barang jaminan",
            "serial_number" => "Serial number",
            "harga_taksiran" => "Harga taksiran",
            "jumlah_pinjaman" => "Jumlah pinjaman",
            "bunga_pinjaman_persen" => "Bunga pinjaman",
            "biaya_admin" => "Biaya admin",
            "admin_payment_type" => "Cara pembayaran admin",
            "disbursement_method" => "Metode pencairan",
            "total_pengembalian" => "Total uang yang harus dikembalikan",
        ];

        if ($schemeType === "goldScheme") {
            $requiredStep3["selected_carat"] = "Karat emas";
            $requiredStep3["berat_emas"] = "Berat emas";
        } else {
            $requiredStep3["harga_barang"] = "Harga barang";
        }

        foreach ($requiredStep3 as $field => $label) {
            if (
                !array_key_exists($field, $this->step2) ||
                $this->step2[$field] === null ||
                $this->step2[$field] === ""
            ) {
                $errors[] = $label . " belum diisi.";
            }
        }

        if (($this->step2["disbursement_method"] ?? null) === "transfer") {
            $requiredTransferFields = [
                "transfer_account_name" => "Nama rekening transfer",
                "transfer_account_number" => "Nomor rekening transfer",
                "transfer_bank_name" => "Nama bank transfer",
            ];

            foreach ($requiredTransferFields as $field => $label) {
                if (
                    !array_key_exists($field, $this->step2) ||
                    $this->step2[$field] === null ||
                    $this->step2[$field] === ""
                ) {
                    $errors[] = $label . " belum diisi.";
                }
            }
        }

        if ($schemeType === "hpsScheme" || $schemeType === null) {
            $hargaBarang = $this->step2["harga_barang"] ?? null;

            if ($hargaBarang !== null && $hargaBarang !== "") {
                if (!is_numeric($hargaBarang) || (float) $hargaBarang <= 0) {
                    $errors[] =
                        "Harga barang harus berupa angka lebih dari nol.";
                }
            }
        }

        if ($schemeType === "goldScheme") {
            $selectedCarat = $this->step2["selected_carat"] ?? null;
            $beratEmas = $this->step2["berat_emas"] ?? null;

            if (!$selectedCarat) {
                $errors[] = "Karat emas belum dipilih.";
            }

            if ($beratEmas !== null && $beratEmas !== "") {
                if (!is_numeric($beratEmas) || (float) $beratEmas < 0.1) {
                    $errors[] =
                        "Berat emas harus berupa angka minimal 0.1 gram.";
                }
            }
        }

        if (($this->tanggalJatuhTempo ?? null) && !$this->tanggalLelang) {
            $errors[] =
                "Tanggal lelang barang jaminan tidak dapat dihitung dari tanggal jatuh tempo.";
        }

        $this->validationErrors = $errors;
        $this->readyForReview = count($errors) === 0;
    }

    public function render()
    {
        return view(
            "pages.transaksi-gadai.input-data-transaksi.partials.step-3-review",
        );
    }
}
