<?php

namespace App\Livewire\TransaksiGadai;

use App\Models\Brand;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Frequency;
use App\Models\FrequencyInterestRate;
use App\Models\GoldItem;
use App\Models\Grade;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanInterestRate;
use App\Models\PawnItem;
use Illuminate\Support\Facades\Auth;
use App\Models\PriceGold;
use App\Services\FormulaService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Step2Barang extends Component
{
    use WithFileUploads;

    public ?int $categoryId = null;
    public ?int $brandId = null;
    public ?int $itemId = null;
    public ?int $gradeId = null;
    public ?string $pawnSchemeCode = null;
    public ?string $serialNumber = null;
    public ?string $description = null;
    public ?string $descriptionWarning = null;

    public $categories = [];
    public $brands = [];
    public $items = [];
    public $grades = [];
    public array $goldItems = [];
    public ?int $goldItemId = null;
    public array $caratOptions = [];
    public ?string $selectedCarat = null;
    public ?float $goldWeight = null;
    public ?float $goldPrice = null;
    public ?float $goldEstimate = null;
    public ?float $goldMaxLoan = null;
    public ?string $goldPriceError = "";
    public ?string $goldRateInfo = null;
    public ?string $goldRateWarning = null;

    public bool $isVehicleSchemeFlag = false;
    public $patokTaksiran = 0;
    public $plafonPinjaman = 0;
    public ?string $vehicleBrand = null;
    public ?string $vehicleName = null;
    public ?float $vehiclePrice = null;

    public ?float $nilaiTaksiran = null;
    public ?float $maksimalPinjaman = null;
    public ?string $nilaiTaksiranFormatted = "";
    public ?string $maksimalPinjamanFormatted = "";

    public ?float $hargaBarang = null;
    public ?float $gradePercentage = null;
    public ?float $hpsSetelahGrade = null;
    public ?float $patokPercentage = null;
    public ?float $plafonPercentage = null;
    public ?string $hargaBarangFormatted = "";
    public ?string $hpsSetelahGradeFormatted = "";

    public ?int $loanAmount = null;
    public ?string $loanAmountInput = "";
    public ?string $loanAmountInfo = "";
    public ?float $adminAmount = 0;
    public ?string $adminAmountInput = "0";
    public ?string $adminAmountFormatted = "0,00";
    public string $adminPaymentType = "paid_direct";
    public string $disbursementMethod = "cash";
    public ?string $transferAccountName = null;
    public ?string $transferAccountNumber = null;
    public ?string $transferBankName = null;
    public bool $goldWithoutLetter = false;

    public bool $isLoadingBrands = false;
    public bool $isLoadingItems = false;
    public bool $isLoadingGrades = false;

    public bool $tenorFieldEnabled = false;
    public ?string $interestType = null;
    public array $tenorOptions = [];
    public array $tenorSummaries = [];
    public ?int $selectedTenorDays = null;
    public array $frequencyOptions = [];
    public array $frequencySummaries = [];
    public ?int $selectedFrequencyInterestRateId = null;
    public ?float $selectedInterestRate = null;
    public ?float $effectiveInterestRate = null;
    public bool $isNego = false;
    public ?string $negoRateTenor = null;
    public ?string $negoRateFrequency = null;
    public ?int $selectedPeriodDays = null;
    public ?float $estimatedInterestAmount = null;
    public ?float $totalInterestAmount = null;
    public ?string $totalInterestAmountFormatted = "";
    public ?float $totalRepaymentAmount = null;
    public ?string $totalRepaymentAmountFormatted = "";
    public ?int $selectedFrequencyDays = null;
    public ?int $selectedPaymentsCount = null;
    public ?string $loanDateFormatted = "";
    public ?string $selectedDueDateFormatted = "";
    public ?string $tenorDescription = "";
    public ?int $frequencyDays = 120;
    public array $paymentBreakdown = [];

    public array $collateralUploads = [];
    #[Locked]
    public array $collateralPhotos = [];
    public ?string $collateralError = null;


    public ?int $branchBalance = 0;
    public ?int $headOfficeKasCabang = 0;

    /**
     * Inisialisasi komponen dan nilai awal.
     */
    public function mount(): void
    {
        $this->categories = Category::orderBy("name")->get();
        $this->refreshBranchBalance();
        $this->brands = [];
        $this->items = [];
        $this->grades = [];
        $this->goldItems = [];
        $this->goldItemId = null;
        $this->loanDateFormatted = Carbon::today()->format("d-m-Y");
        $this->resetCalculation();

        $step2 = session("transaksi_gadai.step2", []);

        if (isset($step2["foto_barang"]) && is_array($step2["foto_barang"])) {
            $this->collateralPhotos = $step2["foto_barang"];
        }

        $this->description = $this->normalizeDescription(
            $step2["description"] ?? null,
        );
        $this->refreshDescriptionWarning();

        if (!empty($step2["category_id"])) {
            $this->hydrateFromSessionPayload($step2);
        }
    }

    private function hydrateFromSessionPayload(array $step2): void
    {
        $this->categoryId = isset($step2["category_id"]) ? (int) $step2["category_id"] : null;

        if (!$this->categoryId) {
            return;
        }

        $this->updatedCategory();

        $this->serialNumber = $step2["serial_number"] ?? null;
        $this->description = $this->normalizeDescription($step2["description"] ?? null);
        $this->refreshDescriptionWarning();
        $this->disbursementMethod = $this->normalizeDisbursementMethod(
            $step2["disbursement_method"] ?? null,
        );
        $this->transferAccountName = $this->normalizeTransferField(
            $step2["transfer_account_name"] ?? null,
        );
        $this->transferAccountNumber = $this->normalizeTransferField(
            $step2["transfer_account_number"] ?? null,
        );
        $this->transferBankName = $this->normalizeTransferField(
            $step2["transfer_bank_name"] ?? null,
        );

        if ($this->isGoldScheme()) {
            $this->goldWithoutLetter = $this->normalizeSerialNumber($this->serialNumber) === "TANPA SURAT";
            if ($this->goldWithoutLetter) {
                $this->serialNumber = "TANPA SURAT";
            }
            $this->goldItemId = isset($step2["gold_item_id"]) ? (int) $step2["gold_item_id"] : null;
            $this->selectedCarat = $step2["selected_carat"] ?? null;
            $this->goldWeight = isset($step2["berat_emas"]) ? (float) $step2["berat_emas"] : null;
            $this->calculateTaksiran();
        } elseif ($this->isVehicleScheme()) {
            $this->vehicleBrand = $step2["vehicle_brand"] ?? null;
            $this->vehicleName = $step2["vehicle_name"] ?? null;
            $this->vehiclePrice = isset($step2["vehicle_price"]) ? (float) $step2["vehicle_price"] : null;
            $this->updatedVehiclePrice($this->vehiclePrice);
        } else {
            $this->brandId = isset($step2["brand_id"]) ? (int) $step2["brand_id"] : null;
            if ($this->brandId) {
                $this->onBrandChange($this->brandId);
            }

            $this->itemId = isset($step2["item_id"]) ? (int) $step2["item_id"] : null;
            $this->gradeId = isset($step2["grade_id"]) ? (int) $step2["grade_id"] : null;
            if ($this->itemId) {
                $this->recalculateTaksiran();
            }
        }

        $this->loanAmount = isset($step2["loan_amount_raw"])
            ? (int) $step2["loan_amount_raw"]
            : (isset($step2["jumlah_pinjaman"]) ? (int) $step2["jumlah_pinjaman"] : $this->loanAmount);
        $this->loanAmountInput = $this->formatInteger((int) $this->loanAmount);

        $this->setAdminAmount($step2["biaya_admin"] ?? 0);
        $this->adminPaymentType = $this->normalizeAdminPaymentType(
            $step2["admin_payment_type"] ?? null,
        );

        $this->isNego = filter_var($step2["is_nego"] ?? false, FILTER_VALIDATE_BOOLEAN);
        $this->negoRateTenor = isset($step2["nego_bunga_tenor_persen"])
            ? (string) $step2["nego_bunga_tenor_persen"]
            : null;
        $this->negoRateFrequency = isset($step2["nego_bunga_frekuensi_persen"])
            ? (string) $step2["nego_bunga_frekuensi_persen"]
            : null;

        if ($this->interestType === "tenor" && !empty($step2["tenor_total_hari"])) {
            $this->selectedTenorDays = (int) $step2["tenor_total_hari"];
            $this->applyTenorSelection();
        } elseif ($this->interestType === "frekuensi") {
            $frequencyDays = isset($step2["frekuensi_hari"]) ? (int) $step2["frekuensi_hari"] : null;
            $periodDays = isset($step2["tenor_total_hari"]) ? (int) $step2["tenor_total_hari"] : null;
            $option = collect($this->frequencyOptions)->first(function ($item) use ($frequencyDays, $periodDays) {
                return (int) ($item["duration_days"] ?? 0) === (int) $frequencyDays
                    && (int) ($item["period_days"] ?? 0) === (int) $periodDays;
            });

            if ($option) {
                $this->selectedFrequencyInterestRateId = (int) $option["id"];
            }

            $this->applyFrequencySelection();
        }

        $this->loanDateFormatted = $step2["loan_date_raw"] ?? ($step2["tanggal_kredit"] ?? $this->loanDateFormatted);
        $this->selectedDueDateFormatted = $step2["due_date_raw"] ?? ($step2["tanggal_jatuh_tempo"] ?? $this->selectedDueDateFormatted);
        $this->recalculateInterestAmounts();
    }

    /**
     * Aturan validasi dinamis untuk step 2.
     *
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $rules = [
            "categoryId" => ["required", "exists:categories,id"],
            "serialNumber" => ["required", "string", "max:255"],
            "description" => ["nullable", "string", "max:1000"],
            "disbursementMethod" => [
                "required",
                Rule::in([
                    Loan::DISBURSEMENT_METHOD_CASH,
                    Loan::DISBURSEMENT_METHOD_TRANSFER,
                ]),
            ],
            "transferAccountName" => ["nullable", "string", "max:255"],
            "transferAccountNumber" => ["nullable", "string", "max:100"],
            "transferBankName" => ["nullable", "string", "max:255"],
            "collateralUploads" => ["nullable", "array", "max:10"],
            "collateralUploads.*" => [
                "image",
                "mimes:jpg,jpeg,png",
                "max:2048",
            ],
        ];

        if ($this->disbursementMethod === Loan::DISBURSEMENT_METHOD_TRANSFER) {
            $rules["transferAccountName"][0] = "required";
            $rules["transferAccountNumber"][0] = "required";
            $rules["transferBankName"][0] = "required";
        }

        if ($this->isGoldScheme()) {
            $caratOptions = $this->caratOptions;

            if (empty($caratOptions)) {
                $caratOptions = $this->loadCaratOptions();
            }

            $validCarats = array_map(function ($gold) {
                return $gold->carat_type;
            }, $caratOptions);

            $rules["goldItemId"] = ["required", "exists:gold_items,id"];

            $rules["selectedCarat"] = [
                "required",
                "string",
                Rule::in($validCarats),
            ];
            $rules["goldWeight"] = [
                "required",
                "numeric",
                "gt:0",
                'regex:/^\d{1,5}(\.\d{1,2})?$/',
            ];
        } elseif ($this->isVehicleScheme()) {
        $rules["vehicleBrand"] = ["required", "string", "max:255"];
        $rules["vehicleName"] = ["required", "string", "max:255"];
        $rules["vehiclePrice"] = ["required", "numeric", "gt:0"];
        } else {
            $rules["brandId"] = ["required", "exists:brands,id"];
            $rules["itemId"] = ["required", "exists:items,id"];
            $rules["gradeId"] = ["nullable", "exists:grades,id"];
        }

        return $rules;
    }

    /**
     * Pesan validasi kustom untuk step 2.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            "collateralUploads.min" =>
                "Minimal 1 foto barang jaminan harus diupload.",
            "serialNumber.required" => "Serial number wajib diisi.",
            "serialNumber.max" => "Serial number maksimal 255 karakter.",
            "disbursementMethod.required" => "Metode pencairan wajib dipilih.",
            "disbursementMethod.in" => "Metode pencairan tidak valid.",
            "transferAccountName.required" => "Nama rekening wajib diisi untuk pencairan transfer.",
            "transferAccountName.max" => "Nama rekening maksimal 255 karakter.",
            "transferAccountNumber.required" => "Nomor rekening wajib diisi untuk pencairan transfer.",
            "transferAccountNumber.max" => "Nomor rekening maksimal 100 karakter.",
            "transferBankName.required" => "Nama bank wajib diisi untuk pencairan transfer.",
            "transferBankName.max" => "Nama bank maksimal 255 karakter.",
            "collateralUploads.max" =>
                "Maksimal 10 foto barang jaminan dapat diupload.",
            "collateralUploads.uploaded" =>
                "File terlalu besar (maksimal 2 MB).",
            "collateralUploads.*.image" =>
                "Setiap file foto barang harus berupa gambar.",
            "collateralUploads.*.mimes" =>
                "Format foto barang harus JPG atau PNG.",
            "collateralUploads.*.max" =>
                "File foto barang jaminan terlalu besar. Maksimal ukuran file adalah 2MB. Silakan kompres atau pilih file lain.",
            "collateralUploads.*.uploaded" =>
                "File terlalu besar (maksimal 2 MB).",
            "goldItemId.required" =>
                "Item emas wajib dipilih untuk transaksi emas.",
            "goldItemId.exists" => "Item emas yang dipilih tidak valid.",
            "selectedCarat.required" =>
                "Karat emas wajib dipilih untuk transaksi emas.",
            "selectedCarat.in" =>
                "Karat emas tidak valid. Pilih dari opsi yang tersedia.",
            "goldWeight.required" =>
                "Berat emas wajib diisi untuk transaksi emas.",
            "goldWeight.numeric" => "Berat emas harus berupa angka.",
            "goldWeight.gt" => "Berat emas harus lebih dari 0.",
            "goldWeight.regex" =>
                "Berat emas maksimal 5 digit dengan 2 angka desimal.",
            "vehicleBrand.required" => "Brand kendaraan wajib diisi.",
            "vehicleName.required" => "Nama kendaraan wajib diisi.",
            "vehiclePrice.required" => "Harga kendaraan wajib diisi.",
            "vehiclePrice.numeric" => "Harga kendaraan harus berupa angka.",
            "vehiclePrice.gt" => "Harga kendaraan harus lebih dari 0.",
        ];
    }

    /**
     * Reset error upload foto saat daftar upload berubah.
     */
    public function updatedCollateralUploads(): void
    {
        $this->collateralError = null;
        $this->resetErrorBag(["collateralUploads", "collateralUploads.*"]);
    }

    /**
     * Sinkronisasi data saat kategori dipilih.
     */
    public function updatedCategory(): void
    {
        $this->brandId = null;
        $this->itemId = null;
        $this->gradeId = null;
        $this->brands = [];
        $this->items = [];
        $this->grades = [];
        $this->goldItems = [];
        $this->goldItemId = null;
        $this->pawnSchemeCode = null;
        $this->caratOptions = [];
        $this->vehicleBrand = null;
        $this->vehicleName = null;
        $this->vehiclePrice = null;
        $this->isVehicleSchemeFlag = false;
        $this->patokTaksiran = 0;
        $this->plafonPinjaman = 0;
        $this->goldWithoutLetter = false;
        if ($this->normalizeSerialNumber($this->serialNumber) === "TANPA SURAT") {
            $this->serialNumber = null;
        }

        $this->resetCalculation();
        $this->resetGoldInputs();
        $this->resetErrorBag([
            "categoryId",
            "brandId",
            "itemId",
            "gradeId",
            "serialNumber",
            "selectedCarat",
            "goldWeight",
            "vehicleBrand",
            "vehicleName",
            "vehiclePrice",
        ]);

        if (!$this->categoryId) {
            return;
        }

        $category = Category::find($this->categoryId);

        if (!$category) {
            $this->addError("categoryId", "Master category tidak ditemukan.");
            return;
        }

        $this->pawnSchemeCode = $category->pawn_scheme_code;
        $this->loadInterestConfiguration($category);
        $this->isVehicleSchemeFlag = (bool) $category->is_vehicle;

        if ($this->isVehicleSchemeFlag) {
            $this->patokTaksiran = (float) ($category->patok_taksiran_max_percentage ?? 0);
            $this->plafonPinjaman = (float) ($category->plafon_pinjaman_max_percentage ?? 0);
            $this->patokPercentage = $this->patokTaksiran;
            $this->plafonPercentage = $this->plafonPinjaman;
        }

        if ($this->isGoldScheme()) {
            $this->plafonPercentage = $category->plafon_pinjaman_max_percentage;
            $this->caratOptions = $this->loadCaratOptions();
            $this->goldItems = GoldItem::where("category_id", $this->categoryId)
                ->orderBy("name")
                ->get()
                ->all();
            return;
        }

        if ($this->isVehicleScheme()) {
            $this->vehicleBrand = null;
            $this->vehicleName = null;
            $this->vehiclePrice = null;
            return;
        }

        $this->isLoadingBrands = true;
        $this->brands = Brand::where("category_id", $this->categoryId)
            ->orderBy("name")
            ->get();
        $this->isLoadingBrands = false;

        $this->isLoadingGrades = true;
        $grades = Grade::where("category_id", $this->categoryId)
            ->orderBy("name")
            ->get();
        $this->grades = $grades;
        $this->isLoadingGrades = false;

        if (!$grades->isEmpty()) {
            $defaultGrade = $grades->firstWhere("is_default", true);
            if ($defaultGrade) {
                $this->gradeId = $defaultGrade->id;
            }
        }
    }

    /**
     * Handler perubahan kategori dari select box.
     *
     * @param mixed $value
     */
    public function onCategoryChange($value): void
    {
        $this->categoryId = $value ?: null;
        $this->updatedCategory();
    }

    /**
     * Menentukan apakah kategori menggunakan skema emas.
     */
    /**
     * Menentukan apakah kategori menggunakan skema emas.
     */
    private function isGoldScheme(): bool
    {
        return $this->pawnSchemeCode === "gold_weight_based";
    }

    private function isVehicleScheme(): bool
    {
        return $this->isVehicleSchemeFlag ?? false;
    }

    public function getIsVehicleSchemeProperty(): bool
    {
        return $this->isVehicleScheme();
    }

    public function updatedVehiclePrice($value): void
    {
        $price = (float) preg_replace('/[^0-9.]/', '', (string) $value);

        if (!$this->isVehicleScheme()) {
            return;
        }

        if ($price <= 0) {
            $this->hargaBarang = null;
            $this->hargaBarangFormatted = "";
            $this->nilaiTaksiran = null;
            $this->nilaiTaksiranFormatted = "";
            $this->maksimalPinjaman = null;
            $this->maksimalPinjamanFormatted = "";
            $this->loanAmount = 0;
            $this->loanAmountInput = "0";
            $this->loanAmountInfo = "";
            return;
        }

        $this->vehiclePrice = $price;

        $this->hargaBarang = $price;
        $this->hargaBarangFormatted = $this->formatCurrency($price);

        // nilai taksiran kendaraan = harga kendaraan
        $this->nilaiTaksiran = ($this->patokTaksiran / 100) * $price;
        $this->nilaiTaksiranFormatted = $this->formatInteger(
            (int) $this->nilaiTaksiran,
        );

        $this->maksimalPinjaman = $this->nilaiTaksiran * ($this->plafonPinjaman / 100);
        $this->maksimalPinjaman = (int) round($this->maksimalPinjaman);
        $this->maksimalPinjamanFormatted = $this->formatCurrency($this->maksimalPinjaman);

        $this->refreshBranchBalance();
        $this->applyAutoLoanAmountFromMaxLoan();

        if (
            $this->interestType === "tenor" &&
            $this->selectedTenorDays !== null
        ) {
            $this->applyTenorSelection();
        } elseif (
            $this->interestType === "frekuensi" &&
            $this->selectedFrequencyInterestRateId !== null
        ) {
            $this->applyFrequencySelection();
        }
    }

    private function isFrequencyBased(): bool
    {
        return $this->pawnSchemeCode === "frequency_based";
    }

    /**
     * Reset data perhitungan emas.
     */
    private function resetGoldInputs(): void
    {
        $this->selectedCarat = null;
        $this->goldWeight = null;
        $this->goldPrice = null;
        $this->goldEstimate = null;
        $this->goldMaxLoan = null;
        $this->goldPriceError = "";
        $this->goldRateInfo = null;
        $this->goldRateWarning = null;
    }

    /**
     * Ambil daftar karat dengan caching.
     *
     * @return array<int, \App\Models\PriceGold>
     */
    /**
     * Ambil daftar karat dengan caching.
     *
     * @return array<int, \App\Models\PriceGold>
     */
    private function loadCaratOptions(): array
    {
        return Cache::remember("price_gold_carat_options", 300, function () {
            return PriceGold::orderBy("price_per_gram")->get()->all();
        });
    }

    /**
     * Validasi dan hitung taksiran emas ketika karat berubah.
     */
    /**
     * Validasi dan hitung taksiran emas ketika karat berubah.
     */
    public function updatedSelectedCarat(): void
    {
        if ($this->isGoldScheme() && !$this->goldItemId) {
            $this->addError(
                "goldItemId",
                "Pilih item emas terlebih dahulu sebelum memilih karat.",
            );
            $this->selectedCarat = null;
            return;
        }

        $this->resetErrorBag("selectedCarat");

        if (!$this->selectedCarat) {
            $this->addError("selectedCarat", "Karat emas wajib dipilih.");
        }

        $this->calculateTaksiran();
    }

    /**
     * Validasi dan hitung taksiran emas ketika berat berubah.
     */
    /**
     * Validasi dan hitung taksiran emas ketika berat berubah.
     */
    public function updatedGoldWeight(): void
    {
        $this->resetErrorBag("goldWeight");

        if ($this->goldWeight === null || $this->goldWeight === "") {
            $this->calculateTaksiran();
            return;
        }

        $weightValue = $this->goldWeight;

        if (is_string($weightValue)) {
            $weightValue = str_replace(",", ".", $weightValue);
            $weightValue = preg_replace("/[^0-9.]/", "", $weightValue);
        }

        if ($weightValue === "" || !is_numeric($weightValue)) {
            $this->addError("goldWeight", "Berat emas harus berupa angka.");
            return;
        }

        $numericWeight = (float) $weightValue;

        if ($numericWeight <= 0) {
            $this->addError("goldWeight", "Berat emas harus lebih dari 0.");
            return;
        }

        $formatted = number_format($numericWeight, 2, ".", "");

        if (!preg_match('/^\d{1,5}(\.\d{1,2})?$/', $formatted)) {
            $this->addError(
                "goldWeight",
                "Berat emas maksimal 5 digit dengan 2 angka desimal.",
            );
            return;
        }

        $this->goldWeight = $numericWeight;

        $this->calculateTaksiran();
    }

    /**
     * Validasi serial number secara realtime saat input berubah.
     *
     * @param mixed $value
     */
    public function updatedSerialNumber($value): void
    {
        if ($this->isGoldScheme() && $this->goldWithoutLetter) {
            $this->serialNumber = "TANPA SURAT";
            $this->resetErrorBag("serialNumber");
            return;
        }

        if (is_string($value)) {
            $normalizedSpacing = preg_replace('/\s+/', ' ', trim($value));

            if (is_string($normalizedSpacing) && $normalizedSpacing !== $value) {
                $this->serialNumber = $normalizedSpacing;
            }
        }

        $this->resetErrorBag("serialNumber");
        $this->validateOnly("serialNumber");

        if ($this->getErrorBag()->has("serialNumber")) {
            return;
        }

        $this->ensureSerialNumberAvailable();
    }

    public function updatedDescription(): void
    {
        $this->refreshDescriptionWarning();
    }

    public function updatedGoldWithoutLetter($value): void
    {
        $this->goldWithoutLetter = filter_var($value, FILTER_VALIDATE_BOOLEAN);

        if (! $this->isGoldScheme()) {
            $this->goldWithoutLetter = false;
            return;
        }

        if ($this->goldWithoutLetter) {
            $this->serialNumber = "TANPA SURAT";
            $this->resetErrorBag("serialNumber");
            return;
        }

        if ($this->normalizeSerialNumber($this->serialNumber) === "TANPA SURAT") {
            $this->serialNumber = null;
        }
    }

    /**
     * Hitung nilai taksiran dan maksimal pinjaman emas secara realtime.
     */
    public function calculateTaksiran($isSubmit = false): void
    {
        if (!$this->isGoldScheme()) {
            return;
        }

        $this->goldPriceError = "";
        $this->goldRateWarning = null;
        $this->goldRateInfo = null;

        if (!$this->validateGoldInputs()) {
            $this->resetGoldCalculationOutputs();
            return;
        }

        $this->performGoldCalculation($isSubmit);
    }

    /**
     * Validasi input emas sebelum perhitungan.
     */
    private function validateGoldInputs(): bool
    {
        if (!$this->categoryId) {
            $this->addError(
                "categoryId",
                "Kategori wajib dipilih untuk perhitungan emas.",
            );
            return false;
        }

        if (!$this->goldItemId) {
            $this->addError(
                "goldItemId",
                "Item emas wajib dipilih untuk perhitungan emas.",
            );
            return false;
        }

        if (!$this->selectedCarat) {
            $this->addError("selectedCarat", "Karat emas wajib dipilih.");
            return false;
        }

        if ($this->goldWeight === null || $this->goldWeight <= 0) {
            $this->addError("goldWeight", "Berat emas harus lebih dari 0.");
            return false;
        }

        $formatted = number_format((float) $this->goldWeight, 2, ".", "");

        if (!preg_match('/^\d{1,5}(\.\d{1,2})?$/', $formatted)) {
            $this->addError(
                "goldWeight",
                "Berat emas maksimal 5 digit dengan 2 angka desimal.",
            );
            return false;
        }

        $caratValue = (int) filter_var(
            $this->selectedCarat,
            FILTER_SANITIZE_NUMBER_INT,
        );

        if ($caratValue <= 0) {
            $this->goldPriceError = "Format karat tidak valid.";
            return false;
        }

        return true;
    }

    /**
     * Reset output perhitungan emas dan pinjaman.
     */
    private function resetGoldCalculationOutputs(): void
    {
        $this->nilaiTaksiran = null;
        $this->maksimalPinjaman = null;
        $this->nilaiTaksiranFormatted = "";
        $this->maksimalPinjamanFormatted = "";
        $this->loanAmount = 0;
        $this->loanAmountInput = "0";
        $this->loanAmountInfo = "";
        $this->setAdminAmount(0);
    }

    /**
     * Jalankan perhitungan taksiran emas dan maksimal pinjaman.
     */
    private function performGoldCalculation($isSubmit = false): void
    {
        $category = Category::find($this->categoryId);

        if (!$category) {
            $this->addError("categoryId", "Master category tidak ditemukan.");
            $this->resetGoldCalculationOutputs();
            return;
        }

        if (!$this->ensureTodayGoldPriceIsAvailable()) {
            $this->resetGoldCalculationOutputs();
            return;
        }

        $loanDate = $this->loanDateFormatted
            ? Carbon::createFromFormat(
                "d-m-Y",
                $this->loanDateFormatted,
            )->toDateString()
            : Carbon::today()->toDateString();

        $goldRate = $this->getGoldRatePerGram($this->selectedCarat, $loanDate);

        if ($goldRate === null) {
            $this->goldPriceError =
                "Harga emas untuk karat yang dipilih belum tersedia.";
            $this->resetGoldCalculationOutputs();
            return;
        }

        $this->goldPrice = $goldRate;

        $estimate = $this->calculateGoldEstimateValue(
            $this->goldPrice,
            (float) $this->goldWeight,
        );

        $loanPlafondPercentage =
            $category->plafon_pinjaman_max_percentage ?: 80.0;
        $loanPlafondRatio = (float) $loanPlafondPercentage / 100;

        $maxLoanRaw = $estimate * $loanPlafondRatio;

        $this->nilaiTaksiran = $this->floorAmount($estimate);
        $this->maksimalPinjaman = $this->roundLoanAmount($maxLoanRaw);

        $this->nilaiTaksiranFormatted = $this->formatInteger(
            (int) $this->nilaiTaksiran,
        );
        $this->maksimalPinjamanFormatted = $this->formatCurrency(
            $this->maksimalPinjaman,
        );

        $this->refreshBranchBalance();
        if (!$isSubmit) {
            $this->applyAutoLoanAmountFromMaxLoan();
        }

        $this->plafonPercentage = $loanPlafondPercentage;

        if (
            $this->interestType === "tenor" &&
            $this->selectedTenorDays !== null
        ) {
            $this->applyTenorSelection();
        } elseif (
            $this->interestType === "frekuensi" &&
            $this->selectedFrequencyInterestRateId !== null
        ) {
            $this->applyFrequencySelection();
        }
    }

    /**
     * Ambil rate emas per gram berdasarkan karat dan tanggal dengan caching.
     *
     * @param string $caratType
     * @param string $loanDate
     * @return float|null
     */
    private function getGoldRatePerGram(
        string $caratType,
        string $loanDate,
    ): ?float {
        $cacheKey = "gold_rate_" . md5($caratType . "|" . $loanDate);

        try {
            $gold = Cache::remember($cacheKey, 300, function () use (
                $caratType,
                $loanDate,
            ) {
                $rateForDate = PriceGold::where("carat_type", $caratType)
                    ->whereDate("date_by_tokoemas", $loanDate)
                    ->orderByDesc("time_by_tokoemas")
                    ->first();

                if ($rateForDate) {
                    return $rateForDate;
                }

                $fallback = PriceGold::where("carat_type", $caratType)
                    ->orderByDesc("date_by_tokoemas")
                    ->orderByDesc("time_by_tokoemas")
                    ->first();

                if ($fallback) {
                    $this->goldRateWarning =
                        "Rate emas terbaru tidak ditemukan untuk tanggal transaksi. Menggunakan rate terakhir yang tersedia.";
                }

                return $fallback;
            });
        } catch (\Throwable $e) {
            Log::error(
                "Gagal mengambil rate emas untuk perhitungan taksiran.",
                [
                    "carat_type" => $caratType,
                    "loan_date" => $loanDate,
                    "exception" => $e,
                ],
            );

            $fallback = PriceGold::where("carat_type", $caratType)
                ->orderByDesc("date_by_tokoemas")
                ->orderByDesc("time_by_tokoemas")
                ->first();

            if (!$fallback) {
                return null;
            }

            $this->goldRateWarning =
                "Terjadi gangguan koneksi ke database. Menggunakan rate emas terakhir yang tersedia.";
            $gold = $fallback;
        }

        if (!$gold) {
            return null;
        }

        $date = $gold->date_by_tokoemas
            ? Carbon::parse($gold->date_by_tokoemas)->format("d-m-Y")
            : null;

        $this->goldRateInfo = $date
            ? $date . " " . ($gold->time_by_tokoemas ?? "")
            : null;

        if ($this->goldRateWarning) {
            $this->dispatch(
                "gold-rate-warning",
                message: $this->goldRateWarning,
            );
        }

        return (float) $gold->price_per_gram;
    }

    private function ensureTodayGoldPriceIsAvailable(): bool
    {
        $today = Carbon::today()->toDateString();

        try {
            $latest = PriceGold::orderByDesc("created_at")->first();
        } catch (\Throwable $e) {
            Log::error("Gagal memeriksa update harga emas hari ini.", [
                "exception" => $e,
            ]);

            $this->goldPriceError =
                "Terjadi gangguan saat memeriksa harga emas. Transaksi emas tidak dapat diproses saat ini.";
            $this->goldRateWarning = $this->goldPriceError;
            $this->dispatch(
                "gold-rate-warning",
                message: $this->goldRateWarning,
            );

            return false;
        }

        if (!$latest) {
            $this->goldPriceError =
                "Harga emas belum tersedia. Transaksi emas tidak dapat diproses.";
            $this->goldRateWarning = $this->goldPriceError;
            $this->dispatch(
                "gold-rate-warning",
                message: $this->goldRateWarning,
            );

            return false;
        }

        $lastDate = $latest->date_by_tokoemas
            ? Carbon::parse($latest->date_by_tokoemas)->toDateString()
            : null;

        if ($lastDate !== $today) {
            $this->goldPriceError =
                "Harga emas belum diperbarui hari ini. Transaksi emas tidak dapat diproses.";
            $this->goldRateWarning = $this->goldPriceError;
            $this->dispatch(
                "gold-rate-warning",
                message: $this->goldRateWarning,
            );

            return false;
        }

        return true;
    }

    /**
     * Hitung nilai taksiran emas berdasarkan harga emas per gram sesuai karat.
     *
     * @param float $goldPrice
     * @param float $weight
     * @return float
     */
    private function calculateGoldEstimateValue(
        float $goldPrice,
        float $weight,
    ): float {
        return $goldPrice * $weight;
    }

    /**
     * Handler perubahan brand untuk skema non-emas.
     *
     * @param mixed $value
     */
    public function onBrandChange($value): void
    {
        if ($this->isGoldScheme() || $this->isVehicleScheme()) {
            return;
        }

        if (!$this->categoryId) {
            $this->brandId = null;
            $this->items = [];
            $this->addError("brandId", "Pilih kategori terlebih dahulu.");

            return;
        }

        $this->brandId = $value ?: null;
        $this->itemId = null;
        $this->resetCalculation();
        $this->resetErrorBag(["brandId", "itemId", "gradeId"]);

        if (!$this->brandId) {
            $this->items = [];

            return;
        }

        if (
            !Brand::where("id", $this->brandId)
                ->where("category_id", $this->categoryId)
                ->exists()
        ) {
            $this->brandId = null;
            $this->items = [];
            $this->addError(
                "brandId",
                "Brand tidak valid untuk kategori yang dipilih.",
            );

            return;
        }

        $this->isLoadingItems = true;

        $this->items = Item::where("brand_id", $this->brandId)
            ->orderBy("name")
            ->get();

        $this->isLoadingItems = false;
    }

    /**
     * Handler perubahan item emas untuk skema emas.
     *
     * @param mixed $value
     */
    public function onGoldItemChange($value): void
    {
        if ($this->isGoldScheme() || $this->isVehicleScheme()) {
            return;
        }

        $this->goldItemId = $value ? (int) $value : null;
        $this->resetGoldInputs();
        $this->resetErrorBag(["goldItemId", "selectedCarat", "goldWeight"]);
    }

    /**
     * Handler perubahan item untuk skema non-emas.
     *
     * @param mixed $value
     */
    public function onItemChange($value): void
    {
        if ($this->isGoldScheme()) {
            return;
        }

        if (!$this->brandId || !$this->categoryId) {
            $this->itemId = null;
            $this->gradeId = null;
            $this->grades = [];
            $this->addError(
                "itemId",
                "Pilih kategori dan brand terlebih dahulu.",
            );

            return;
        }

        $this->itemId = $value ?: null;
        $this->resetCalculation();
        $this->resetErrorBag(["itemId"]);

        if (!$this->itemId) {
            return;
        }
        $this->recalculateTaksiran();
    }

    /**
     * Handler perubahan grade.
     *
     * @param mixed $value
     */
    public function onGradeChange($value): void
    {
        $this->gradeId = $value ?: null;
        $this->resetErrorBag(["gradeId"]);
        $this->recalculateTaksiran();
    }

    /**
     * Reset seluruh perhitungan taksiran dan bunga.
     */
    private function resetCalculation(): void
    {
        $this->nilaiTaksiran = null;
        $this->maksimalPinjaman = null;
        $this->nilaiTaksiranFormatted = "";
        $this->maksimalPinjamanFormatted = "";
        $this->hargaBarang = null;
        $this->gradePercentage = null;
        $this->hpsSetelahGrade = null;
        $this->patokPercentage = null;
        $this->plafonPercentage = null;
        $this->hargaBarangFormatted = "";
        $this->hpsSetelahGradeFormatted = "";
        $this->loanAmount = 0;
        $this->loanAmountInput = "0";
        $this->loanAmountInfo = "";
        $this->setAdminAmount(0);
        $this->tenorFieldEnabled = false;
        $this->interestType = null;
        $this->tenorOptions = [];
        $this->tenorSummaries = [];
        $this->selectedTenorDays = null;
        $this->frequencyOptions = [];
        $this->frequencySummaries = [];
        $this->selectedFrequencyInterestRateId = null;
        $this->selectedInterestRate = null;
        $this->selectedPeriodDays = null;
        $this->estimatedInterestAmount = null;
        $this->totalInterestAmount = null;
        $this->totalInterestAmountFormatted = "";
        $this->totalRepaymentAmount = null;
        $this->totalRepaymentAmountFormatted = "";
        $this->selectedFrequencyDays = null;
        $this->selectedPaymentsCount = null;
        $this->selectedDueDateFormatted = "";
        $this->tenorDescription = "";
    }

    /**
     * Hitung ulang taksiran untuk skema non-emas.
     */
    private function recalculateTaksiran(): void
    {
        $this->resetCalculation();

        if (!$this->itemId || !$this->categoryId) {
            return;
        }

        $item = Item::find($this->itemId);

        if (!$item) {
            $this->addError("itemId", "Master items tidak ditemukan.");

            return;
        }

        if (is_null($item->price)) {
            $this->addError("itemId", "Harga barang tidak tersedia.");

            return;
        }

        $category = Category::find($this->categoryId);

        if (!$category) {
            $this->addError("categoryId", "Master category tidak ditemukan.");

            return;
        }

        if (
            !$category->patok_taksiran_max_percentage ||
            !$category->plafon_pinjaman_max_percentage
        ) {
            $this->addError("categoryId", "Persentase kategori belum diatur.");

            return;
        }

        $grade = null;

        if ($this->gradeId) {
            $grade = Grade::find($this->gradeId);

            if (!$grade) {
                $this->addError("gradeId", "Grade tidak ditemukan.");

                return;
            }
        } else {
            $hasAnyGrade = Grade::where(
                "category_id",
                $this->categoryId,
            )->exists();

            if ($hasAnyGrade) {
                $this->addError("gradeId", "Grade belum dipilih.");

                return;
            }
        }

        $hps = $item->price;

        if ($grade && $grade->hps_percentage) {
            $this->gradePercentage = $grade->hps_percentage;
            $hpsAfterGrade = FormulaService::applyPercentage(
                $hps,
                $grade->hps_percentage,
            );
        } else {
            $this->gradePercentage = null;
            $hpsAfterGrade = $hps;
        }

        $this->hargaBarang = $hps;
        $this->hpsSetelahGrade = $hpsAfterGrade;
        $this->patokPercentage = $category->patok_taksiran_max_percentage;
        $this->plafonPercentage = $category->plafon_pinjaman_max_percentage;
        $this->nilaiTaksiran = FormulaService::calculateTaksiran(
            $hpsAfterGrade,
            $category->patok_taksiran_max_percentage,
        );

        $rawMaksimalPinjaman = FormulaService::calculateMaxLoan(
            $this->nilaiTaksiran,
            $category->plafon_pinjaman_max_percentage,
        );
        $this->maksimalPinjaman = $this->roundLoanAmount($rawMaksimalPinjaman);

        $this->refreshBranchBalance();
        $this->applyAutoLoanAmountFromMaxLoan();

        $this->hargaBarangFormatted = $this->formatCurrency($this->hargaBarang);
        $this->hpsSetelahGradeFormatted = $this->formatCurrency(
            $this->hpsSetelahGrade,
        );
        $this->nilaiTaksiranFormatted = $this->formatInteger(
            (int) $this->nilaiTaksiran,
        );
        $this->maksimalPinjamanFormatted = $this->formatCurrency(
            $this->maksimalPinjaman,
        );

        $this->loadInterestConfiguration($category);
    }

    /**
     * Format nilai float ke string mata uang.
     *
     * @param float|null $value
     * @return string
     */
    private function formatCurrency(?float $value): string
    {
        if (is_null($value)) {
            return "";
        }

        return number_format($value, 2, ",", ".");
    }

    /**
     * Format integer ke string dengan pemisah ribuan.
     *
     * @param int|null $value
     * @return string
     */
    private function formatInteger(?int $value): string
    {
        if (is_null($value)) {
            return "";
        }

        return number_format($value, 0, ",", ".");
    }

    private function parseNominalInput(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }

        if (is_int($value)) {
            return $value >= 0 ? $value : 0;
        }

        if (is_float($value)) {
            return $value >= 0 ? (int) round($value) : 0;
        }

        if (!is_string($value)) {
            return null;
        }

        $digitsOnly = preg_replace("/[^0-9]/", "", $value);

        if ($digitsOnly === null || $digitsOnly === "") {
            return null;
        }

        return (int) $digitsOnly;
    }

    private function setAdminAmount(mixed $value): void
    {
        $amount = $this->parseNominalInput($value) ?? 0;

        $this->adminAmount = (float) $amount;
        $this->adminAmountInput = $this->formatInteger($amount);
        $this->adminAmountFormatted = $this->formatCurrency($this->adminAmount);
    }

    private function normalizeAdminPaymentType(?string $value): string
    {
        return in_array($value, ["paid_direct", "deducted_from_loan"], true)
            ? $value
            : "paid_direct";
    }

    public function updatedAdminPaymentType(): void
    {
        $this->adminPaymentType = $this->normalizeAdminPaymentType(
            $this->adminPaymentType,
        );
    }

    public function updatedDisbursementMethod(): void
    {
        $this->disbursementMethod = $this->normalizeDisbursementMethod(
            $this->disbursementMethod,
        );

        $this->refreshBranchBalance();
        $this->handleLoanAmountChange();
    }

    public function updatedTransferAccountName($value): void
    {
        $this->transferAccountName = $this->normalizeTransferField($value);
    }

    public function updatedTransferAccountNumber($value): void
    {
        $this->transferAccountNumber = $this->normalizeTransferField($value);
    }

    public function updatedTransferBankName($value): void
    {
        $this->transferBankName = $this->normalizeTransferField($value);
    }

    private function adminPaymentTypeLabel(): string
    {
        return $this->adminPaymentType === "deducted_from_loan"
            ? "Potong dari pinjaman"
            : "Dibayar langsung";
    }

    private function normalizeDisbursementMethod(?string $value): string
    {
        return Loan::normalizeDisbursementMethod($value);
    }

    private function disbursementMethodLabel(): string
    {
        return $this->disbursementMethod === Loan::DISBURSEMENT_METHOD_TRANSFER
            ? "Transfer"
            : "Cash";
    }

    private function normalizeTransferField($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim((string) $value));

        if (! is_string($normalized) || $normalized === "") {
            return null;
        }

        return $normalized;
    }

    private function fundingSourceLabel(): string
    {
        return $this->disbursementMethod === Loan::DISBURSEMENT_METHOD_TRANSFER
            ? "kas cabang head office"
            : "kas cabang";
    }

    public function netDisbursementAmount(): int
    {
        $loanAmount = (int) ($this->loanAmount ?? 0);

        if ($this->adminPaymentType !== "deducted_from_loan") {
            return $loanAmount;
        }

        return max(0, $loanAmount - (int) round((float) ($this->adminAmount ?? 0)));
    }

    private function refreshAdminAmount(): void
    {
        $this->resetErrorBag("adminAmountInput");

        $this->setAdminAmount($this->adminAmountInput);
    }

    private function ensureAdminAmountIsValid(): bool
    {
        $this->resetErrorBag("adminAmountInput");

        if ($this->loanAmount === null || $this->loanAmount <= 0) {
            $this->addError(
                "adminAmountInput",
                "Jumlah pinjaman harus diisi terlebih dahulu sebelum menentukan biaya admin.",
            );
            return false;
        }

        $this->setAdminAmount($this->adminAmountInput);

        return true;
    }

    private function floorAmount(float $value): float
    {
        return (float) floor($value);
    }

    /**
     * Validasi pilihan barang dan foto jaminan.
     */
    public function validateSelection(): void
    {
        $rules = $this->rules();

        $uploads = $this->collateralUploads;
        $uploadsCount = 0;

        if (is_array($uploads)) {
            $uploadsCount = count($uploads);
        } elseif ($uploads) {
            $uploadsCount = 1;
        }

        $existingPhotosCount = is_array($this->collateralPhotos)
            ? count($this->collateralPhotos)
            : 0;

        if ($uploadsCount === 0 && $existingPhotosCount > 0) {
            unset($rules["collateralUploads"], $rules["collateralUploads.*"]);
        }

        $this->validate($rules);
    }

    /**
     * Normalisasi dan validasi input jumlah pinjaman.
     */
    public function handleLoanAmountChange(): void
    {
        if (is_null($this->maksimalPinjaman)) {
            $this->loanAmount = 0;
            $this->loanAmountInput = "0";
            $this->loanAmountInfo = "";
            $this->setAdminAmount(0);
            $this->estimatedInterestAmount = null;
            $this->totalInterestAmount = null;
            $this->totalInterestAmountFormatted = "";
            $this->totalRepaymentAmount = null;
            $this->totalRepaymentAmountFormatted = "";

            return;
        }

        $rawInput = $this->loanAmountInput ?? "";
        $digitsOnly = preg_replace("/[^0-9]/", "", $rawInput);

        if ($digitsOnly === "" || $digitsOnly === null) {
            $this->loanAmount = 0;
            $this->loanAmountInput = "";
            $this->loanAmountInfo = "";
            $this->setAdminAmount(0);
            $this->estimatedInterestAmount = null;
            $this->totalInterestAmount = null;
            $this->totalInterestAmountFormatted = "";
            $this->totalRepaymentAmount = null;
            $this->totalRepaymentAmountFormatted = "";

            return;
        }

        $value = (int) $digitsOnly;
        $maxLoan = (int) $this->maksimalPinjaman;
        $branchLimit = $this->calculateBranchLoanLimit();
        $fundingSourceLabel = $this->fundingSourceLabel();

        if ($branchLimit <= 0) {
            $value = 0;
            $this->loanAmountInfo =
                ucfirst($fundingSourceLabel) . " tidak mencukupi untuk pencairan pinjaman.";
        } elseif ($value > $branchLimit) {
            $value = $branchLimit;
            $this->loanAmountInfo =
                "Jumlah pinjaman tidak boleh melebihi {$fundingSourceLabel} yang tersedia.";
        } elseif ($value > $maxLoan) {
            $value = $maxLoan;
            $this->loanAmountInfo =
                "Jumlah pinjaman tidak boleh melebihi maksimal pinjaman.";
        } elseif ($value % 10_000 != 0 && $value < 20_000_000) {
            $lebih = $value % 10_000;
            $this->loanAmountInfo =
                "Jumlah pinjaman harus kelipatan Rp10.000. Silakan kurangi Rp" .
                number_format($lebih, 0, ",", ".") .
                ".";
        } elseif ($value % 100_000 != 0 && $value >= 20_000_000) {
            $lebih = $value % 100_000;
            $this->loanAmountInfo =
                "Jumlah pinjaman harus kelipatan Rp 100.000. Silahkan kurangi Rp" .
                number_format($lebih, 0, ",", ".") .
                ".";
        } else {
            $this->loanAmountInfo = "";
        }

        $this->loanAmount = $value;
        $this->loanAmountInput = $this->formatInteger($this->loanAmount);
        $this->refreshAdminAmount();

        if (
            $this->interestType === "tenor" &&
            $this->selectedTenorDays !== null
        ) {
            $this->applyTenorSelection();
        } elseif (
            $this->interestType === "frekuensi" &&
            $this->selectedFrequencyInterestRateId !== null
        ) {
            $this->applyFrequencySelection();
        }
    }

    public function updatedAdminAmountInput(): void
    {
        $this->refreshAdminAmount();
        $this->recalculateInterestAmounts();
    }

    /**
     * Muat konfigurasi bunga berdasarkan kategori.
     *
     * @param Category $category
     */
    private function loadInterestConfiguration(Category $category): void
    {
        $this->interestType = $category->tipe_perhitungan_bunga;
        $this->tenorFieldEnabled = false;
        $this->tenorOptions = [];
        $this->tenorSummaries = [];
        $this->frequencyOptions = [];
        $this->frequencySummaries = [];
        $this->selectedTenorDays = null;
        $this->selectedFrequencyInterestRateId = null;
        $this->selectedInterestRate = null;
        $this->selectedPeriodDays = null;
        $this->estimatedInterestAmount = null;
        $this->selectedDueDateFormatted = "";
        $this->tenorDescription = "";

        if ($this->interestType === "tenor") {
            $baseDate = Carbon::today();
            $rates = LoanInterestRate::where("category_id", $category->id)
                ->whereNotNull("rate")
                ->orderBy("duration_days")
                ->get();

            if ($rates->isEmpty()) {
                $this->tenorDescription =
                    "Konfigurasi tenor belum tersedia untuk kategori ini.";

                return;
            }

            $this->tenorOptions = $rates
                ->map(function (LoanInterestRate $rate) {
                    return [
                        "duration_days" => $rate->duration_days,
                        "rate" => $rate->rate,
                    ];
                })
                ->values()
                ->all();

            $loanAmount = $this->loanAmount;

            $this->tenorSummaries = $rates
                ->map(function (LoanInterestRate $rate) use (
                    $loanAmount,
                    $baseDate,
                ) {
                    $duration = (int) $rate->duration_days;
                    $dueDate = $baseDate
                        ->copy()
                        ->addDays($duration)
                        ->format("d-m-Y");

                    $totalInterestAmount = null;
                    $totalRepayment = null;

                    if (!is_null($loanAmount)) {
                        $totalInterestAmount = FormulaService::calculateInterestAmount(
                            $loanAmount,
                            (float) $rate->rate,
                        );
                        $totalRepayment = FormulaService::calculateTotalRepaymentByTenorFrequency(
                            $loanAmount,
                            $totalInterestAmount,
                            $duration,
                            $duration,
                            0,
                        );
                    }

                    return [
                        "duration_days" => $duration,
                        "rate" => (float) $rate->rate,
                        "due_date" => $dueDate,
                        "total_interest_amount" => $totalInterestAmount,
                        "total_repayment" => $totalRepayment,
                    ];
                })
                ->values()
                ->all();

            $first = $this->tenorOptions[0];
            $this->selectedTenorDays = $first["duration_days"];
            $this->tenorFieldEnabled = true;
            $this->applyTenorSelection();

            return;
        }

        if ($this->interestType === "frekuensi") {
            $frequencies = Frequency::where(
                "category_id",
                $category->id,
            )->get();

            if ($frequencies->isEmpty()) {
                $this->tenorDescription =
                    "Konfigurasi frekuensi belum tersedia untuk kategori ini.";

                return;
            }

            $frequencyIds = $frequencies->pluck("id");

            $rates = FrequencyInterestRate::with("frequency")
                ->whereIn("frequency_id", $frequencyIds)
                ->orderBy("duration_days")
                ->get();

            if ($rates->isEmpty()) {
                $this->tenorDescription =
                    "Konfigurasi frekuensi belum tersedia untuk kategori ini.";

                return;
            }

            $this->frequencyOptions = $rates
                ->map(function (FrequencyInterestRate $rate) {
                    return [
                        "id" => $rate->id,
                        "frequency_id" => $rate->frequency_id,
                        "duration_days" => $rate->duration_days,
                        "period_days" => optional($rate->frequency)
                            ->duration_days,
                        "rate" => $rate->rate,
                    ];
                })
                ->values()
                ->all();

            $baseDate = Carbon::today();
            $loanAmount = $this->loanAmount;

            $this->frequencySummaries = $rates
                ->map(function (FrequencyInterestRate $rate) use (
                    $baseDate,
                    $loanAmount,
                ) {
                    $periodDays = (int) optional($rate->frequency)
                        ->duration_days;
                    $frequencyDays = (int) $rate->duration_days;

                    $dueDate = $baseDate
                        ->copy()
                        ->addDays($periodDays)
                        ->format("d-m-Y");

                    $paymentsCount = null;
                    $totalRate = null;
                    $totalInterestAmount = null;
                    $totalRepayment = null;

                    if ($frequencyDays > 0 && $periodDays > 0) {
                        $paymentsCount = (int) ceil($periodDays / $frequencyDays);
                        $totalRate = FormulaService::calculateTotalRate(
                            $paymentsCount,
                            (float) $rate->rate,
                        );

                        if (!is_null($loanAmount)) {
                            $interestPerFrequency = FormulaService::calculateInterestAmount(
                                $loanAmount,
                                (float) $rate->rate,
                            );
                            $totalInterestAmount =
                                $interestPerFrequency *
                                $paymentsCount;
                            $totalRepayment = FormulaService::calculateTotalRepayment(
                                $loanAmount,
                                $totalInterestAmount,
                                0,
                            );
                        }
                    }

                    return [
                        "id" => $rate->id,
                        "period_days" => $periodDays,
                        "frequency_days" => $frequencyDays,
                        "payments_count" => $paymentsCount,
                        "rate_per_frequency" => (float) $rate->rate,
                        "total_rate" => $totalRate,
                        "due_date" => $dueDate,
                        "total_interest_amount" => $totalInterestAmount,
                        "total_repayment" => $totalRepayment,
                    ];
                })
                ->values()
                ->all();

            $first = $this->frequencyOptions[0];
            $this->selectedFrequencyInterestRateId = $first["id"];
            $this->tenorFieldEnabled = true;
            $this->applyFrequencySelection();
        }
    }

    /**
     * Handler ketika tenor dipilih di UI.
     */
    public function updatedSelectedTenorDays(): void
    {
        $this->applyTenorSelection();
    }

    /**
     * Handler ketika frekuensi bunga dipilih di UI.
     */
    public function updatedSelectedFrequencyInterestRateId(): void
    {
        $this->applyFrequencySelection();
    }

    public function toggleNegotiation(): void
    {
        $this->resetErrorBag(["negoRateTenor", "negoRateFrequency"]);
        $this->isNego = !$this->isNego;

        if (!$this->isNego) {
            $this->negoRateTenor = null;
            $this->negoRateFrequency = null;
            $this->recalculateInterestAmounts();
            return;
        }

        if ($this->interestType === "tenor") {
            if (
                $this->negoRateTenor === null &&
                $this->selectedInterestRate !== null
            ) {
                $this->negoRateTenor = number_format(
                    (float) $this->selectedInterestRate,
                    2,
                    ".",
                    "",
                );
            }
        } elseif ($this->interestType === "frekuensi") {
            if (
                $this->negoRateFrequency === null &&
                $this->selectedInterestRate !== null
            ) {
                $this->negoRateFrequency = number_format(
                    (float) $this->selectedInterestRate,
                    2,
                    ".",
                    "",
                );
            }
        }

        $this->recalculateInterestAmounts();
    }

    public function updatedNegoRateTenor(): void
    {
        if (!$this->isNego || $this->interestType !== "tenor") {
            return;
        }

        $this->validateNegotiationInputs();
        $this->recalculateInterestAmounts();
    }

    public function updatedNegoRateFrequency(): void
    {
        if (!$this->isNego || $this->interestType !== "frekuensi") {
            return;
        }

        $this->validateNegotiationInputs();
        $this->recalculateInterestAmounts();
    }

    /**
     * Terapkan perhitungan bunga berdasarkan tenor.
     */
    private function applyTenorSelection(): void
    {
        if (
            $this->interestType !== "tenor" ||
            $this->selectedTenorDays === null
        ) {
            return;
        }

        $option = collect($this->tenorOptions)->firstWhere(
            "duration_days",
            $this->selectedTenorDays,
        );

        if (!$option) {
            $this->tenorDescription = "Tenor yang dipilih tidak ditemukan.";

            return;
        }

        $this->selectedInterestRate = (float) $option["rate"];
        $this->selectedPeriodDays = (int) $option["duration_days"];

        $this->selectedPaymentsCount = 1;
        $this->selectedFrequencyDays = null;
        $this->recalculateInterestAmounts();

        if ($this->selectedPeriodDays !== null) {
            $this->selectedDueDateFormatted = Carbon::today()
                ->addDays($this->selectedPeriodDays)
                ->format("d-m-Y");
        }
    }

    /**
     * Terapkan perhitungan bunga berdasarkan frekuensi pembayaran.
     */
    private function applyFrequencySelection(): void
    {
        if (
            $this->interestType !== "frekuensi" ||
            $this->selectedFrequencyInterestRateId === null
        ) {
            return;
        }

        $option = collect($this->frequencyOptions)->firstWhere(
            "id",
            $this->selectedFrequencyInterestRateId,
        );

        if (!$option) {
            $this->tenorDescription =
                "Frekuensi pembayaran yang dipilih tidak ditemukan.";

            return;
        }

        $this->selectedInterestRate = (float) $option["rate"];

        $periodDays = isset($option["period_days"])
            ? (int) $option["period_days"]
            : null;
        $frequencyDays = (int) $option["duration_days"];

        $this->selectedPeriodDays = $periodDays;

        if ($this->loanAmount !== null && $periodDays && $frequencyDays > 0) {
            $paymentsCount = (int) ceil($periodDays / $frequencyDays);
            $this->selectedPaymentsCount = (int) $paymentsCount;
            $this->selectedFrequencyDays = $frequencyDays;
        }

        $this->recalculateInterestAmounts();

        if ($this->selectedPeriodDays !== null) {
            $this->selectedDueDateFormatted = Carbon::today()
                ->addDays($this->selectedPeriodDays)
                ->format("d-m-Y");
        }
    }

    /**
     * Validasi dan submit data langkah 2.
     */
    public function submitStep2(): void
    {
        if ($this->isGoldScheme() && $this->goldWithoutLetter) {
            $this->serialNumber = "TANPA SURAT";
        }

        $this->serialNumber = $this->normalizeSerialNumber($this->serialNumber);
        $this->disbursementMethod = $this->normalizeDisbursementMethod(
            $this->disbursementMethod,
        );

        if (
            $this->isGoldScheme() &&
            !$this->ensureTodayGoldPriceIsAvailable()
        ) {
            $this->addError(
                "goldWeight",
                $this->goldPriceError ?:
                "Transaksi emas tidak dapat diproses karena harga emas belum diperbarui hari ini.",
            );

            return;
        }

        $this->validateSelection();

        if (!$this->ensureSerialNumberAvailable()) {
            return;
        }

        if (!$this->ensureTenorFrequencyIsValid()) {
            return;
        }

        $this->validateNegotiationInputs();

        if ($this->isGoldScheme()) {
            if (!$this->validateGoldInputs()) {
                $this->addError(
                    "goldWeight",
                    "Perhitungan emas tidak dapat dilakukan. Periksa kembali item, karat, dan berat emas.",
                );

                return;
            }

            $this->calculateTaksiran(true);

            if (
                $this->nilaiTaksiran === null ||
                $this->maksimalPinjaman === null ||
                $this->goldPrice === null
            ) {
                $this->addError(
                    "goldWeight",
                    "Perhitungan nilai emas gagal. Silakan coba lagi atau hubungi admin.",
                );

                return;
            }
        }

        $this->refreshBranchBalance();

        if (
            !$this->maksimalPinjaman ||
            $this->loanAmount === null ||
            (int) $this->loanAmount <= 0
        ) {
            $message =
                "Jumlah pinjaman tidak valid. Pastikan perhitungan sudah muncul dan kas cabang mencukupi.";
            $this->loanAmountInfo = $message;
            $this->addError("loanAmountInput", $message);
            return;
        }

        if (! $this->ensureFundingLimitIsValid()) {
            return;
        }

        if (!$this->ensureAdminAmountIsValid()) {
            return;
        }

        $this->adminPaymentType = $this->normalizeAdminPaymentType(
            $this->adminPaymentType,
        );

        $this->collateralError = null;

        $uploads = $this->collateralUploads;
        $uploadsCount = 0;

        if (is_array($uploads)) {
            $uploadsCount = count($uploads);
        } elseif ($uploads) {
            $uploadsCount = 1;
        }

        $existingPhotosCount = is_array($this->collateralPhotos)
            ? count($this->collateralPhotos)
            : 0;

        if ($uploadsCount === 0 && $existingPhotosCount === 0) {
            $message = "Minimal 1 foto barang jaminan harus diupload.";
            $this->collateralError = $message;
            $this->addError("collateralUploads", $message);

            return;
        }

        try {
            if ($uploadsCount > 0) {
                $existingPhotos = is_array($this->collateralPhotos)
                    ? $this->collateralPhotos
                    : [];
                $newPhotos = $this->storeCollateralPhotos();
                $this->collateralPhotos = array_values(
                    array_merge($existingPhotos, $newPhotos),
                );

                Log::info("submitStep2 - Photo storage completed", [
                    "new_photos_count" => count($newPhotos),
                    "total_photos_count" => count($this->collateralPhotos),
                ]);
            }
        } catch (\Throwable $e) {
            // DIAGNOSTIC LOGGING: Log detailed error information
            Log::error("submitStep2 - Photo upload failed", [
                "exception_message" => $e->getMessage(),
                "exception_code" => $e->getCode(),
                "exception_file" => $e->getFile(),
                "exception_line" => $e->getLine(),
                "exception_trace" => $e->getTraceAsString(),
                "uploads_count" => $uploadsCount,
                "existing_photos_count" => $existingPhotosCount,
            ]);

            $this->collateralError =
                "Terjadi kesalahan saat mengupload foto barang. Silakan coba lagi.";
            $this->addError("collateralUploads", $this->collateralError);

            return;
        }

        $payload = $this->buildStep3Payload();

        session(["transaksi_gadai.step2" => $payload]);

        $this->dispatch("step-2-validated", data: $payload);
    }

    /**
     * Bangun payload yang akan dikirim ke langkah 3.
     *
     * @return array
     */
    private function buildStep3Payload(): array
    {
        $category = $this->categoryId
            ? Category::find($this->categoryId)
            : null;
        $brand = $this->brandId ? Brand::find($this->brandId) : null;
        $item = $this->itemId ? Item::find($this->itemId) : null;
        $goldItem = $this->goldItemId
            ? GoldItem::find($this->goldItemId)
            : null;
        $grade = $this->gradeId ? Grade::find($this->gradeId) : null;

        $jangkaWaktu = null;

        if (
            $this->interestType === "tenor" &&
            $this->selectedPeriodDays !== null
        ) {
            $jangkaWaktu = $this->selectedPeriodDays . " hari";
        } elseif (
            $this->interestType === "frekuensi" &&
            $this->selectedPeriodDays !== null &&
            $this->selectedFrequencyDays !== null &&
            $this->selectedPaymentsCount !== null
        ) {
            $jangkaWaktu =
                $this->selectedPeriodDays .
                " hari (" .
                $this->selectedPaymentsCount .
                "x / " .
                $this->selectedFrequencyDays .
                " hari)";
        }

        $hargaTaksiran = $this->nilaiTaksiran;
        $jumlahPinjaman = $this->loanAmount;
        $biayaAdmin = $this->adminAmount;
        $totalBunga = null;
        $totalPengembalian = null;

        $effectiveRate = $this->resolveEffectiveInterestRate();

        if ($jumlahPinjaman !== null && $effectiveRate !== null) {
            $totalBunga = FormulaService::calculateInterestAmount(
                $jumlahPinjaman,
                $effectiveRate,
            );
        }

        if (
            $jumlahPinjaman !== null &&
            $totalBunga !== null &&
            $this->selectedPeriodDays !== null
        ) {
            $frequencyDays =
                $this->interestType === "frekuensi"
                    ? $this->selectedFrequencyDays ?? 0
                    : $this->selectedPeriodDays;

            $totalPengembalian = FormulaService::calculateTotalRepaymentByTenorFrequency(
                $jumlahPinjaman,
                $totalBunga,
                $this->selectedPeriodDays,
                $frequencyDays,
                0,
            );
        }

        $schemeType = $this->isGoldScheme()
            ? "goldScheme"
            : ($this->isVehicleScheme() ? "vehicleScheme" : "hpsScheme");
        $serialNumber = $this->isGoldScheme() && $this->goldWithoutLetter
            ? "TANPA SURAT"
            : $this->normalizeSerialNumber($this->serialNumber);
        $disbursementMethod = $this->normalizeDisbursementMethod(
            $this->disbursementMethod,
        );
        $this->disbursementMethod = $disbursementMethod;
        $isTransferDisbursement = $disbursementMethod === Loan::DISBURSEMENT_METHOD_TRANSFER;

        $layoutState = [
            "scheme" => $schemeType,
            "pawn_scheme_code" => $this->pawnSchemeCode,
            "interest_type" => $this->interestType,
        ];

        $negoTenorRate = $this->isNego
            ? $this->parseRateInput($this->negoRateTenor)
            : null;
        $negoFrequencyRate = $this->isNego
            ? $this->parseRateInput($this->negoRateFrequency)
            : null;

        return [
            "scheme_type" => $schemeType,
            "layout_state" => $layoutState,
            "harga_barang" => $this->isGoldScheme()
            ? null
            : ($this->isVehicleScheme()
                ? $this->vehiclePrice
                : $this->hargaBarang),
            "harga_emas" => $this->goldPrice,
            "berat_emas" => $this->goldWeight,
            "selected_carat" => $this->selectedCarat,
            "harga_taksiran" => $hargaTaksiran,
            "harga_taksiran_emas" => $this->isGoldScheme()
                ? $hargaTaksiran
                : null,
            "maksimal_pinjaman" => $this->maksimalPinjaman,
            "tanggal_kredit" => $this->loanDateFormatted,
            "jangka_waktu" => $jangkaWaktu,
            "tanggal_jatuh_tempo" => $this->selectedDueDateFormatted,
            "serial_number" => $serialNumber,
            "gold_without_letter" => $this->isGoldScheme() && $this->goldWithoutLetter,
            "description" => $this->normalizeDescription($this->description),
            "nama_barang" => $this->isGoldScheme()
            ? ($goldItem ? $goldItem->name : null)
            : ($this->isVehicleScheme()
                ? trim(($this->vehicleBrand ?? "") . " " . ($this->vehicleName ?? ""))
                : ($item ? $item->name : null)),
            "kondisi_barang" => $grade ? $grade->title : null,
            "jumlah_pinjaman" => $jumlahPinjaman,
            "is_nego" => (bool) $this->isNego,
            "nego_bunga_tenor_persen" => $negoTenorRate,
            "nego_bunga_frekuensi_persen" => $negoFrequencyRate,
            "bunga_pinjaman_persen" => $effectiveRate,
            "biaya_bunga" => $totalBunga,
            "biaya_admin" => $biayaAdmin,
            "admin_payment_type" => $this->adminPaymentType,
            "admin_payment_type_label" => $this->adminPaymentTypeLabel(),
            "disbursement_method" => $disbursementMethod,
            "disbursement_method_label" => $this->disbursementMethodLabel(),
            "transfer_account_name" => $isTransferDisbursement
                ? $this->normalizeTransferField($this->transferAccountName)
                : null,
            "transfer_account_number" => $isTransferDisbursement
                ? $this->normalizeTransferField($this->transferAccountNumber)
                : null,
            "transfer_bank_name" => $isTransferDisbursement
                ? $this->normalizeTransferField($this->transferBankName)
                : null,
            "net_disbursement" => $this->netDisbursementAmount(),
            "total_pengembalian" => $totalPengembalian,
            "category_id" => $this->categoryId,
            "brand_id" => $this->brandId,
            "item_id" => $this->itemId,
            "gold_item_id" => $this->goldItemId,
            "vehicle_brand" => $this->vehicleBrand,
            "vehicle_name" => $this->vehicleName,
            "vehicle_price" => $this->vehiclePrice,
            "grade_id" => $this->gradeId,
            "interest_type" => $this->interestType,
            "tenor_total_hari" => $this->selectedPeriodDays,
            "frekuensi_hari" => $this->selectedFrequencyDays,
            "frekuensi_jumlah_pembayaran" => $this->selectedPaymentsCount,
            "loan_amount_raw" => $this->loanAmount,
            "loan_date_raw" => $this->loanDateFormatted,
            "due_date_raw" => $this->selectedDueDateFormatted,
            "category_name" => $category ? $category->name : null,
            "brand_name" => $this->isVehicleScheme()
                ? $this->vehicleBrand
                : ($brand ? $brand->name : null),
            "foto_barang" => $this->collateralPhotos,
        ];
    }

    private function normalizeSerialNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim($value));

        if (!is_string($normalized) || $normalized === "") {
            return null;
        }

        return mb_strtoupper($normalized);
    }

    private function normalizeDescription(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim($value));

        if (!is_string($normalized) || $normalized === "") {
            return null;
        }

        return $normalized;
    }

    private function refreshDescriptionWarning(): void
    {
        $description = (string) ($this->description ?? "");
        $length = mb_strlen($description);

        $this->descriptionWarning = $length > 320
            ? "Peringatan: deskripsi lebih dari 320 karakter termasuk spasi dan berpotensi merusak layout SBG."
            : null;
    }

    private function ensureSerialNumberAvailable(): bool
    {
        $serialNumber = $this->normalizeSerialNumber($this->serialNumber);

        if (!$serialNumber) {
            $this->addError("serialNumber", "Serial number wajib diisi.");
            return false;
        }

        if ($this->isGoldScheme() && $serialNumber === "TANPA SURAT") {
            $this->resetErrorBag("serialNumber");
            $this->serialNumber = "TANPA SURAT";

            return true;
        }

        $existingPawnItem = PawnItem::query()
            ->whereRaw("LOWER(TRIM(serial_number)) = ?", [mb_strtolower($serialNumber)])
            ->whereHas("loans", function ($query) {
                $query->whereIn("status", ["aktif", "diperpanjang"]);
            })
            ->with([
                "loans" => function ($query) {
                    $query
                        ->whereIn("status", ["aktif", "diperpanjang"])
                        ->latest("id");
                },
            ])
            ->first();

        if (!$existingPawnItem) {
            $this->resetErrorBag("serialNumber");
            $this->serialNumber = $serialNumber;

            return true;
        }

        $activeLoan = $existingPawnItem->loans->first();
        $loanStatus = $activeLoan?->status ?? "aktif";
        $noSbg = $activeLoan?->no_sbg;

        $message = "Serial number sudah terdaftar pada barang gadai";

        if ($noSbg) {
            $message .= " dengan nomor SBG {$noSbg}";
        }

        $message .= " dan status pinjamannya {$loanStatus}. Barang harus dilunasi terlebih dahulu sebelum digadai kembali.";

        $this->addError("serialNumber", $message);

        return false;
    }

    private function ensureTenorFrequencyIsValid(): bool
    {
        if ($this->interestType === "tenor") {
            if (
                $this->selectedPeriodDays === null ||
                $this->selectedPeriodDays <= 0
            ) {
                $this->addError(
                    "selectedTenorDays",
                    "Tenor tidak valid. Pastikan tenor lebih dari 0 hari.",
                );
                return false;
            }

            return true;
        }

        if ($this->interestType === "frekuensi") {
            if (
                $this->selectedPeriodDays === null ||
                $this->selectedPeriodDays <= 0
            ) {
                $this->addError(
                    "selectedFrequencyInterestRateId",
                    "Tenor tidak valid. Pastikan tenor lebih dari 0 hari.",
                );
                return false;
            }

            if (
                $this->selectedFrequencyDays === null ||
                $this->selectedFrequencyDays <= 0
            ) {
                $this->addError(
                    "selectedFrequencyInterestRateId",
                    "Frekuensi tidak valid. Pastikan frekuensi lebih dari 0 hari.",
                );
                return false;
            }

            return true;
        }

        return true;
    }

    private function validateNegotiationInputs(): void
    {
        if (!$this->isNego) {
            $this->resetErrorBag(["negoRateTenor", "negoRateFrequency"]);
            return;
        }

        $rateRule = [
            "required",
            "numeric",
            "min:0",
            "max:100",
        ];

        if ($this->interestType === "tenor") {
            $this->validate(
                [
                    "negoRateTenor" => $rateRule,
                ],
                [
                    "negoRateTenor.required" =>
                        "Persentase bunga tenor wajib diisi.",
                    "negoRateTenor.numeric" =>
                        "Persentase bunga tenor harus berupa angka.",
                    "negoRateTenor.min" => "Persentase bunga tenor minimal 0%.",
                    "negoRateTenor.max" =>
                        "Persentase bunga tenor maksimal 100%.",
                ],
            );
            return;
        }

        if ($this->interestType === "frekuensi") {
            $this->validate(
                [
                    "negoRateFrequency" => $rateRule,
                ],
                [
                    "negoRateFrequency.required" =>
                        "Persentase bunga frekuensi wajib diisi.",
                    "negoRateFrequency.numeric" =>
                        "Persentase bunga frekuensi harus berupa angka.",
                    "negoRateFrequency.min" =>
                        "Persentase bunga frekuensi minimal 0%.",
                    "negoRateFrequency.max" =>
                        "Persentase bunga frekuensi maksimal 100%.",
                ],
            );
            return;
        }
    }

    private function resolveEffectiveInterestRate(): ?float
    {
        if ($this->selectedInterestRate === null) {
            return null;
        }

        if (!$this->isNego) {
            return (float) $this->selectedInterestRate;
        }

        if ($this->interestType === "tenor") {
            $rate = $this->parseRateInput($this->negoRateTenor);
            return $rate ?? (float) $this->selectedInterestRate;
        }

        if ($this->interestType === "frekuensi") {
            $rate = $this->parseRateInput($this->negoRateFrequency);
            return $rate ?? (float) $this->selectedInterestRate;
        }

        return (float) $this->selectedInterestRate;
    }

    private function parseRateInput(?string $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === "") {
            return null;
        }

        if (!is_numeric($trimmed)) {
            return null;
        }

        $rate = (float) $trimmed;
        if ($rate < 0) {
            $rate = 0.0;
        } elseif ($rate > 100) {
            $rate = 100.0;
        }

        return (float) round($rate, 2);
    }

    private function recalculateInterestAmounts(): void
    {
        $this->effectiveInterestRate = null;
        $this->estimatedInterestAmount = null;
        $this->totalInterestAmount = null;
        $this->totalInterestAmountFormatted = "";
        $this->totalRepaymentAmount = null;
        $this->totalRepaymentAmountFormatted = "";

        if (
            $this->loanAmount === null ||
            $this->selectedPeriodDays === null ||
            $this->selectedPeriodDays <= 0
        ) {
            return;
        }

        $rate = $this->resolveEffectiveInterestRate();
        if ($rate === null) {
            return;
        }

        $this->effectiveInterestRate = $rate;

        if ($this->interestType === "tenor") {
            $this->estimatedInterestAmount = FormulaService::calculateInterestAmount(
                $this->loanAmount,
                $rate,
            );
            $this->totalInterestAmount = $this->estimatedInterestAmount;
            $this->totalRepaymentAmount = FormulaService::calculateTotalRepayment(
                $this->loanAmount,
                $this->totalInterestAmount,
                0,
            );
        } elseif ($this->interestType === "frekuensi") {
            $frequencyDays = (int) ($this->selectedFrequencyDays ?? 0);
            if ($frequencyDays <= 0) {
                return;
            }

            $this->estimatedInterestAmount = FormulaService::calculateInterestAmount(
                $this->loanAmount,
                $rate,
            );
            $paymentsCount = (int) ceil($this->selectedPeriodDays / $frequencyDays);
            $this->totalInterestAmount =
                $this->estimatedInterestAmount *
                $paymentsCount;
            $this->totalRepaymentAmount = FormulaService::calculateTotalRepayment(
                $this->loanAmount,
                $this->totalInterestAmount,
                0,
            );
        } else {
            return;
        }

        $this->totalInterestAmountFormatted = $this->formatCurrency(
            $this->totalInterestAmount,
        );
        $this->totalRepaymentAmountFormatted = $this->formatCurrency(
            $this->totalRepaymentAmount,
        );

        $this->calculatePaymentBreakdown();
    }

    private function refreshBranchBalance(): void
    {
        $user = Auth::user();
        $branchId = $user?->branch_id ? (int) $user->branch_id : 0;

        $this->branchBalance =
            $branchId > 0
                ? (int) Branch::whereKey($branchId)->value("balance")
                : 0;
        $this->headOfficeKasCabang = (int) (
            Branch::where("is_head_office", true)->value("kas_cabang") ?? 0
        );
    }

    private function calculateBranchLoanLimit(): int
    {
        if (!Auth::check()) {
            return PHP_INT_MAX;
        }

        $balance = $this->currentFundingBalance();

        if ($balance <= 0) {
            return 0;
        }

        return (int) FormulaService::roundDownToBase($balance, 10000);
    }

    private function currentFundingBalance(): int
    {
        if ($this->disbursementMethod === Loan::DISBURSEMENT_METHOD_TRANSFER) {
            return (int) ($this->headOfficeKasCabang ?? 0);
        }

        return (int) ($this->branchBalance ?? 0);
    }

    private function ensureFundingLimitIsValid(): bool
    {
        $this->refreshBranchBalance();

        $loanAmount = (int) ($this->loanAmount ?? 0);
        $limit = $this->calculateBranchLoanLimit();
        $fundingSourceLabel = $this->fundingSourceLabel();

        if ($limit <= 0) {
            $message = ucfirst($fundingSourceLabel) . " tidak mencukupi untuk pencairan pinjaman.";
            $this->loanAmountInfo = $message;
            $this->addError("loanAmountInput", $message);
            return false;
        }

        if ($loanAmount > $limit) {
            $message = "Jumlah pinjaman tidak boleh melebihi {$fundingSourceLabel} yang tersedia.";
            $this->loanAmountInfo = $message;
            $this->addError("loanAmountInput", $message);
            return false;
        }

        return true;
    }

    private function applyAutoLoanAmountFromMaxLoan(): void
    {
        $this->resetErrorBag("loanAmountInput");
        $this->loanAmountInfo = "";

        $maxLoan = (int) ($this->maksimalPinjaman ?? 0);
        $branchLimit = $this->calculateBranchLoanLimit();

        if ($branchLimit <= 0) {
            $this->loanAmount = 0;
            $this->loanAmountInput = "0";
            $this->setAdminAmount(0);
            $this->estimatedInterestAmount = null;
            $this->totalInterestAmount = null;
            $this->totalInterestAmountFormatted = "";
            $this->totalRepaymentAmount = null;
            $this->totalRepaymentAmountFormatted = "";
            return;
        }

        $auto = min($maxLoan, $branchLimit);
        $auto = $this->roundLoanAmount($auto);

        $this->loanAmount = $auto;
        $this->loanAmountInput = $this->formatInteger($this->loanAmount);

        if ($maxLoan > $branchLimit) {
            $this->loanAmountInfo =
                "Jumlah pinjaman otomatis disesuaikan dengan " . $this->fundingSourceLabel() . " yang tersedia.";
        }

        $this->refreshAdminAmount();

        if (
            $this->interestType === "tenor" &&
            $this->selectedTenorDays !== null
        ) {
            $this->applyTenorSelection();
        } elseif (
            $this->interestType === "frekuensi" &&
            $this->selectedFrequencyInterestRateId !== null
        ) {
            $this->applyFrequencySelection();
        }
    }

    /**
     * Simpan file foto jaminan ke storage sementara.
     *
     * @return array
     */
    private function storeCollateralPhotos(): array
    {
        $paths = [];

        $uploads = $this->collateralUploads;

        if (!is_array($uploads)) {
            $uploads = $uploads ? [$uploads] : [];
        }

        foreach ($uploads as $index => $upload) {
            if (!$upload) {
                Log::warning("storeCollateralPhotos - Skipped null upload", [
                    "index" => $index,
                ]);
                continue;
            }

            try {
                $path = $upload->store("livewire-tmp", "public");
                $paths[] = $path;
            } catch (\Throwable $e) {
                throw $e;
            }
        }

        $this->collateralUploads = [];

        Log::info("storeCollateralPhotos - Completed", [
            "stored_count" => count($paths),
            "paths" => $paths,
        ]);

        return $paths;
    }

    /**
     * Hapus foto jaminan yang sudah tersimpan.
     *
     * @param string $path
     */
    public function removeCollateralPhoto(string $path): void
    {
        $this->collateralPhotos = array_values(
            array_filter(
                $this->collateralPhotos,
                fn($existing) => $existing !== $path,
            ),
        );

        Storage::disk("local")->delete($path);

        $step2 = session("transaksi_gadai.step2", []);
        $step2["foto_barang"] = $this->collateralPhotos;
        session(["transaksi_gadai.step2" => $step2]);
    }

    /**
     * Bersihkan seluruh foto jaminan dari storage.
     */
    private function cleanupCollateralPhotos(): void
    {
        foreach ($this->collateralPhotos as $path) {
            if (!is_string($path) || $path === "") {
                continue;
            }

            Storage::disk("local")->delete($path);
        }

        $this->collateralPhotos = [];
    }

    /**
     * Batalkan upload foto jaminan sebelum disimpan.
     *
     * @param int $index
     */
    public function removeCollateralUpload(int $index): void
    {
        Log::info("" . $index . "");
        if (!isset($this->collateralUploads[$index])) {
            return;
        }

        $file = $this->collateralUploads[$index];

        if (is_object($file) && method_exists($file, "delete")) {
            $file->delete();

            Log::debug("file deleted", ["file" => $file]);
        }

        unset($this->collateralUploads[$index]);

        $this->collateralUploads = array_values($this->collateralUploads);

        $this->resetErrorBag("collateralUploads");
    }

    public function resetCategorySelected()
    {
        $this->categoryId = null;
        $this->goldItemId = null;
    }

    private function roundLoanAmount(float $amount): int
    {
        if ($amount < 20_000_000) {
            return (int) (floor($amount / 10000) * 10000);
        }
        return (int) (floor($amount / 100000) * 100000);
    }

    private function calculatePaymentBreakdown(): void
    {
        $this->paymentBreakdown = [];

        if (
            $this->loanAmount === null ||
            $this->loanAmount <= 0 ||
            $this->selectedPeriodDays === null ||
            $this->selectedPeriodDays <= 0
        ) {
            return;
        }

        $loanAmount = (int) $this->loanAmount;
        $rate = $this->effectiveInterestRate;
        if ($rate === null) {
            $rate = $this->resolveEffectiveInterestRate();
        }

        if ($rate === null) {
            return;
        }

        $startDate = $this->loanDateFormatted
            ? Carbon::createFromFormat("d-m-Y", $this->loanDateFormatted)
            : Carbon::today();

        if ($this->interestType === "frekuensi") {
            $frequencyDays = (int) ($this->selectedFrequencyDays ?? 0);
            if ($frequencyDays <= 0) {
                return;
            }

            $paymentsCount = (int) ceil($this->selectedPeriodDays / $frequencyDays);
            $interestPerPeriod = FormulaService::calculateInterestAmount($loanAmount, $rate);

            $currentDate = $startDate->copy();

            $pokokAwalAmount = $loanAmount;

            for ($i = 1; $i <= $paymentsCount; $i++) {
                $currentDate->addDays($frequencyDays);

                $totalInterest = $interestPerPeriod * $i;

                $this->paymentBreakdown[] = [
                    "period" => $i,
                    "pokok_awal" => $pokokAwalAmount,
                    "bunga" => $totalInterest,
                    "pinjaman_plus_bunga" => $pokokAwalAmount + $totalInterest,
                    "estimasi_jatuh_tempo" => $currentDate->format("d F Y"),
                ];
            }
        }
    }

    /**
     * Render view Livewire untuk langkah 2 barang.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view(
            "pages.transaksi-gadai.input-data-transaksi.partials.step-2-barang",
        );
    }
}
