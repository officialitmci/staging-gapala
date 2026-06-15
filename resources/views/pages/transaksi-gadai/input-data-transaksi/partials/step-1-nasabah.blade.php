<div
    class="tab-pane fade show active"
    id="step1"
    role="tabpanel"
    aria-labelledby="step1-tab"
>
    <style>
        @keyframes validation-shake {
            0%,
            100% {
                transform: translateX(0);
            }
            20%,
            60% {
                transform: translateX(-4px);
            }
            40%,
            80% {
                transform: translateX(4px);
            }
        }

        .validation-alert {
            animation: validation-shake 0.35s ease-in-out;
        }

        .ktp-error-border {
            border-color: #dc3545 !important;
        }

        .step1-loading-overlay {
            position: absolute;
            inset: 0;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .step1-loading-spinner {
            width: 3rem;
            height: 3rem;
            border-radius: 999px;
            border-width: 0.25rem;
            border-style: solid;
            border-color: #0d6efd transparent #0d6efd transparent;
            animation: step1Spin 0.8s linear infinite;
            margin: 0 auto 0.75rem auto;
        }

        @keyframes step1Spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">
                <i class="ri-error-warning-line"></i>
                Input Data Nasabah
            </h4>
        </div>
        <div class="card-body position-relative">
            @if ($errors->any())
                <div
                    class="alert alert-danger mb-3 validation-alert"
                    role="alert"
                >
                    Terdapat beberapa data yang perlu diperiksa sebelum
                    melanjutkan.
                </div>
            @endif

            <pre>
{{ $ktp }}
            </pre>
            <div class="live-preview">
                <div class="row gy-4">
                    {{--
                        <div class="col-lg-12">
                        <label for="valueInput" class="h5">Cari Nasabah</label>
                        <div class="input-group">
                        <span class="input-group-text"><i class="ri-search-line"></i></span>
                        <input type="search" class="form-control" placeholder="Cari No KTP / Nama">
                        <button class="btn btn-primary" type="button" id="button-addon2">Search</button>
                        </div>
                        </div>
                    --}}
                    <div class="col-lg-4">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Foto KTP</h4>
                                </div>
                                <div class="card-body">
                                    <label
                                        for="ktpInput"
                                        class="area border-dashed border-primary-subtle rounded p-5 cursor-pointer w-100"
                                        id="ktpArea"
                                    >
                                        <input
                                            type="file"
                                            id="ktpInput"
                                            accept="image/*"
                                            class="d-none"
                                            wire:model.live="ktp"
                                            {{ isset($selectedCustomer) ? "disabled" : "" }}
                                        />
                                        @php
                                            $hasPreview = false;
                                            $previewSrc = null;

                                            if ($ktp ?? false) {
                                                $previewSrc = $ktp->temporaryUrl();
                                                $hasPreview = true;
                                            } elseif (! empty($ktp_preview_url)) {
                                                $previewSrc = $ktp_preview_url;
                                                $hasPreview = true;
                                            }
                                        @endphp

                                        <div
                                            class="dz-message text-center {{ $hasPreview ? "d-none" : "" }}"
                                            id="ktpPlaceholder"
                                        >
                                            <div class="mb-3">
                                                <i
                                                    class="display-4 text-muted ri-upload-cloud-2-fill"
                                                ></i>
                                            </div>
                                            <h4>
                                                Seret file ke sini atau klik
                                                untuk mengunggah.
                                            </h4>
                                        </div>
                                        <img
                                            id="ktpPreview"
                                            class="{{ $hasPreview ? "" : "d-none" }}"
                                            src="{{ $previewSrc }}"
                                        />
                                    </label>
                                    <div id="ktpError" class="mt-2 text-danger">
                                        @error("ktp")
                                            {{ $message }}
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6"></div>
                    </div>
                    <div class="col-lg-4">
                        <div class="col-xxl-12 col-md-6">
                            <div>
                                <label for="valueInput" class="form-label">
                                    Nama Lengkap
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        wire:model.live="name"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                </div>
                                @error("name")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6 mt-3">
                            @if (isset($selectedCustomer))
                                <div>
                                    <label for="valueInput" class="form-label">
                                        NIK (16 Digit)
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="nik"
                                            class="form-control"
                                            value="{{ $selectedCustomer->nik }}"
                                            readonly
                                        />
                                    </div>
                                </div>
                            @else
                                <div>
                                    <label for="valueInput" class="form-label">
                                        NIK (16 Digit)
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="nik"
                                            class="form-control"
                                            wire:model.live="nik"
                                            maxlength="16"
                                        />
                                    </div>
                                    @error("nik")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endif
                        </div>
                        <div class="col-xxl-12 col-md-6 mt-3">
                            <div>
                                <label for="valueInput" class="form-label">
                                    No. Telp
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="phone"
                                        class="form-control"
                                        placeholder="628******"
                                        wire:model.live="phone"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                </div>
                                @error("phone")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-xxl-12 col-md-6 mt-3">
                            <div>
                                <label for="valueInput" class="form-label">
                                    Email (Optional)
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="email"
                                        class="form-control"
                                        wire:model.live="email"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                </div>
                                @error("email")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="col-xxl-12 col-md-6">
                            <div>
                                <label for="valueInput" class="form-label">
                                    Tanggal Lahir
                                </label>
                                <div class="input-group">
                                    <input
                                        type="date"
                                        name="tanggal_lahir"
                                        class="form-control"
                                        wire:model.live="tanggal_lahir"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                </div>
                                @error("tanggal_lahir")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-6 mt-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select
                                name="jenis_kelamin"
                                class="form-select mb-3"
                                wire:model.live="jenis_kelamin"
                                {{ isset($selectedCustomer) ? "disabled" : "" }}
                            >
                                <option
                                    value=""
                                    {{ empty($selectedCustomer) ? "selected" : "" }}
                                >
                                    Pilih Jenis Kelamin
                                </option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            @error("jenis_kelamin")
                                <div class="mt-2 text-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if (isset($selectedCustomer))
                                <input
                                    type="hidden"
                                    name="jenis_kelamin"
                                    value="{{ $selectedCustomer->jenis_kelamin }}"
                                />
                            @endif
                        </div>

                        <div class="col-xxl-12 col-md-6 mt-3">
                            <label class="form-label">
                                Penghasilan Per Tahun
                            </label>
                            <select
                                name="penghasilan"
                                class="form-select mb-3"
                                wire:model.live="penghasilan"
                                {{ isset($selectedCustomer) ? "disabled" : "" }}
                            >
                                <option
                                    value=""
                                    {{ empty($selectedCustomer?->penghasilan) ? "selected" : "" }}
                                >
                                    Pilih Penghasilan
                                </option>
                                <option value="< 10 Juta">&lt; 10 Juta</option>
                                <option value="10 Juta - 50 Juta">
                                    10 Juta - 50 Juta
                                </option>
                                <option value="50 Juta - 100 Juta">
                                    50 Juta - 100 Juta
                                </option>
                                <option value="> 100 Juta">
                                    &gt; 100 Juta
                                </option>
                            </select>
                            @error("penghasilan")
                                <div class="mt-2 text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-xxl-12 col-md-6">
                            <div>
                                <label for="valueInput" class="form-label">
                                    Tujuan Gadai
                                </label>

                                @if (isset($selectedCustomer) || $is_tujuan_gadai_custom)
                                    <input
                                        type="text"
                                        name="tujuan_gadai"
                                        class="form-control"
                                        wire:model.live="tujuan_gadai"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                @else
                                    <select
                                        name="tujuan_gadai"
                                        class="form-select mb-3"
                                        wire:model.live="tujuan_gadai"
                                        {{ isset($selectedCustomer) ? "disabled" : "" }}
                                    >
                                        <option
                                            value=""
                                            {{ empty($selectedCustomer?->tujuan_gadai) ? "selected" : "" }}
                                        >
                                            Pilih Tujuan Gadai
                                        </option>
                                        @foreach ($tujuanGadaiOptions as $option)
                                            <option value="{{ $option }}">
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif

                                @error("tujuan_gadai")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if ($is_tujuan_gadai_custom && ! $selectedCustomer)
                                    <div class="mt-2">
                                        <p>Silahkan isi form tujuan gadai</p>
                                    </div>

                                    <div class="mt-1">
                                        <a
                                            href="#"
                                            wire:click.prevent="set('is_tujuan_gadai_custom', false)"
                                            style="cursor: pointer"
                                        >
                                            Kembali ke form select?
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5>Profesi</h5>
                        <div class="row mt-3">
                            <div class="col-xxl-4 col-md-6">
                                <label for="pekerjaan" class="form-label">
                                    Pekerjaan
                                </label>
                                <select
                                    name="pekerjaan"
                                    class="form-select mb-3"
                                    wire:model.live="pekerjaan"
                                    {{ isset($selectedCustomer) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($pekerjaan) ? "selected" : "" }}
                                    >
                                        Pilih Pekerjaan
                                    </option>
                                    @foreach ($pekerjaanOptions as $option)
                                        <option value="{{ $option }}">
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                                @error("pekerjaan")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label class="form-label">
                                        Nama Perusahaan
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="nama_perusahaan"
                                            class="form-control"
                                            wire:model.live="nama_perusahaan"
                                            {{ isset($selectedCustomer) ? "readonly" : "" }}
                                        />
                                    </div>
                                    @error("nama_perusahaan")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label class="form-label">
                                        Sektor Pekerjaan
                                    </label>
                                    <select
                                        name="sektor_pekerjaan"
                                        class="form-select mb-3"
                                        wire:model.live="sektor_pekerjaan"
                                        {{ isset($selectedCustomer) ? "disabled" : "" }}
                                    >
                                        <option
                                            value=""
                                            {{ empty($sektor_pekerjaan) ? "selected" : "" }}
                                        >
                                            Pilih Sektor Pekerjaan
                                        </option>
                                        @foreach ($sektorPekerjaanOptions as $option)
                                            <option value="{{ $option }}">
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("sektor_pekerjaan")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label class="form-label">Jabatan</label>
                                    @if (isset($selectedCustomer) || $is_jabatan_pekerjaan_custom)
                                        <input
                                            type="text"
                                            name="jabatan"
                                            class="form-control"
                                            wire:model.live="jabatan"
                                            {{ $selectedCustomer ? "readonly" : "" }}
                                        />
                                    @else
                                        <select
                                            name="jabatan"
                                            class="form-select mb-3"
                                            wire:model.live="jabatan"
                                            {{ isset($selectedCustomer) ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                {{ empty($jabatan) ? "selected" : "" }}
                                            >
                                                Pilih Jabatan
                                            </option>
                                            @foreach ($jabatanOptions as $option)
                                                <option value="{{ $option }}">
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error("jabatan")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    @if ($is_jabatan_pekerjaan_custom)
                                        <div class="mt-2">
                                            <p>
                                                Silahkan isi form jabatan
                                                pekerjaan
                                            </p>
                                        </div>

                                        <div class="mt-2">
                                            <a
                                                href="#"
                                                wire:click.prevent="set('is_jabatan_pekerjaan_custom', false)"
                                                style="cursor: pointer"
                                            >
                                                Kembali ke form select?
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label class="form-label">
                                        Sumber Penghasilan
                                    </label>
                                    @if (isset($selectedCustomer) || $is_sumber_penghasilan_custom)
                                        <input
                                            type="text"
                                            name="sumber_penghasilan"
                                            class="form-control"
                                            wire:model.live="sumber_penghasilan"
                                            {{ $selectedCustomer ? "readonly" : "" }}
                                        />
                                    @else
                                        <select
                                            name="sumber_penghasilan"
                                            class="form-select mb-3"
                                            wire:model.live="sumber_penghasilan"
                                            {{ isset($selectedCustomer) ? "disabled" : "" }}
                                        >
                                            <option
                                                value=""
                                                {{ empty($sumber_penghasilan) ? "selected" : "" }}
                                            >
                                                Pilih Sumber Penghasilan
                                            </option>
                                            @foreach ($sumberPenghasilanOptions as $option)
                                                <option value="{{ $option }}">
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error("sumber_penghasilan")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    @if ($is_sumber_penghasilan_custom && ! isset($selectedCustomer))
                                        <div class="mt-2">
                                            <p>
                                                Silahkan isi form sumber
                                                penghasilan
                                            </p>
                                        </div>

                                        <div class="mt-2">
                                            <a
                                                href="#"
                                                wire:click.prevent="set('is_sumber_penghasilan_custom', false)"
                                                style="cursor: pointer"
                                            >
                                                Kembali ke form select?
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label class="form-label">
                                        Alamat Pekerjaan
                                    </label>
                                    <textarea
                                        name="alamat_perusahaan"
                                        id=""
                                        wire:model.live="alamat_perusahaan"
                                        class="form-control"
                                        {{ $selectedCustomer ? "disabled" : "" }}
                                    >
{{ $alamat_perusahaan }}</textarea
                                    >
                                    @error("alamat_perusahaan")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5>Alamat Ktp</h5>
                        <div class="row mt-3">
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Provinsi</label>
                                <select
                                    name="selected_ktp_province"
                                    class="form-select mb-3"
                                    wire:model.live="selected_ktp_province"
                                    wire:change="changeKtpProvince($event.target.value)"
                                    {{ isset($selectedCustomer) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_ktp_province) ? "selected" : "" }}
                                    >
                                        Pilih Provinsi
                                    </option>

                                    @foreach ($provinces as $province)
                                        <option
                                            value="{{ $province["code"] }}"
                                        >
                                            {{ $province["name"] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error("selected_ktp_province")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kota/Kabupaten</label>
                                <select
                                    name="selected_ktp_city"
                                    class="form-select mb-3"
                                    wire:model.live="selected_ktp_city"
                                    wire:change="changeKtpCity($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_ktp_province) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_ktp_city) ? "selected" : "" }}
                                    >
                                        Pilih Kota/Kabupaten
                                    </option>

                                    @if (isset($ktp_cities))
                                        @foreach ($ktp_cities as $city)
                                            <option
                                                value="{{ $city["code"] }}"
                                            >
                                                {{ $city["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_ktp_city")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kecamatan</label>
                                <select
                                    name="selected_ktp_subdistrict"
                                    class="form-select mb-3"
                                    wire:model.live="selected_ktp_subdistrict"
                                    wire:change="changeKtpSubdistrict($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_ktp_city) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_ktp_subdistrict) ? "selected" : "" }}
                                    >
                                        Pilih Kecamatan
                                    </option>

                                    @if (isset($ktp_subdistricts))
                                        @foreach ($ktp_subdistricts as $district)
                                            <option
                                                value="{{ $district["code"] }}"
                                            >
                                                {{ $district["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_ktp_subdistrict")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kelurahan</label>
                                <select
                                    name="selected_ktp_village"
                                    class="form-select mb-3"
                                    wire:model.live="selected_ktp_village"
                                    wire:change="changeKtpVillage($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_ktp_subdistrict) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_ktp_village) ? "selected" : "" }}
                                    >
                                        Pilih Kelurahan
                                    </option>

                                    @if (isset($ktp_villages))
                                        @foreach ($ktp_villages as $district)
                                            <option
                                                value="{{ $district["code"] }}"
                                            >
                                                {{ $district["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_ktp_village")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label for="nomer_rumah_ktp" class="form-label">
                                    RT/RW / No. Rumah
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="nomer_rumah_ktp"
                                        class="form-control mb-3"
                                        wire:model.live="nomer_rumah_ktp"
                                        {{ isset($selectedCustomer) ? "readonly" : "" }}
                                    />
                                </div>
                                @error("nomer_rumah_ktp")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label for="postal_code_ktp" class="form-label">
                                    Kode Pos
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="postal_code_ktp"
                                        class="form-control mb-3"
                                        wire:model.live="postal_code_ktp"
                                        readonly
                                    />
                                </div>
                                @error("postal_code_ktp")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5>Alamat Domisili</h5>
                        <div class="form-check mt-2">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                value="1"
                                id="domisiliSameAsKtp"
                                wire:model.live="domisiliSameAsKtp"
                                {{ isset($selectedCustomer) ? "disabled" : "" }}
                            />
                            <label
                                class="form-check-label"
                                for="domisiliSameAsKtp"
                            >
                                Alamat domisili sama dengan alamat KTP
                            </label>
                        </div>
                        <div class="row mt-3">
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Provinsi</label>
                                <select
                                    name="selected_domisili_province"
                                    class="form-select mb-3"
                                    wire:model.live="selected_domisili_province"
                                    wire:change="changeDomisiliProvince($event.target.value)"
                                    {{ isset($selectedCustomer) || $domisiliSameAsKtp ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_domisili_province) ? "selected" : "" }}
                                    >
                                        Pilih Provinsi
                                    </option>

                                    @foreach ($provinces as $province)
                                        <option
                                            value="{{ $province["code"] }}"
                                        >
                                            {{ $province["name"] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error("selected_domisili_province")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kota/Kabupaten</label>
                                <select
                                    name="selected_domisili_city"
                                    class="form-select mb-3"
                                    wire:model.live="selected_domisili_city"
                                    wire:change="changeDomisiliCity($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_domisili_province) || $domisiliSameAsKtp ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_domisili_city) ? "selected" : "" }}
                                    >
                                        Pilih Kota/Kabupaten
                                    </option>

                                    @if (isset($domisili_cities))
                                        @foreach ($domisili_cities as $city)
                                            <option
                                                value="{{ $city["code"] }}"
                                            >
                                                {{ $city["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_domisili_city")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kecamatan</label>
                                <select
                                    name="selected_domisili_subdistrict"
                                    class="form-select mb-3"
                                    wire:model.live="selected_domisili_subdistrict"
                                    wire:change="changeDomisiliSubdistrict($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_domisili_city) || $domisiliSameAsKtp ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_domisili_subdistrict) ? "selected" : "" }}
                                    >
                                        Pilih Kecamatan
                                    </option>

                                    @if (isset($domisili_subdistricts))
                                        @foreach ($domisili_subdistricts as $district)
                                            <option
                                                value="{{ $district["code"] }}"
                                            >
                                                {{ $district["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_domisili_subdistrict")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Kelurahan</label>
                                <select
                                    name="selected_domisili_village"
                                    class="form-select mb-3"
                                    wire:model.live="selected_domisili_village"
                                    wire:change="changeDomisiliVillage($event.target.value)"
                                    {{ isset($selectedCustomer) || ! isset($selected_domisili_subdistrict) || $domisiliSameAsKtp ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selected_domisili_village) ? "selected" : "" }}
                                    >
                                        Pilih Kelurahan
                                    </option>

                                    @if (isset($domisili_villages))
                                        @foreach ($domisili_villages as $district)
                                            <option
                                                value="{{ $district["code"] }}"
                                            >
                                                {{ $district["name"] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error("selected_domisili_village")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label
                                    for="nomer_rumah_domisili"
                                    class="form-label"
                                >
                                    RT/RW / No. Rumah
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="nomer_rumah_domisili"
                                        class="form-control mb-3"
                                        wire:model.live="nomer_rumah_domisili"
                                        {{ isset($selectedCustomer) || $domisiliSameAsKtp ? "readonly" : "" }}
                                    />
                                </div>
                                @error("nomer_rumah_domisili")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label
                                    for="postal_code_domisili"
                                    class="form-label"
                                >
                                    Kode Pos
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="postal_code_domisili"
                                        class="form-control mb-3"
                                        wire:model.live="postal_code_domisili"
                                        readonly
                                    />
                                </div>
                                @error("postal_code_domisili")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <h5>Kontak Darurat</h5>
                        <div class="row mt-3">
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label for="valueInput" class="form-label">
                                        Nama Kontak Darurat
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="name_kontak_darurat"
                                            class="form-control"
                                            wire:model.live="name_kontak_darurat"
                                            {{ isset($selectedCustomer) ? "readonly" : "" }}
                                        />
                                    </div>
                                    @error("name_kontak_darurat")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <label class="form-label">Hubungan</label>
                                <select
                                    name="hubungan_kontak_darurat"
                                    class="form-select mb-3"
                                    wire:model.live="hubungan_kontak_darurat"
                                    {{ isset($selectedCustomer) ? "disabled" : "" }}
                                >
                                    <option
                                        value=""
                                        {{ empty($selectedCustomer?->hubungan_kontak_darurat) ? "selected" : "" }}
                                    >
                                        Pilih Hubungan
                                    </option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Pasangan (Suami/Istri)">Pasangan (Suami/Istri)</option>
                                    <option value="Saudara">Saudara</option>
                                    <option value="Teman">Teman</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                @error("hubungan_kontak_darurat")
                                    <div class="mt-2 text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                    <label for="valueInput" class="form-label">
                                        No. Telp Kontak Darurat
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="phone_kontak_darurat"
                                            class="form-control"
                                            placeholder="628*****"
                                            wire:model.live="phone_kontak_darurat"
                                            {{ isset($selectedCustomer) ? "readonly" : "" }}
                                        />
                                    </div>
                                    @error("phone_kontak_darurat")
                                        <div class="mt-2 text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end p-3 rounded-3">
                        <button
                            type="button"
                            class="btn btn-primary"
                            id="step1Submit"
                            wire:click="submit"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                        >
                            <i class="ri-arrow-right-line"></i>
                            Selanjutnya
                        </button>
                    </div>
                </div>
            </div>
            <div
                class="step1-loading-overlay"
                wire:loading.flex
                wire:target="submit"
            >
                <div class="text-center">
                    <div class="step1-loading-spinner"></div>
                    <div class="fw-semibold">Memproses...</div>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            if (window.ktpUploadListenerAttached) {
                return;
            }

            window.ktpUploadListenerAttached = true;

            var attachScrollListener = function () {
                if (window.step1ScrollToTopAttached) {
                    return;
                }

                if (
                    !window.Livewire ||
                    typeof window.Livewire.on !== 'function'
                ) {
                    return;
                }

                window.step1ScrollToTopAttached = true;

                window.Livewire.on('scroll-to-top', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            };

            if (window.Livewire && typeof window.Livewire.on === 'function') {
                attachScrollListener();
            } else {
                document.addEventListener(
                    'livewire:init',
                    attachScrollListener,
                    { once: true },
                );
            }

            var input = document.getElementById('ktpInput');
            var area = document.getElementById('ktpArea');
            var errorEl = document.getElementById('ktpError');
            var maxSizeBytes = 2 * 1024 * 1024;

            if (!input || !area || !errorEl) {
                return;
            }

            if (errorEl.textContent.trim().length > 0) {
                area.classList.add('ktp-error-border');
            }

            input.addEventListener(
                'change',
                function (event) {
                    var target = event.target;
                    var files = target.files;

                    if (!files || !files[0]) {
                        area.classList.remove('ktp-error-border');
                        errorEl.textContent = '';

                        return;
                    }

                    var file = files[0];

                    if (file.size > maxSizeBytes) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        area.classList.add('ktp-error-border');
                        errorEl.textContent =
                            'File foto KTP terlalu besar. Maksimal ukuran file adalah 2MB. Silakan kompres atau pilih file lain';
                        target.value = '';

                        return;
                    }

                    area.classList.remove('ktp-error-border');
                    errorEl.textContent = '';
                },
                true,
            );
        })();
    </script>
</div>
