@php
    $loanAmount = $loanAmount ?? null;
    $adminAmount = $adminAmount ?? null;
    $totalInterestAmount = $totalInterestAmount ?? null;
    $totalInterestAmountFormatted = $totalInterestAmountFormatted ?? "";
    $totalRepaymentAmountFormatted = $totalRepaymentAmountFormatted ?? "";
    $selectedInterestRate = $selectedInterestRate ?? null;
    $selectedPeriodDays = $selectedPeriodDays ?? null;
    $selectedFrequencyDays = $selectedFrequencyDays ?? null;
    $selectedPaymentsCount = $selectedPaymentsCount ?? null;
    $isGoldScheme = ($pawnSchemeCode ?? null) === "gold_weight_based";
    $isVehicleScheme = $this->isVehicleScheme;
    $selectedDisbursementMethod = $disbursementMethod ?? "cash";
    $selectedFundingBalance = $selectedDisbursementMethod === "transfer"
        ? ($headOfficeKasCabang ?? 0)
        : ($branchBalance ?? 0);
    $selectedFundingLabel = $selectedDisbursementMethod === "transfer"
        ? "Kas Cabang Head Office"
        : "Kas Cabang";
@endphp

<div class="row bg-light pt-3">
    <div class="col-xxl-8">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">
                    <i class="ri-error-warning-line"></i>
                    Input Data Barang Jaminan
                </h4>
            </div>
            <div class="card-body position-relative">
                <div
                    id="step2ValidationAlert"
                    class="alert alert-danger mb-3 d-none validation-alert"
                    role="alert"
                ></div>
                <div class="live-preview">
                    <div class="row gy-4">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <label
                                        for="categorySelect"
                                        class="form-label"
                                    >
                                        Kategori Barang
                                    </label>
                                    <select
                                        id="categorySelect"
                                        class="form-select mb-3"
                                        aria-label="Pilih kategori barang"
                                        wire:model.live="categoryId"
                                        wire:change="onCategoryChange($event.target.value)"
                                    >
                                        <option
                                            value=""
                                            @if(!$categoryId) selected @endif
                                        >
                                            Pilih Kategori Barang
                                        </option>
                                        @foreach ($categories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                            >
                                                {{ $category->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error("categoryId")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                @if ($isGoldScheme)
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="goldItemSelect"
                                            class="form-label"
                                        >
                                            Item Emas
                                        </label>
                                        <select
                                            id="goldItemSelect"
                                            class="form-select mb-3"
                                            aria-label="Pilih item emas"
                                            wire:model.live="goldItemId"
                                            wire:change="onGoldItemChange($event.target.value)"
                                            {{ ! $categoryId ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                @if(!$goldItemId) selected @endif
                                            >
                                                Pilih Item Emas
                                            </option>
                                            @foreach ($goldItems as $goldItem)
                                                <option
                                                    value="{{ $goldItem->id }}"
                                                >
                                                    {{ $goldItem->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($categoryId && count($goldItems) === 0)
                                            <div class="mt-2 text-muted">
                                                Item emas belum tersedia untuk
                                                kategori ini.
                                            </div>
                                        @endif

                                        @error("goldItemId")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="caratSelect"
                                            class="form-label"
                                        >
                                            Karat Emas
                                        </label>
                                        <select
                                            id="caratSelect"
                                            class="form-select mb-3"
                                            aria-label="Pilih karat emas"
                                            wire:model.live="selectedCarat"
                                            {{ ! $categoryId || ! $goldItemId ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                @if(!$selectedCarat) selected @endif
                                            >
                                                Pilih Karat
                                            </option>
                                            @foreach ($caratOptions as $carat)
                                                <option
                                                    value="{{ $carat->carat_type }}"
                                                >
                                                    {{ $carat->carat_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($categoryId && count($caratOptions) === 0)
                                            <div
                                                class="mt-2 alert alert-danger p-1"
                                            >
                                                Pilihan karat belum tersedia,
                                                klik
                                                <a
                                                    wire:click="resetCategorySelected"
                                                    href="/harga-emas"
                                                    class="fw-bold text-danger text-decoration-underline"
                                                    target="_blank"
                                                >
                                                    di sini
                                                </a>
                                                untuk mendapatkan data.
                                            </div>
                                        @endif

                                        @error("selectedCarat")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="goldWeightInput"
                                            class="form-label"
                                        >
                                            Berat Emas (gram)
                                        </label>
                                        <input
                                            id="goldWeightInput"
                                            type="number"
                                            inputmode="decimal"
                                            step="0.01"
                                            min="0.01"
                                            class="form-control"
                                            wire:model.live.debounce.300ms="goldWeight"
                                            wire:loading.attr="disabled"
                                            wire:target="selectedCarat,goldWeight"
                                            {{ ! $selectedCarat ? "disabled" : "" }}
                                        />
                                        <div
                                            wire:loading
                                            wire:target="selectedCarat,goldWeight"
                                            class="mt-1 text-muted d-flex align-items-center"
                                        >
                                            <span
                                                class="spinner-border spinner-border-sm me-2"
                                                role="status"
                                                aria-hidden="true"
                                            ></span>
                                            <span>
                                                Menghitung taksiran emas...
                                            </span>
                                        </div>
                                        @error("goldWeight")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        @if ($goldPriceError)
                                            <div class="mt-2 text-danger">
                                                {{ $goldPriceError }}
                                            </div>
                                        @endif

                                        @if ($goldRateWarning)
                                            <div class="mt-2 text-warning">
                                                {{ $goldRateWarning }}
                                            </div>
                                        @endif

                                        <div class="mt-2 text-muted small">
                                            Estimasi emas dihitung dari harga
                                            emas per gram sesuai karat yang
                                            dipilih dikali berat emas.
                                        </div>
                                    </div>
                                @elseif ($isVehicleScheme)
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label for="vehicleBrand" class="form-label">Brand Kendaraan</label>
                                        <input type="text" id="vehicleBrand" class="form-control" wire:model.live="vehicleBrand">
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label for="vehicleName" class="form-label">Nama Kendaraan</label>
                                        <input type="text" id="vehicleName" class="form-control" wire:model.live="vehicleName">
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label for="vehiclePrice" class="form-label">Harga Kendaraan</label>
                                        <input type="number" id="vehiclePrice" class="form-control" wire:model.live="vehiclePrice">
                                    </div>
                                @else
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="brandSelect"
                                            class="form-label"
                                        >
                                            Brand (Merk) {{ $isVehicleScheme}}
                                        </label>
                                        <select
                                            id="brandSelect"
                                            class="form-select mb-3"
                                            aria-label="Pilih brand"
                                            wire:model.live="brandId"
                                            wire:change="onBrandChange($event.target.value)"
                                            {{ ! $categoryId || $isLoadingBrands ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                @if(!$brandId) selected @endif
                                            >
                                                Pilih Brand
                                            </option>
                                            @foreach ($brands as $brand)
                                                <option
                                                    value="{{ $brand->id }}"
                                                >
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div
                                            wire:loading
                                            wire:target="onCategoryChange"
                                            class="mt-1 text-muted"
                                        >
                                            Memuat brand...
                                        </div>
                                        @if ($categoryId && ! $isLoadingBrands && count($brands) === 0)
                                            <div class="mt-2 text-muted">
                                                Brand tidak tersedia untuk
                                                kategori ini.
                                            </div>
                                        @endif

                                        @error("brandId")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="itemSelect"
                                            class="form-label"
                                        >
                                            Nama Barang
                                        </label>
                                        <select
                                            id="itemSelect"
                                            class="form-select mb-3"
                                            aria-label="Pilih nama barang"
                                            wire:model.live="itemId"
                                            wire:change="onItemChange($event.target.value)"
                                            {{ ! $brandId || $isLoadingItems ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                @if(!$itemId) selected @endif
                                            >
                                                Pilih Nama Barang
                                            </option>
                                            @foreach ($items as $item)
                                                <option
                                                    value="{{ $item->id }}"
                                                >
                                                    {{ $item->name }}
                                                    @if ($item->specification)
                                                            -
                                                            {{ $item->specification }}
                                                    @endif

                                                    @if (! is_null($item->price))
                                                            - Rp
                                                            {{ number_format($item->price, 0, ",", ".") }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div
                                            wire:loading
                                            wire:target="onBrandChange"
                                            class="mt-1 text-muted"
                                        >
                                            Memuat barang...
                                        </div>
                                        @if ($brandId && ! $isLoadingItems && count($items) === 0)
                                            <div class="mt-2 text-muted">
                                                Barang tidak tersedia untuk
                                                brand ini.
                                            </div>
                                        @endif

                                        @error("itemId")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-6 col-md-6 mb-3">
                                        <label
                                            for="gradeSelect"
                                            class="form-label"
                                        >
                                            Kondisi / Grade Barang
                                        </label>
                                        <select
                                            id="gradeSelect"
                                            class="form-select mb-3"
                                            aria-label="Pilih grade barang"
                                            wire:model.live="gradeId"
                                            wire:change="onGradeChange($event.target.value)"
                                            {{ ! $categoryId || $isLoadingGrades ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                disabled
                                                @if(!$gradeId) selected @endif
                                            >
                                                Pilih Grade Barang
                                            </option>
                                            @foreach ($grades as $grade)
                                                <option
                                                    value="{{ $grade->id }}"
                                                >
                                                    {{ $grade->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div
                                            wire:loading
                                            wire:target="onCategoryChange"
                                            class="mt-1 text-muted"
                                        >
                                            Memuat grade...
                                        </div>
                                        @if ($categoryId && ! $isLoadingGrades && count($grades) === 0)
                                            <div class="mt-2 text-muted">
                                                Kategori ini tidak memiliki
                                                grade yang tersedia.
                                            </div>
                                        @endif

                                        @error("gradeId")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                @endif
                                
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <div>
                                        <label
                                            for="valueInput"
                                            class="form-label"
                                        >
                                            Nilai Taksiran
                                        </label>
                                        <div class="input-group">
                                            <input
                                                type="text"
                                                class="form-control"
                                                value="{{ $nilaiTaksiranFormatted }}"
                                                disabled
                                                wire:loading.attr="disabled"
                                                wire:target="selectedCarat,goldWeight,vehiclePrice"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <div>
                                        <label
                                            for="valueInput"
                                            class="form-label"
                                        >
                                            Maksimal Pinjaman
                                        </label>
                                        <div class="input-group">
                                            <input
                                                type="text"
                                                class="form-control"
                                                value="{{ $maksimalPinjamanFormatted }}"
                                                disabled
                                                wire:loading.attr="disabled"
                                                wire:target="selectedCarat,goldWeight,vehiclePrice"
                                            />
                                        </div>
                                    </div>
                                </div>
                                @if (! is_null($nilaiTaksiran) && ! is_null($maksimalPinjaman))
                                    <div class="col-xxl-12 col-md-12 mb-3">
                                        <div class="alert alert-secondary mb-0">
                                            @if ($isGoldScheme)
                                                <div>
                                                    Item emas:
                                                    @php
                                                        $selectedGoldItem = collect($goldItems ?? [])->firstWhere("id", $goldItemId);
                                                    @endphp

                                                    {{ $selectedGoldItem->name ?? "-" }}
                                                </div>
                                                <div>
                                                    Karat:
                                                    {{ $selectedCarat ?? "-" }}
                                                </div>
                                                <div>
                                                    Berat:
                                                    {{ $goldWeight ?? 0 }} gram
                                                </div>
                                                <div>
                                                    Harga emas: Rp
                                                    {{ number_format($goldPrice ?? 0, 0, ",", ".") }}
                                                    @if ($goldRateInfo)
                                                        <span
                                                            class="text-muted"
                                                        >
                                                            (per
                                                            {{ $goldRateInfo }})
                                                        </span>
                                                    @endif
                                                </div>
                                                <div>
                                                    Nilai taksiran = Harga emas
                                                    sesuai karat &times; Berat
                                                    = Rp
                                                    {{ $nilaiTaksiranFormatted }}
                                                </div>
                                                <div>
                                                    Maksimal pinjaman = Nilai
                                                    taksiran &times;
                                                    {{ number_format($plafonPercentage ?? 0, 2, ",", ".") }}%
                                                    = Rp
                                                    {{ $maksimalPinjamanFormatted }}
                                                </div>
                                            @else
                                                <div>
                                                    Harga barang: Rp
                                                    {{ $hargaBarangFormatted }}
                                                </div>

                                                @if (! is_null($gradePercentage))
                                                    <div>
                                                        Grade:
                                                        {{ number_format($gradePercentage, 2, ",", ".") }}%
                                                        &rarr; HPS setelah
                                                        grade: Rp
                                                        {{ $hpsSetelahGradeFormatted }}
                                                    </div>
                                                @else
                                                    <div>
                                                        Grade: tidak digunakan
                                                        (kategori tanpa grade)
                                                    </div>
                                                @endif
                                                <div>
                                                    Nilai taksiran = HPS &times;
                                                    {{ number_format($patokPercentage, 2, ",", ".") }}%
                                                    = Rp
                                                    {{ $nilaiTaksiranFormatted }}
                                                </div>
                                                <div>
                                                    Maksimal pinjaman = Nilai
                                                    taksiran &times;
                                                    {{ number_format($plafonPercentage, 2, ",", ".") }}%
                                                    (dibulatkan ke puluhan ribu)
                                                    = Rp
                                                    {{ $maksimalPinjamanFormatted }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <hr />
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <label class="form-label">Metode Pencairan</label>
                                    <div class="border rounded-3 p-3 bg-light-subtle">
                                        <div class="form-check mb-2">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="disbursement_method"
                                                id="disbursementCash"
                                                value="cash"
                                                wire:model.live="disbursementMethod"
                                            />
                                            <label class="form-check-label" for="disbursementCash">
                                                Cash
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="disbursement_method"
                                                id="disbursementTransfer"
                                                value="transfer"
                                                wire:model.live="disbursementMethod"
                                            />
                                            <label class="form-check-label" for="disbursementTransfer">
                                                Transfer
                                            </label>
                                        </div>
                                        <div class="form-text mt-2">
                                            Limit cash memakai saldo kas cabang. Limit transfer memakai kas cabang head office.
                                        </div>
                                    </div>
                                    @error("disbursementMethod")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <label class="form-label">Sumber Dana</label>
                                    <div class="border rounded-3 p-3 bg-light-subtle">
                                        <div class="text-muted small">{{ $selectedFundingLabel }}</div>
                                        <div class="fs-5 fw-semibold">
                                            Rp {{ number_format((int) $selectedFundingBalance, 0, ",", ".") }}
                                        </div>
                                    </div>
                                </div>
                                @if ($selectedDisbursementMethod === "transfer")
                                    <div class="col-xxl-4 col-md-4 mb-3">
                                        <label for="transferAccountName" class="form-label">Nama Rekening</label>
                                        <input
                                            id="transferAccountName"
                                            type="text"
                                            class="form-control @error("transferAccountName") is-invalid @enderror"
                                            wire:model.live.debounce.300ms="transferAccountName"
                                            placeholder="Masukkan nama rekening"
                                        />
                                        @error("transferAccountName")
                                            <div class="mt-2 text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-4 col-md-4 mb-3">
                                        <label for="transferAccountNumber" class="form-label">Nomor Rekening</label>
                                        <input
                                            id="transferAccountNumber"
                                            type="text"
                                            class="form-control @error("transferAccountNumber") is-invalid @enderror"
                                            inputmode="numeric"
                                            wire:model.live.debounce.300ms="transferAccountNumber"
                                            placeholder="Masukkan nomor rekening"
                                        />
                                        @error("transferAccountNumber")
                                            <div class="mt-2 text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-xxl-4 col-md-4 mb-3">
                                        <label for="transferBankName" class="form-label">Nama Bank</label>
                                        <input
                                            id="transferBankName"
                                            type="text"
                                            class="form-control @error("transferBankName") is-invalid @enderror"
                                            wire:model.live.debounce.300ms="transferBankName"
                                            placeholder="Masukkan nama bank"
                                        />
                                        @error("transferBankName")
                                            <div class="mt-2 text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <div>
                                        <label
                                            for="valueInput"
                                            class="form-label"
                                        >
                                            Jumlah Pinjaman
                                        </label>
                                        <div class="input-group">
                                            <input
                                                id="loanAmountInput"
                                                type="text"
                                                class="form-control @if($loanAmountInfo) border-danger @endif"
                                                inputmode="numeric"
                                                pattern="[0-9.]*"
                                                wire:model.live.debounce.300ms="loanAmountInput"
                                                wire:input.debounce.300ms="handleLoanAmountChange"
                                                @if(is_null($maksimalPinjaman)) readonly @endif
                                            />
                                        </div>
                                        @if (! is_null($maksimalPinjaman))
                                            <div class="mt-1 text-muted">
                                                Maksimal pinjaman: Rp
                                                {{ $maksimalPinjamanFormatted }}
                                            </div>
                                        @endif

                                        @if ($loanAmountInfo)
                                            <div class="mt-1 text-danger">
                                                {{ $loanAmountInfo }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <div>
                                        <label
                                            for="adminAmountInput"
                                            class="form-label"
                                        >
                                            Biaya Admin
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                Rp
                                            </span>
                                            <input
                                                id="adminAmountInput"
                                                type="text"
                                                class="form-control @error("adminAmountInput") is-invalid @enderror"
                                                inputmode="numeric"
                                                pattern="[0-9.]*"
                                                wire:model.live.debounce.300ms="adminAmountInput"
                                            />
                                        </div>
                                        <div class="mt-1 text-muted">
                                            Default Rp 0 dan dapat diubah sesuai nominal biaya admin transaksi.
                                        </div>
                                        @error("adminAmountInput")
                                            <div class="mt-1 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <label class="form-label">Pembayaran Admin</label>
                                    <div class="border rounded-3 p-3 bg-light-subtle">
                                        <div class="form-check mb-2">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="admin_payment_type"
                                                id="adminPaymentPaidDirect"
                                                value="paid_direct"
                                                wire:model.live="adminPaymentType"
                                            />
                                            <label class="form-check-label" for="adminPaymentPaidDirect">
                                                Dibayar langsung
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="admin_payment_type"
                                                id="adminPaymentDeducted"
                                                value="deducted_from_loan"
                                                wire:model.live="adminPaymentType"
                                            />
                                            <label class="form-check-label" for="adminPaymentDeducted">
                                                Potong dari pinjaman
                                            </label>
                                        </div>
                                        <div class="form-text mt-2">
                                            Admin dicatat sebagai biaya awal dan tidak masuk total pelunasan.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-md-6 mb-3">
                                    <div>
                                        <label class="form-label">
                                            @if ($interestType === "frekuensi")
                                                Frekuensi Pembayaran (
                                                {{ $frequencyDays }} hari )
                                            @else
                                                    Tenor
                                            @endif
                                        </label>
                                        <div class="d-flex gap-2 mb-3">
                                            <select
                                                id="interestSelect"
                                                class="form-select"
                                                @if(!$tenorFieldEnabled) disabled @endif
                                                @if ($interestType === "frekuensi")
                                                    wire:model.live="selectedFrequencyInterestRateId"
                                                @else
                                                    wire:model.live="selectedTenorDays"
                                                @endif
                                                data-interest-type="{{ $interestType }}"
                                            >
                                                <option selected disabled>
                                                    @if ($interestType === "frekuensi")
                                                        Pilih Frekuensi Pembayaran
                                                    @else
                                                            Pilih Tenor Pinjaman
                                                    @endif
                                                </option>
                                                @if ($interestType === "tenor")
                                                    @foreach ($tenorOptions as $option)
                                                        <option
                                                            value="{{ $option["duration_days"] }}"
                                                        >
                                                            {{ $option["duration_days"] }}
                                                            hari - Bunga
                                                            {{ number_format($option["rate"], 2, ",", ".") }}%
                                                        </option>
                                                    @endforeach
                                                @elseif ($interestType === "frekuensi")
                                                    @foreach ($frequencyOptions as $option)
                                                        <option
                                                            value="{{ $option["id"] }}"
                                                        >
                                                            Setiap
                                                            {{ $option["duration_days"] }}
                                                            hari - Bunga
                                                            {{ number_format($option["rate"], 2, ",", ".") }}%
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <button
                                                type="button"
                                                class="btn {{ $isNego ? "btn-outline-danger" : "btn-outline-primary" }}"
                                                wire:click="toggleNegotiation"
                                                @if(!$tenorFieldEnabled) disabled @endif
                                            >
                                                {{ $isNego ? "Batal" : "Negosiasi" }}
                                            </button>
                                        </div>
                                        @if ($isNego)
                                            <div
                                                class="border rounded-3 p-3 bg-light-subtle"
                                            >
                                                <div class="fw-semibold mb-2">
                                                    Negosiasi Bunga
                                                </div>
                                                <div class="row g-3">
                                                    @if ($interestType === "tenor")
                                                        <div class="col-12">
                                                            <label
                                                                class="form-label"
                                                            >
                                                                Bunga Tenor (%)
                                                            </label>
                                                            <input
                                                                type="number"
                                                                class="form-control @error("negoRateTenor") is-invalid @enderror"
                                                                min="0"
                                                                max="100"
                                                                step="0.01"
                                                                inputmode="decimal"
                                                                wire:model.live.debounce.300ms="negoRateTenor"
                                                                @if($interestType !== 'tenor') disabled @endif
                                                            />
                                                            @error("negoRateTenor")
                                                                <div
                                                                    class="invalid-feedback"
                                                                >
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    @endif

                                                    @if ($interestType === "frekuensi")
                                                        <div class="col-12">
                                                            <label
                                                                class="form-label"
                                                            >
                                                                Bunga Frekuensi
                                                                (%)
                                                            </label>
                                                            <input
                                                                type="number"
                                                                class="form-control @error("negoRateFrequency") is-invalid @enderror"
                                                                min="0"
                                                                max="100"
                                                                step="0.01"
                                                                inputmode="decimal"
                                                                wire:model.live.debounce.300ms="negoRateFrequency"
                                                                @if($interestType !== 'frekuensi') disabled @endif
                                                            />
                                                            @error("negoRateFrequency")
                                                                <div
                                                                    class="invalid-feedback"
                                                                >
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <div class="form-text">
                                            @if ($interestType === "frekuensi")
                                                Bunga dihitung berdasarkan frekuensi pembayaran yang dipilih dan tetap selama periode tersebut.
                                            @else
                                                    Tenor adalah jangka waktu
                                                    pinjaman dengan bunga tetap
                                                    selama periode yang dipilih.
                                            @endif
                                        </div>
                                        @if ($tenorDescription)
                                            <div class="mt-1 text-danger">
                                                {{ $tenorDescription }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if (!empty($paymentBreakdown))
                                <div class="col-xxl-12 col-md-12 mb-3">
                                    <label class="form-label">Rincian Pembayaran</label>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Periode</th>
                                                    <th class="text-end">Pokok Awal</th>
                                                    <th class="text-end">Bunga</th>
                                                    <th class="text-end">Pinjaman + Bunga</th>
                                                    <th class="text-center">Estimasi Jatuh Tempo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($paymentBreakdown as $row)
                                                    <tr>
                                                        <td class="text-center">{{ $row['period'] }}</td>
                                                        <td class="text-end">Rp {{ number_format($row['pokok_awal'], 0, ',', '.') }}</td>
                                                        <td class="text-end">Rp {{ number_format($row['bunga'], 0, ',', '.') }}</td>
                                                        <td class="text-end">Rp {{ number_format($row['pinjaman_plus_bunga'], 0, ',', '.') }}</td>
                                                        <td class="text-center">{{ $row['estimasi_jatuh_tempo'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif
                                <div class="col-xxl-12 col-md-6 mb-3">
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                                        <label
                                            for="serialNumberInput"
                                            class="form-label mb-0"
                                        >
                                            Serial Number
                                        </label>
                                        @if ($isGoldScheme)
                                            <div class="form-check mb-0">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="goldWithoutLetter"
                                                    wire:model.live="goldWithoutLetter"
                                                />
                                                <label class="form-check-label" for="goldWithoutLetter">
                                                    Tanpa surat
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                    <input
                                        id="serialNumberInput"
                                        type="text"
                                        class="form-control"
                                        wire:model.live.debounce.300ms="serialNumber"
                                        placeholder="{{ $isGoldScheme && $goldWithoutLetter ? "TANPA SURAT" : "Masukkan serial number barang" }}"
                                        @if($isGoldScheme && $goldWithoutLetter) readonly @endif
                                    />
                                    @error("serialNumber")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-xxl-12 col-md-6 mb-3">
                                    <div>
                                        <label
                                            for="valueInput"
                                            class="form-label"
                                        >
                                            Keterangan
                                        </label>
                                        <div class="input-group">
                                            <textarea
                                                class="form-control"
                                                id="keterangan"
                                                rows="3"
                                                wire:model.live.debounce.300ms="description"
                                                placeholder="Masukkan keterangan barang"
                                            ></textarea>
                                        </div>
                                        @error("description")
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        @if($descriptionWarning)
                                            <div class="mt-2 text-warning">
                                                {{ $descriptionWarning }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="step1-loading-overlay d-none"
                    id="step2LoadingOverlay"
                >
                    <div class="text-center">
                        <div class="step1-loading-spinner"></div>
                        <div class="fw-semibold">Memproses...</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Foto Barang Jaminan</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Upload hingga 10 foto barang jaminan (disarankan 4 sudut
                        pandang: depan, belakang, kanan, kiri). Hanya format
                        JPG, JPEG, PNG dengan ukuran maksimal 2MB per file.
                    </p>
                    @php
                        $newUploads = [];

                        if (! empty($collateralUploads ?? [])) {
                            foreach ($collateralUploads as $index => $upload) {
                                if ($upload) {
                                    $url = null;

                                    try {
                                        if (method_exists($upload, "temporaryUrl")) {
                                            $url = $upload->temporaryUrl();
                                        }
                                    } catch (\Throwable $e) {
                                        $url = null;
                                    }

                                    if ($url) {
                                        $newUploads[] = [
                                            "index" => $index,
                                            "url" => $url,
                                        ];
                                    }
                                }
                            }
                        }

                        $hasAnyPreview = ! empty($newUploads) || ! empty($collateralPhotos ?? []);
                    @endphp

                    <label
                        for="collateralInput"
                        id="collateralUploadArea"
                        class="area border-dashed border-primary-subtle rounded p-4 cursor-pointer w-100 bg-light-subtle text-center"
                    >
                        <input
                            type="file"
                            id="collateralInput"
                            accept="image/jpeg,image/png"
                            multiple
                            class="d-none"
                            wire:model.live="collateralUploads"
                        />
                        <div id="collateralPlaceholder">
                            <div class="mb-3">
                                <i
                                    class="display-4 text-muted ri-upload-cloud-2-fill"
                                ></i>
                            </div>
                            <h4 class="mb-1">
                                Seret file ke sini atau klik untuk mengunggah.
                            </h4>
                            <div class="text-muted">
                                Maksimal 10 gambar, format JPG/JPEG/PNG, ukuran
                                maksimal 2MB per gambar.
                            </div>
                        </div>
                    </label>
                    @if (! empty($newUploads))
                        <div class="mt-3">
                            <div
                                class="d-flex justify-content-between align-items-center mb-2"
                            >
                                <span class="fw-semibold">
                                    Foto yang baru dipilih
                                </span>
                                <span
                                    class="badge bg-primary-subtle text-primary"
                                >
                                    {{ count($newUploads) }} file
                                </span>
                            </div>
                            <div class="row g-3">
                                @foreach ($newUploads as $upload)
                                    <div
                                        class="col-12 col-sm-6 col-md-4 col-lg-3"
                                    >
                                        <div
                                            class="border rounded position-relative overflow-hidden h-100 d-flex flex-column bg-white"
                                        >
                                            <div class="ratio ratio-1x1">
                                                <img
                                                    src="{{ $upload["url"] }}"
                                                    alt="Foto barang jaminan baru"
                                                    class="img-fluid w-100 h-100"
                                                    style="object-fit: cover"
                                                />
                                            </div>
                                            @error("collateralUploads.{$upload["index"]}")
                                                <div
                                                    class="px-2 pt-2 text-danger small"
                                                >
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            <div
                                                class="d-flex justify-content-between gap-2 p-2 border-top"
                                            >
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger flex-grow-1"
                                                    wire:click="removeCollateralUpload({{ $upload["index"] }})"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (! empty($collateralPhotos))
                        <div class="mt-3">
                            <div
                                class="d-flex justify-content-between align-items-center mb-2"
                            >
                                <span class="fw-semibold">
                                    Foto yang sudah diupload
                                </span>
                                <span
                                    class="badge bg-primary-subtle text-primary"
                                >
                                    {{ count($collateralPhotos) }} file
                                </span>
                            </div>
                            <div class="row g-3">
                                @foreach ($collateralPhotos as $photoPath)
                                    <div
                                        class="col-12 col-sm-6 col-md-4 col-lg-3"
                                    >
                                        <div
                                            class="border rounded position-relative overflow-hidden h-100 d-flex flex-column bg-white"
                                        >
                                            <div class="ratio ratio-1x1">
                                                <img
                                                    src="{{ asset("storage/" . ltrim($photoPath, "/")) }}"
                                                    alt="Foto barang jaminan"
                                                    class="img-fluid w-100 h-100"
                                                    style="object-fit: cover"
                                                />
                                            </div>
                                            <div
                                                class="d-flex justify-content-between gap-2 p-2 border-top"
                                            >
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger flex-grow-1"
                                                    wire:click="removeCollateralPhoto('{{ $photoPath }}')"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-2 text-danger" id="collateralError">
                        @php
                            $collateralUploadErrors = $errors->get("collateralUploads.*");
                        @endphp

                        @if (! empty($collateralUploadErrors))
                            @foreach ($collateralUploadErrors as $field => $messages)
                                @php
                                    $indexLabel = str_replace("collateralUploads.", "", $field);
                                    $numberLabel = is_numeric($indexLabel) ? (int) $indexLabel + 1 : $indexLabel;
                                @endphp

                                @foreach ($messages as $message)
                                    <div>
                                        File {{ $numberLabel }}:
                                        {{ $message }}
                                    </div>
                                @endforeach
                            @endforeach
                        @endif

                        @error("collateralUploads")
                            <div>{{ $message }}</div>
                        @enderror

                        @if (! empty($collateralError))
                            {{ $collateralError }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-4">
        <div class="card h-100">
            <div
                class="card-header d-flex justify-content-between align-items-center"
            >
                <h4 class="card-title mb-0">Detail Transaksi</h4>
                <span class="badge bg-light text-muted">Ringkasan</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div
                        class="d-flex justify-content-between align-items-center mb-1"
                    >
                        <span class="text-muted">Kategori</span>
                        <span class="fw-semibold">
                            @php
                                $selectedCategory = collect($categories)->firstWhere("id", $categoryId);
                            @endphp

                            {{ $selectedCategory->name ?? "-" }}
                        </span>
                    </div>
                    @if ($isGoldScheme)
                        <div
                            class="d-flex justify-content-between align-items-center mb-1"
                        >
                            <span class="text-muted">Item Emas</span>
                            <span class="fw-semibold">
                                @php
                                    $summaryGoldItem = collect($goldItems ?? [])->firstWhere("id", $goldItemId);
                                @endphp

                                {{ $summaryGoldItem->name ?? "-" }}
                            </span>
                        </div>
                    @else
                        <div
                            class="d-flex justify-content-between align-items-center mb-1"
                        >
                            <span class="text-muted">Brand</span>
                            <span class="fw-semibold">
                                @php
                                    $selectedBrand = collect($brands)->firstWhere("id", $brandId);
                                @endphp

                                {{ $selectedBrand->name ?? "-" }}
                            </span>
                        </div>
                        <div
                            class="d-flex justify-content-between align-items-center"
                        >
                            <span class="text-muted">Item</span>
                            <span class="fw-semibold">
                                @php
                                    $selectedItem = collect($items)->firstWhere("id", $itemId);
                                @endphp

                                {{ $selectedItem->name ?? "-" }}
                            </span>
                        </div>
                    @endif
                    <div
                        class="d-flex justify-content-between align-items-center mt-2"
                    >
                        <span class="text-muted">Tanggal Gadai</span>
                        <span class="fw-semibold">
                            {{ $loanDateFormatted ?? "-" }}
                        </span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center mt-1"
                    >
                        <span class="text-muted">Tanggal Jatuh Tempo</span>
                        <span class="fw-semibold">
                            @if ($selectedDueDateFormatted)
                                {{ $selectedDueDateFormatted }}
                            @else
                                    -
                            @endif
                        </span>
                    </div>

                    <div
                        class="text-primary d-flex justify-content-between align-items-center mt-1"
                    >
                        <span>{{ $selectedFundingLabel }}</span>
                        <span class="fw-bold">
                            {{ number_format((int) $selectedFundingBalance, 0, ",", ".") }}
                        </span>
                    </div>
                    <div
                        class="d-flex justify-content-between align-items-center mt-1"
                    >
                        <span class="text-muted">Metode Pencairan</span>
                        <span class="fw-semibold">
                            {{ $selectedDisbursementMethod === "transfer" ? "Transfer" : "Cash" }}
                        </span>
                    </div>
                </div>
                <hr />
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Harga Barang</span>
                        <span class="fw-semibold">
                            @if ($hargaBarangFormatted !== "")
                                Rp {{ $hargaBarangFormatted }}
                            @else
                                    -
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Nilai Taksiran</span>
                        <span class="fw-semibold">
                            @if ($nilaiTaksiranFormatted !== "")
                                Rp {{ $nilaiTaksiranFormatted }}
                            @else
                                    -
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Maksimal Pinjaman</span>
                        <span class="fw-semibold text-primary">
                            @if ($maksimalPinjamanFormatted !== "")
                                Rp {{ $maksimalPinjamanFormatted }}
                            @else
                                    -
                            @endif
                        </span>
                    </div>
                </div>
                <hr />
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Jumlah Pinjaman</span>
                        <span class="fw-semibold">
                            @if (! is_null($loanAmount))
                                Rp
                                {{ number_format($loanAmount, 0, ",", ".") }}
                            @else
                                    -
                            @endif
                        </span>
                    </div>
                </div>
                @if ($interestType === "tenor" && ! is_null($effectiveInterestRate) && ! is_null($totalInterestAmount ?? null))
                    <hr />
                    <div class="mb-3">
                        <div class="fw-semibold mb-2">
                            Estimasi Pengembalian (Tenor)
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">
                                Jumlah Pokok Pinjaman
                            </span>
                            <span class="fw-semibold">
                                @if (! is_null($loanAmount))
                                    Rp
                                    {{ number_format($loanAmount, 0, ",", ".") }}
                                @else
                                        -
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">
                                Admin Awal
                            </span>
                            <span class="fw-semibold">
                                @if ($adminAmountFormatted !== "")
                                    Rp {{ $adminAmountFormatted }}
                                @else
                                        Rp 0,00
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Cara Bayar Admin</span>
                            <span class="fw-semibold">
                                {{ $adminPaymentType === "deducted_from_loan" ? "Potong dari pinjaman" : "Dibayar langsung" }}
                            </span>
                        </div>
                        @if ($adminPaymentType === "deducted_from_loan")
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Diterima Nasabah</span>
                                <span class="fw-semibold">
                                    Rp {{ number_format($this->netDisbursementAmount(), 0, ",", ".") }}
                                </span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">
                                Bunga (
                                {{ number_format($effectiveInterestRate, 2, ",", ".") }}%
                                )
                            </span>
                            <span class="fw-semibold">
                                Rp {{ $totalInterestAmountFormatted }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Pengembalian</span>
                            <span class="fw-bold text-success">
                                Rp {{ $totalRepaymentAmountFormatted }}
                            </span>
                        </div>
                        <div class="mt-2">
                            <div class="text-muted small">
                                Rincian Periode Pembayaran
                            </div>
                            <div class="fw-semibold small">
                                @if (! is_null($selectedPeriodDays) && $selectedDueDateFormatted)
                                    Tenor {{ $selectedPeriodDays }} hari, jatuh
                                    tempo {{ $selectedDueDateFormatted }}.
                                @else
                                        Tenor akan ditetapkan berdasarkan
                                        konfigurasi yang dipilih.
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if ($interestType === "frekuensi" && ! is_null($effectiveInterestRate) && ! is_null($totalInterestAmount ?? null))
                    <hr />
                    <div class="mb-3">
                        <div class="fw-semibold mb-2">
                            Estimasi Pengembalian (Frekuensi Pembayaran)
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">
                                Jumlah Pokok Pinjaman
                            </span>
                            <span class="fw-semibold">
                                @if (! is_null($loanAmount))
                                    Rp
                                    {{ number_format($loanAmount, 0, ",", ".") }}
                                @else
                                        -
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">
                                Admin Awal
                            </span>
                            <span class="fw-semibold">
                                @if ($adminAmountFormatted !== "")
                                    Rp {{ $adminAmountFormatted }}
                                @else
                                        Rp 0,00
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Cara Bayar Admin</span>
                            <span class="fw-semibold">
                                {{ $adminPaymentType === "deducted_from_loan" ? "Potong dari pinjaman" : "Dibayar langsung" }}
                            </span>
                        </div>
                        @if ($adminPaymentType === "deducted_from_loan")
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Diterima Nasabah</span>
                                <span class="fw-semibold">
                                    Rp {{ number_format($this->netDisbursementAmount(), 0, ",", ".") }}
                                </span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Bunga</span>
                            <span class="fw-semibold">
                                {{ number_format(($effectiveInterestRate * $loanAmount) / 100, 2, ",", ".") }}
                                <span class="text-muted">
                                    per {{ $selectedFrequencyDays }} hari
                                </span>
                                @if ($isNego)
                                    <span
                                        class="badge bg-soft-success text-success ms-1"
                                    >
                                        Nego
                                    </span>
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Bunga</span>
                            <span class="fw-semibold">
                                Rp {{ $totalInterestAmountFormatted }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Pengembalian</span>
                            <span class="fw-bold text-success">
                                Rp {{ $totalRepaymentAmountFormatted }}
                            </span>
                        </div>
                        <div class="mt-2">
                            <div class="text-muted small">
                                Rincian Periode Pembayaran
                            </div>
                            <div class="fw-semibold small">
                                @if (! is_null($selectedPeriodDays) && ! is_null($selectedFrequencyDays) && ! is_null($selectedPaymentsCount))
                                    Durasi {{ $selectedPeriodDays }} hari,
                                    pembayaran {{ $selectedPaymentsCount }}x
                                    setiap {{ $selectedFrequencyDays }} hari,
                                    jatuh tempo pada
                                    {{ $selectedDueDateFormatted ?? "-" }}.
                                @else
                                        Frekuensi pembayaran akan ditetapkan
                                        berdasarkan konfigurasi yang dipilih.
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <div class="alert alert-soft-info mb-0" role="alert">
                    <div class="d-flex">
                        <div class="me-2">
                            <i class="ri-information-line align-middle"></i>
                        </div>
                        <div>
                            <div class="fw-semibold mb-1">
                                Transparansi Biaya
                            </div>
                            <div class="text-muted">
                                Biaya admin dicatat saat awal transaksi sebagai
                                bayar langsung atau potongan pinjaman, dan tidak
                                menambah total pengembalian.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button
                    type="button"
                    class="btn btn-primary w-100 mb-3"
                    id="step2NextButton"
                    wire:click="submitStep2"
                >
                    <i class="ri-arrow-right-line"></i>
                    Selanjutnya
                </button>
                <button
                    type="button"
                    class="btn btn-outline-secondary w-100 prev-step"
                    data-prev="1"
                >
                    <i class="ri-arrow-left-line"></i>
                    Kembali
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        function attachStep2Validation() {
            if (window.step2ValidationAttached) {
                return;
            }

            window.step2ValidationAttached = true;

            var categorySelectEl = document.getElementById('categorySelect');
            var brandSelectEl = document.getElementById('brandSelect');
            var itemSelectEl = document.getElementById('itemSelect');
            var gradeSelectEl = document.getElementById('gradeSelect');
            var loanAmountInputEl = document.getElementById('loanAmountInput');
            var adminAmountInputEl = document.getElementById('adminAmountInput');
            var adminPaymentTypeEls = document.querySelectorAll(
                'input[name="admin_payment_type"]',
            );
            var disbursementMethodEls = document.querySelectorAll(
                'input[name="disbursement_method"]',
            );
            var transferAccountNameEl = document.getElementById(
                'transferAccountName',
            );
            var transferAccountNumberEl = document.getElementById(
                'transferAccountNumber',
            );
            var transferBankNameEl = document.getElementById(
                'transferBankName',
            );
            var interestSelectEl = document.getElementById('interestSelect');
            var caratSelectEl = document.getElementById('caratSelect');
            var goldWeightInputEl = document.getElementById('goldWeightInput');
            var serialNumberInputEl = document.getElementById(
                'serialNumberInput',
            );
            var goldWithoutLetterEl = document.getElementById(
                'goldWithoutLetter',
            );
            var vehicleBrandInputEl = document.getElementById('vehicleBrand');
            var vehicleNameInputEl = document.getElementById('vehicleName');
            var vehiclePriceInputEl = document.getElementById('vehiclePrice');
            var nextButtonEl = document.getElementById('step2NextButton');
            var alertEl = document.getElementById('step2ValidationAlert');
            var loadingOverlayEl = document.getElementById(
                'step2LoadingOverlay',
            );

            function showFormLoading() {
                if (loadingOverlayEl) {
                    loadingOverlayEl.classList.remove('d-none');
                }
            }

            function hideFormLoading() {
                if (loadingOverlayEl) {
                    loadingOverlayEl.classList.add('d-none');
                }
            }

            function clearFieldError(el) {
                if (!el) {
                    return;
                }

                el.classList.remove('is-invalid');
            }

            function setFieldError(el) {
                if (!el) {
                    return;
                }

                el.classList.add('is-invalid');
            }

            function clearAllFieldErrors() {
                clearFieldError(categorySelectEl);
                clearFieldError(brandSelectEl);
                clearFieldError(itemSelectEl);
                clearFieldError(gradeSelectEl);
                clearFieldError(loanAmountInputEl);
                clearFieldError(adminAmountInputEl);
                adminPaymentTypeEls.forEach(clearFieldError);
                disbursementMethodEls.forEach(clearFieldError);
                clearFieldError(transferAccountNameEl);
                clearFieldError(transferAccountNumberEl);
                clearFieldError(transferBankNameEl);
                clearFieldError(interestSelectEl);
                clearFieldError(caratSelectEl);
                clearFieldError(goldWeightInputEl);
                clearFieldError(serialNumberInputEl);
                clearFieldError(vehicleBrandInputEl);
                clearFieldError(vehicleNameInputEl);
                clearFieldError(vehiclePriceInputEl);
            }

            function renderAlert(messages) {
                if (!alertEl) {
                    return;
                }

                if (!messages || !messages.length) {
                    alertEl.classList.add('d-none');
                    alertEl.innerHTML = '';
                    return;
                }

                var listItems = '';

                for (var i = 0; i < messages.length; i++) {
                    listItems += '<li>' + messages[i] + '</li>';
                }

                alertEl.innerHTML =
                    '<div class="fw-semibold mb-2">Beberapa data belum lengkap atau tidak valid:</div><ul class="mb-0">' +
                    listItems +
                    '</ul>';
                alertEl.classList.remove('d-none');
            }

            function hasAvailableGrades() {
                gradeSelectEl = document.getElementById('gradeSelect');

                if (!gradeSelectEl || gradeSelectEl.disabled) {
                    return false;
                }

                var options = gradeSelectEl.querySelectorAll('option');
                var hasGrade = false;

                for (var i = 0; i < options.length; i++) {
                    var opt = options[i];
                    var val =
                        typeof opt.value === 'string' ? opt.value.trim() : '';

                    if (val !== '' && !opt.disabled) {
                        hasGrade = true;
                        break;
                    }
                }

                return hasGrade;
            }

            function validateForm() {
                categorySelectEl = document.getElementById('categorySelect');
                brandSelectEl = document.getElementById('brandSelect');
                itemSelectEl = document.getElementById('itemSelect');
                gradeSelectEl = document.getElementById('gradeSelect');
                loanAmountInputEl = document.getElementById('loanAmountInput');
                adminAmountInputEl = document.getElementById('adminAmountInput');
                adminPaymentTypeEls = document.querySelectorAll(
                    'input[name="admin_payment_type"]',
                );
                disbursementMethodEls = document.querySelectorAll(
                    'input[name="disbursement_method"]',
                );
                transferAccountNameEl = document.getElementById(
                    'transferAccountName',
                );
                transferAccountNumberEl = document.getElementById(
                    'transferAccountNumber',
                );
                transferBankNameEl = document.getElementById(
                    'transferBankName',
                );
                interestSelectEl = document.getElementById('interestSelect');
                caratSelectEl = document.getElementById('caratSelect');
                goldWeightInputEl = document.getElementById('goldWeightInput');
                serialNumberInputEl = document.getElementById(
                    'serialNumberInput',
                );
                goldWithoutLetterEl = document.getElementById(
                    'goldWithoutLetter',
                );
                vehicleBrandInputEl = document.getElementById('vehicleBrand');
                vehicleNameInputEl = document.getElementById('vehicleName');
                vehiclePriceInputEl = document.getElementById('vehiclePrice');

                clearAllFieldErrors();
                renderAlert([]);

                var errors = [];

                var isGoldScheme = !!goldWeightInputEl;

                var isVehicleScheme =
                    !!vehicleBrandInputEl &&
                    !!vehicleNameInputEl &&
                    !!vehiclePriceInputEl;

                if (!categorySelectEl || !categorySelectEl.value) {
                    errors.push('Kategori barang wajib dipilih.');
                    setFieldError(categorySelectEl);
                }

                if (isGoldScheme) {
    if (!caratSelectEl || !caratSelectEl.value) {
        errors.push('Karat emas wajib dipilih.');
        setFieldError(caratSelectEl);
    }

    if (
        !goldWeightInputEl ||
        !goldWeightInputEl.value ||
        String(goldWeightInputEl.value).trim() === ''
    ) {
        errors.push('Berat emas wajib diisi dan harus lebih dari 0.');
        setFieldError(goldWeightInputEl);
    } else {
        var rawWeight = String(goldWeightInputEl.value)
            .replace(',', '.')
            .trim();
        var parsedWeight = rawWeight ? parseFloat(rawWeight) : NaN;

        if (!rawWeight || isNaN(parsedWeight) || parsedWeight <= 0) {
            errors.push(
                'Berat emas wajib diisi dan harus berupa angka positif.',
            );
            setFieldError(goldWeightInputEl);
        }
    }
} else if (isVehicleScheme) {
    if (
        !vehicleBrandInputEl ||
        !vehicleBrandInputEl.value ||
        String(vehicleBrandInputEl.value).trim() === ''
    ) {
        errors.push('Brand kendaraan wajib diisi.');
        setFieldError(vehicleBrandInputEl);
    }

    if (
        !vehicleNameInputEl ||
        !vehicleNameInputEl.value ||
        String(vehicleNameInputEl.value).trim() === ''
    ) {
        errors.push('Nama kendaraan wajib diisi.');
        setFieldError(vehicleNameInputEl);
    }

    if (
        !vehiclePriceInputEl ||
        !vehiclePriceInputEl.value ||
        String(vehiclePriceInputEl.value).trim() === ''
    ) {
        errors.push('Harga kendaraan wajib diisi.');
        setFieldError(vehiclePriceInputEl);
    } else {
        var rawVehiclePrice = String(vehiclePriceInputEl.value)
            .replace(/\./g, '')
            .replace(/,/g, '')
            .trim();
        var parsedVehiclePrice = rawVehiclePrice
            ? parseFloat(rawVehiclePrice)
            : NaN;

        if (
            !rawVehiclePrice ||
            isNaN(parsedVehiclePrice) ||
            parsedVehiclePrice <= 0
        ) {
            errors.push('Harga kendaraan harus berupa angka lebih dari 0.');
            setFieldError(vehiclePriceInputEl);
        }
    }
} else {
    if (!brandSelectEl || !brandSelectEl.value) {
        errors.push('Brand barang wajib dipilih.');
        setFieldError(brandSelectEl);
    }

    if (!itemSelectEl || !itemSelectEl.value) {
        errors.push('Nama barang wajib dipilih.');
        setFieldError(itemSelectEl);
    }

    var gradesRequired = hasAvailableGrades();

    if (gradesRequired) {
        if (!gradeSelectEl || !gradeSelectEl.value) {
            errors.push(
                'Grade barang wajib dipilih untuk kategori yang memiliki grade.',
            );
            setFieldError(gradeSelectEl);
        }
    }
}

                var isWithoutLetter =
                    !!goldWithoutLetterEl && goldWithoutLetterEl.checked;

                if (
                    !isWithoutLetter &&
                    (!serialNumberInputEl ||
                        !serialNumberInputEl.value ||
                        String(serialNumberInputEl.value).trim() === '')
                ) {
                    errors.push('Serial number wajib diisi.');
                    setFieldError(serialNumberInputEl);
                }

                var disbursementChecked = document.querySelector(
                    'input[name="disbursement_method"]:checked',
                );

                if (!disbursementChecked) {
                    errors.push('Metode pencairan wajib dipilih.');
                    disbursementMethodEls.forEach(setFieldError);
                } else if (disbursementChecked.value === 'transfer') {
                    if (
                        !transferAccountNameEl ||
                        !transferAccountNameEl.value ||
                        String(transferAccountNameEl.value).trim() === ''
                    ) {
                        errors.push(
                            'Nama rekening wajib diisi untuk pencairan transfer.',
                        );
                        setFieldError(transferAccountNameEl);
                    }

                    if (
                        !transferAccountNumberEl ||
                        !transferAccountNumberEl.value ||
                        String(transferAccountNumberEl.value).trim() === ''
                    ) {
                        errors.push(
                            'Nomor rekening wajib diisi untuk pencairan transfer.',
                        );
                        setFieldError(transferAccountNumberEl);
                    }

                    if (
                        !transferBankNameEl ||
                        !transferBankNameEl.value ||
                        String(transferBankNameEl.value).trim() === ''
                    ) {
                        errors.push(
                            'Nama bank wajib diisi untuk pencairan transfer.',
                        );
                        setFieldError(transferBankNameEl);
                    }
                }

                if (
                    !loanAmountInputEl ||
                    !loanAmountInputEl.value ||
                    String(loanAmountInputEl.value).trim() === ''
                ) {
                    errors.push('Jumlah pinjaman wajib diisi.');
                    setFieldError(loanAmountInputEl);
                } else {
                    var rawLoan = String(loanAmountInputEl.value)
                        .replace(/\./g, '')
                        .replace(/,/g, '')
                        .trim();
                    var parsedLoan = rawLoan ? parseInt(rawLoan, 10) : NaN;

                    if (!rawLoan || isNaN(parsedLoan) || parsedLoan <= 0) {
                        errors.push(
                            'Jumlah pinjaman harus berupa angka lebih dari nol.',
                        );
                        setFieldError(loanAmountInputEl);
                    }
                }

                if (
                    adminAmountInputEl &&
                    adminAmountInputEl.value &&
                    String(adminAmountInputEl.value).trim() !== ''
                ) {
                    var rawAdmin = String(adminAmountInputEl.value)
                        .replace(/\./g, '')
                        .replace(/,/g, '')
                        .trim();
                    var parsedAdmin = rawAdmin ? parseInt(rawAdmin, 10) : NaN;

                    if (!rawAdmin || isNaN(parsedAdmin) || parsedAdmin < 0) {
                        errors.push(
                            'Biaya admin harus berupa angka nol atau lebih.',
                        );
                        setFieldError(adminAmountInputEl);
                    }
                }

                var adminPaymentChecked = document.querySelector(
                    'input[name="admin_payment_type"]:checked',
                );

                if (!adminPaymentChecked) {
                    errors.push('Cara pembayaran admin wajib dipilih.');
                    adminPaymentTypeEls.forEach(setFieldError);
                }

                if (interestSelectEl && !interestSelectEl.disabled) {
                    var interestValue = interestSelectEl.value;
                    var interestType =
                        interestSelectEl.getAttribute('data-interest-type') ||
                        '';

                    if (!interestValue) {
                        if (interestType === 'frekuensi') {
                            errors.push(
                                'Frekuensi pembayaran bunga wajib dipilih.',
                            );
                        } else {
                            errors.push('Tenor pinjaman wajib dipilih.');
                        }

                        setFieldError(interestSelectEl);
                    }
                }

                renderAlert(errors);

                return errors.length === 0;
            }

            if (nextButtonEl) {
                nextButtonEl.addEventListener(
                    'click',
                    function (event) {
                        showFormLoading();

                        var isValid = validateForm();

                        if (!isValid) {
                            hideFormLoading();
                            event.preventDefault();
                            event.stopImmediatePropagation();
                            event.stopPropagation();
                            return;
                        }
                    },
                    true,
                );
            }
        }

        document.addEventListener('livewire:initialized', function () {
            if (window.goldRateWarningAttached) {
                return;
            }

            window.goldRateWarningAttached = true;

            var livewireInstance = window.Livewire || Livewire;

            if (
                !livewireInstance ||
                typeof livewireInstance.on !== 'function'
            ) {
                console.warn(
                    'Livewire global tidak tersedia untuk menampilkan notifikasi rate emas.',
                );
                return;
            }

            livewireInstance.on('gold-rate-warning', function (detail) {
                var message =
                    (detail && detail.message) ||
                    'Rate emas tidak tersedia. Menggunakan rate terakhir yang tersedia.';

                if (typeof Toastify === 'undefined') {
                    console.warn(
                        'Toastify tidak tersedia untuk menampilkan notifikasi rate emas.',
                        message,
                    );
                    return;
                }

                Toastify({
                    text: message,
                    duration: 5000,
                    close: true,
                    gravity: 'top',
                    position: 'right',
                    className: 'bg-warning text-dark',
                    stopOnFocus: true,
                }).showToast();
            });
        });

        attachStep2Validation();
    })();
</script>
