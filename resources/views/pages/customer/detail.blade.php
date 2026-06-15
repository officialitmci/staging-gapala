@extends("template.index")

@section("title")
    Gapala | Data Customer
@endsection

@push("css")
    <!--datatable css-->
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"
    />
    <!--datatable responsive css-->
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css"
    />

    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css"
    />
@endpush

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Customer</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Customer</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Data Customer
                                </li>
                                <li class="breadcrumb-item active">
                                    Detail Customer
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div
                            class="card-header d-flex justify-content-between align-items-center"
                        >
                            <h5 class="card-title mb-0">
                                Informasi Data Customer
                            </h5>
                            <div>
                                @can('update_customers')
                                    <button id="btn-edit" class="btn btn-primary">
                                        <i class="ri-edit-line"></i>
                                        Edit
                                    </button>
                                @endcan
                                <button
                                    id="btn-cancel"
                                    class="btn btn-danger d-none me-2"
                                >
                                    <i class="ri-close-line"></i>
                                    Batal
                                </button>

                                <button
                                    id="btn-save"
                                    class="btn btn-success d-none"
                                >
                                    <i class="ri-save-line"></i>
                                    Simpan
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted form-label">Nomor CIF</label>
                                        <input type="text" class="form-control editable" value="U123456" disabled readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            NIK
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control editable"
                                            name="nik"
                                            value="{{ $customer->nik }}"
                                            disabled
                                        />
                                    </div>
                                    @php
                                        $sumber = trim((string) $customer->getRawOriginal("sumber_penghasilan"));
                                        $penghasilan = trim((string) $customer->getRawOriginal("penghasilan"));
                                        $jenisKelamin = trim((string) $customer->getRawOriginal("jenis_kelamin"));
                                        $tujuanGadai = trim((string) $customer->getRawOriginal("tujuan_gadai"));
                                        $tujuan = trim((string) $customer->getRawOriginal("tujuan_gadai"));
                                    @endphp

                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="text-semibold text-muted"
                                        >
                                            Sumber Penghasilan
                                        </label>
                                        <select
                                            class="form-select editable"
                                            name="sumber_penghasilan"
                                            disabled
                                        >
                                            <option value="">
                                                Pilih Sumber Penghasilan
                                            </option>

                                            @foreach ($sumberPenghasilanOptions ?? collect() as $opt)
                                                @php
                                                    $optTrim = trim((string) $opt);
                                                @endphp

                                                <option
                                                    value="{{ $optTrim }}"
                                                    {{ $sumber === $optTrim ? "selected" : "" }}
                                                >
                                                    {{ $optTrim }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Penghasilan Per Tahun
                                        </label>
                                        <select
                                            class="form-select editable"
                                            name="penghasilan"
                                            disabled
                                        >
                                            <option value="">
                                                Pilih Penghasilan
                                            </option>

                                            @foreach ($penghasilanOptions ?? collect() as $opt)
                                                @php
                                                    $optTrim = trim((string) $opt);
                                                @endphp

                                                <option
                                                    value="{{ $optTrim }}"
                                                    {{ $penghasilan === $optTrim ? "selected" : "" }}
                                                >
                                                    {{ $optTrim }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Jenis Kelamin
                                        </label>
                                        <select
                                            class="form-select editable"
                                            name="jenis_kelamin"
                                            disabled
                                        >
                                            <option value="">
                                                Pilih Jenis Kelamin
                                            </option>
                                            <option
                                                value="Laki-laki"
                                                {{ $jenisKelamin === "Laki-laki" ? "selected" : "" }}
                                            >
                                                Laki-laki
                                            </option>
                                            <option
                                                value="Perempuan"
                                                {{ $jenisKelamin === "Perempuan" ? "selected" : "" }}
                                            >
                                                Perempuan
                                            </option>
                                            <option
                                                value="Lainnya"
                                                {{ $jenisKelamin === "Lainnya" ? "selected" : "" }}
                                            >
                                                Lainnya
                                            </option>
                                        </select>
                                    </div>
                                    {{-- Alamat Sesuai KTP --}}
                                    <div class="mb-3">
                                        <label class="fw-semibold text-muted">
                                            Alamat Sesuai KTP
                                        </label>

                                        @if ($customer->addressKtp)
                                            @php
                                                $ktpProvinceId = $customer->addressKtp->province_id;
                                                $ktpCityId = $customer->addressKtp->city_id;
                                                $ktpSubdistrictId = $customer->addressKtp->subdistrict_id;
                                                $ktpVillageId = $customer->addressKtp->village_id;
                                                $cities = $cities ?? collect();
                                                $subdistricts = $subdistricts ?? collect();
                                                $villages = $villages ?? collect();
                                            @endphp

                                            <div class="row">
                                                {{-- Provinsi --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Provinsi
                                                        </label>
                                                        <select
                                                            id="ktp_province"
                                                            class="form-select editable address-field"
                                                            name="address_ktp_province_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Provinsi
                                                            </option>
                                                            @foreach ($provinces as $province)
                                                                <option
                                                                    value="{{ $province->id }}"
                                                                    {{ (int) $ktpProvinceId === (int) $province->id ? "selected" : "" }}
                                                                >
                                                                    {{ $province->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Kota --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kota
                                                        </label>
                                                        <select
                                                            id="ktp_city"
                                                            class="form-select editable address-field"
                                                            name="address_ktp_city_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Kota
                                                            </option>
                                                            @foreach ($cities as $city)
                                                                <option
                                                                    value="{{ $city->id }}"
                                                                    {{ (int) $ktpCityId === (int) $city->id ? "selected" : "" }}
                                                                >
                                                                    {{ $city->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Kecamatan --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kecamatan
                                                        </label>
                                                        <select
                                                            id="ktp_subdistrict"
                                                            class="form-select editable address-field"
                                                            name="address_ktp_subdistrict_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Kecamatan
                                                            </option>
                                                            @foreach ($subdistricts as $subdistrict)
                                                                <option
                                                                    value="{{ $subdistrict->id }}"
                                                                    {{ (int) $ktpSubdistrictId === (int) $subdistrict->id ? "selected" : "" }}
                                                                >
                                                                    {{ $subdistrict->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Desa --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Desa
                                                        </label>
                                                        <select
                                                            id="ktp_village"
                                                            class="form-select editable address-field"
                                                            name="address_ktp_village_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Desa
                                                            </option>
                                                            @foreach ($villages as $village)
                                                                <option
                                                                    value="{{ $village->id }}"
                                                                    {{ (int) $ktpVillageId === (int) $village->id ? "selected" : "" }}
                                                                >
                                                                    {{ $village->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Nomor Rumah --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Nomor Rumah
                                                        </label>
                                                        <input
                                                            type="text"
                                                            class="form-control editable address-field"
                                                            name="address_ktp_house_number"
                                                            value="{{ $customer->addressKtp->nomer_rumah ?? "-" }}"
                                                            disabled
                                                        />
                                                    </div>
                                                </div>

                                                {{-- Kode Pos --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kode Pos
                                                        </label>
                                                        <input
                                                            type="text"
                                                            class="form-control editable address-field"
                                                            name="address_ktp_postal_code"
                                                            value="{{ $customer->addressKtp->postal_code ?? "-" }}"
                                                            disabled
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <textarea
                                                class="form-control editable"
                                                name="alamat_ktp"
                                                disabled
                                            >
                                            {{ $customer->alamat_ktp }}</textarea
                                            >
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Nama Lengkap
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control editable"
                                            name="name"
                                            value="{{ $customer->name }}"
                                            disabled
                                        />
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Tanggal Lahir
                                        </label>
                                        <input
                                            type="date"
                                            class="form-control editable"
                                            name="tanggal_lahir"
                                            value="{{ optional($customer->tanggal_lahir)->format('Y-m-d') }}"
                                            disabled
                                        />
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Tujuan Gadai
                                        </label>
                                        <select
                                            class="form-select editable"
                                            name="tujuan_gadai"
                                            disabled
                                        >
                                            <option value="">
                                                Pilih Tujuan Gadai
                                            </option>

                                            @foreach ($tujuanGadaiOptions ?? collect() as $opt)
                                                @php
                                                    $optTrim = trim((string) $opt);
                                                @endphp

                                                <option
                                                    value="{{ $optTrim }}"
                                                    {{ $tujuanGadai === $optTrim ? "selected" : "" }}
                                                >
                                                    {{ $optTrim }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            No. Telp
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control editable"
                                            name="phone"
                                            value="{{ $customer->phone }}"
                                            disabled
                                        />
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for=""
                                            class="fw-semibold text-muted"
                                        >
                                            Email
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control editable"
                                            name="email"
                                            value="{{ $customer->email }}"
                                            disabled
                                        />
                                    </div>
                                    {{-- Alamat Domisili --}}
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="fw-semibold text-muted">Alamat Domisili</label>
                                            <div>
                                                <input type="checkbox" id="sameAsKtp" name="same_as_ktp" class="editable" disabled>
                                                <label for="sameAsKtp" class="text-muted small mb-0">Sama dengan alamat KTP</label>
                                            </div>
                                        </div>

                                        @if ($customer->addressDomisili)
                                            @php
                                                $domProvinceId = $customer->addressDomisili->province_id;
                                                $domCityId = $customer->addressDomisili->city_id;
                                                $domSubdistrictId = $customer->addressDomisili->subdistrict_id;
                                                $domVillageId = $customer->addressDomisili->village_id;
                                                $domCities = $domCities ?? collect();
                                                $domSubdistricts = $domSubdistricts ?? collect();
                                                $domVillages = $domVillages ?? collect();
                                            @endphp

                                            <div class="row">
                                                {{-- Provinsi --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Provinsi
                                                        </label>
                                                        <select
                                                            id="dom_province"
                                                            class="form-select editable address-field"
                                                            name="address_domisili_province_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Provinsi
                                                            </option>
                                                            @foreach ($provinces as $province)
                                                                <option
                                                                    value="{{ $province->id }}"
                                                                    {{ (int) $domProvinceId === (int) $province->id ? "selected" : "" }}
                                                                >
                                                                    {{ $province->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Kota --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kota
                                                        </label>
                                                        <select
                                                            id="dom_city"
                                                            class="form-select editable address-field"
                                                            name="address_domisili_city_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Kota
                                                            </option>
                                                            @foreach ($domCities as $city)
                                                                <option
                                                                    value="{{ $city->id }}"
                                                                    {{ (int) $domCityId === (int) $city->id ? "selected" : "" }}
                                                                >
                                                                    {{ $city->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Kecamatan --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kecamatan
                                                        </label>
                                                        <select
                                                            id="dom_subdistrict"
                                                            class="form-select editable address-field"
                                                            name="address_domisili_subdistrict_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Kecamatan
                                                            </option>
                                                            @foreach ($domSubdistricts as $subdistrict)
                                                                <option
                                                                    value="{{ $subdistrict->id }}"
                                                                    {{ (int) $domSubdistrictId === (int) $subdistrict->id ? "selected" : "" }}
                                                                >
                                                                    {{ $subdistrict->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Desa --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Desa
                                                        </label>
                                                        <select
                                                            id="dom_village"
                                                            class="form-select editable address-field"
                                                            name="address_domisili_village_id"
                                                            disabled
                                                        >
                                                            <option value="">
                                                                Pilih Desa
                                                            </option>
                                                            @foreach ($domVillages as $village)
                                                                <option
                                                                    value="{{ $village->id }}"
                                                                    {{ (int) $domVillageId === (int) $village->id ? "selected" : "" }}
                                                                >
                                                                    {{ $village->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                {{-- Nomor Rumah --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Nomor Rumah
                                                        </label>
                                                        <input
                                                            type="text"
                                                            class="form-control editable address-field"
                                                            name="address_domisili_house_number"
                                                            value="{{ $customer->addressDomisili->nomer_rumah ?? "-" }}"
                                                            disabled
                                                        />
                                                    </div>
                                                </div>

                                                {{-- Kode Pos --}}
                                                <div class="col-lg-6">
                                                    <div class="mb-2">
                                                        <label
                                                            class="text-muted small"
                                                        >
                                                            Kode Pos
                                                        </label>
                                                        <input
                                                            type="text"
                                                            class="form-control editable address-field"
                                                            name="address_domisili_postal_code"
                                                            value="{{ $customer->addressDomisili->postal_code ?? "-" }}"
                                                            disabled
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <textarea
                                                class="form-control editable"
                                                name="alamat_domisili"
                                                rows="3"
                                                disabled
                                            >
                                            {{ $customer->alamat_domisili }}</textarea
                                            >
                                        @endif
                                    </div>
                                </div>
                                <hr class="my-2" />
                                <div class="col-xxl-12">
                                    <p class="fw-semibold text-muted fs-15">
                                        DETAIL PEKERJAAN
                                    </p>
                                    <div class="row">
                                        <div class="col-xxl-4">
                                            <div class="mb-3">
                                                <label
                                                    for=""
                                                    class="fw-semibold text-muted"
                                                >
                                                    Pekerjaan
                                                </label>
                                                <select
                                                    class="form-select editable"
                                                    name="pekerjaan"
                                                    disabled
                                                >
                                                    <option value="">
                                                        Pilih Pekerjaan
                                                    </option>
                                                    @foreach ($customerJobs as $job)
                                                        <option
                                                            value="{{ $job->name }}"
                                                            {{ $customer->pekerjaan === $job->name ? "selected" : "" }}
                                                        >
                                                            {{ $job->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4">
                                            <div class="mb-3">
                                                <label for="" class="text-semibold text-muted">Jabatan</label>

                                                <select
                                                    id="jabatanSelect"
                                                    class="form-select editable"
                                                    name="jabatan"
                                                    disabled
                                                >
                                                    <option value="">Pilih Jabatan</option>
                                                    <option value="Staff" {{ $customer->jabatan === 'Staff' ? 'selected' : '' }}>Staff</option>
                                                    <option value="Karyawan" {{ $customer->jabatan === 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                                                    <option value="Supervisor" {{ $customer->jabatan === 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                                                    <option value="Manager" {{ $customer->jabatan === 'Manager' ? 'selected' : '' }}>Manager</option>
                                                    <option value="Direktur" {{ $customer->jabatan === 'Direktur' ? 'selected' : '' }}>Direktur</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>

                                                <div id="jabatanCustomWrap" class="mt-2 d-none">
                                                    <input
                                                        type="text"
                                                        id="jabatanCustomInput"
                                                        class="form-control editable"
                                                        name="jabatan"
                                                        value="{{ $customer->jabatan }}"
                                                        disabled
                                                        placeholder="Masukkan jabatan"
                                                    />
                                                    <small
                                                        id="jabatanBackToSelect"
                                                        class="d-block mt-2 text-primary"
                                                        style="cursor:pointer; text-decoration: underline;"
                                                    >
                                                        kembali ke form select
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xxl-4">
                                            <div class="mb-3">
                                                <label for="" class="text-semibold text-muted">Sektor Pekerjaan</label>
                                                <select class="form-select editable" name="sektor_pekerjaan" disabled>
                                                    <option value="">Pilih Sektor Pekerjaan</option>

                                                    <option value="Pertanian, kehutanan dan perikanan" {{ ($customer->sektor_pekerjaan === 'Pertanian, kehutanan dan perikanan') ? 'selected' : '' }}>
                                                        Pertanian, kehutanan dan perikanan
                                                    </option>
                                                    <option value="Pertambangan dan penggalian" {{ ($customer->sektor_pekerjaan === 'Pertambangan dan penggalian') ? 'selected' : '' }}>
                                                        Pertambangan dan penggalian
                                                    </option>
                                                    <option value="Industri pengolahan" {{ ($customer->sektor_pekerjaan === 'Industri pengolahan') ? 'selected' : '' }}>
                                                        Industri pengolahan
                                                    </option>
                                                    <option value="Pengadaan listrik, gas, uap/air panas dan udara dingin" {{ ($customer->sektor_pekerjaan === 'Pengadaan listrik, gas, uap/air panas dan udara dingin') ? 'selected' : '' }}>
                                                        Pengadaan listrik, gas, uap/air panas dan udara dingin
                                                    </option>
                                                    <option value="Pengadaan air, pengelolaan sampah dan daur ulang, pembuangan dan pembersihan limbah dan sampah" {{ ($customer->sektor_pekerjaan === 'Pengadaan air, pengelolaan sampah dan daur ulang, pembuangan dan pembersihan limbah dan sampah') ? 'selected' : '' }}>
                                                        Pengadaan air, pengelolaan sampah dan daur ulang, pembuangan dan pembersihan limbah dan sampah
                                                    </option>
                                                    <option value="Konstruksi" {{ ($customer->sektor_pekerjaan === 'Konstruksi') ? 'selected' : '' }}>
                                                        Konstruksi
                                                    </option>
                                                    <option value="Perdagangan besar dan eceran, reparasi mobil dan sepeda motor" {{ ($customer->sektor_pekerjaan === 'Perdagangan besar dan eceran, reparasi mobil dan sepeda motor') ? 'selected' : '' }}>
                                                        Perdagangan besar dan eceran, reparasi mobil dan sepeda motor
                                                    </option>
                                                    <option value="Transportasi dan pergudangan" {{ ($customer->sektor_pekerjaan === 'Transportasi dan pergudangan') ? 'selected' : '' }}>
                                                        Transportasi dan pergudangan
                                                    </option>
                                                    <option value="Penyediaan akomodasi dan penyediaan makan minum" {{ ($customer->sektor_pekerjaan === 'Penyediaan akomodasi dan penyediaan makan minum') ? 'selected' : '' }}>
                                                        Penyediaan akomodasi dan penyediaan makan minum
                                                    </option>
                                                    <option value="Informasi dan komunikasi" {{ ($customer->sektor_pekerjaan === 'Informasi dan komunikasi') ? 'selected' : '' }}>
                                                        Informasi dan komunikasi
                                                    </option>
                                                    <option value="Jasa keuangan dan asuransi" {{ ($customer->sektor_pekerjaan === 'Jasa keuangan dan asuransi') ? 'selected' : '' }}>
                                                        Jasa keuangan dan asuransi
                                                    </option>
                                                    <option value="Real Estat" {{ ($customer->sektor_pekerjaan === 'Real Estat') ? 'selected' : '' }}>
                                                        Real Estat
                                                    </option>
                                                    <option value="Jasa profesional, ilmiah dan teknis" {{ ($customer->sektor_pekerjaan === 'Jasa profesional, ilmiah dan teknis') ? 'selected' : '' }}>
                                                        Jasa profesional, ilmiah dan teknis
                                                    </option>
                                                    <option value="Jasa persewaan dan sewa guna usaha tanpa hak opsi, ketenagakerjaan, agen perjalanan dan penunjang usaha lainnya" {{ ($customer->sektor_pekerjaan === 'Jasa persewaan dan sewa guna usaha tanpa hak opsi, ketenagakerjaan, agen perjalanan dan penunjang usaha lainnya') ? 'selected' : '' }}>
                                                        Jasa persewaan dan sewa guna usaha tanpa hak opsi, ketenagakerjaan, agen perjalanan dan penunjang usaha lainnya
                                                    </option>
                                                    <option value="Administrasi pemerintahan, pertahanan dan jaminan sosial wajib" {{ ($customer->sektor_pekerjaan === 'Administrasi pemerintahan, pertahanan dan jaminan sosial wajib') ? 'selected' : '' }}>
                                                        Administrasi pemerintahan, pertahanan dan jaminan sosial wajib
                                                    </option>
                                                    <option value="Jasa Pendidikan" {{ ($customer->sektor_pekerjaan === 'Jasa Pendidikan') ? 'selected' : '' }}>
                                                        Jasa Pendidikan
                                                    </option>
                                                    <option value="Jasa kesehatan manusia dan kegiatan sosial" {{ ($customer->sektor_pekerjaan === 'Jasa kesehatan manusia dan kegiatan sosial') ? 'selected' : '' }}>
                                                        Jasa kesehatan manusia dan kegiatan sosial
                                                    </option>
                                                    <option value="Kesenian, hiburan dan rekreasi" {{ ($customer->sektor_pekerjaan === 'Kesenian, hiburan dan rekreasi') ? 'selected' : '' }}>
                                                        Kesenian, hiburan dan rekreasi
                                                    </option>
                                                    <option value="Aktivitas jasa lainnya" {{ ($customer->sektor_pekerjaan === 'Aktivitas jasa lainnya') ? 'selected' : '' }}>
                                                        Aktivitas jasa lainnya
                                                    </option>
                                                    <option value="Jasa perorangan yang melayani rumah tangga" {{ ($customer->sektor_pekerjaan === 'Jasa perorangan yang melayani rumah tangga') ? 'selected' : '' }}>
                                                        Jasa perorangan yang melayani rumah tangga
                                                    </option>
                                                    <option value="Kegiatan badan internasional dan badan ekstra internasional lainnya" {{ ($customer->sektor_pekerjaan === 'Kegiatan badan internasional dan badan ekstra internasional lainnya') ? 'selected' : '' }}>
                                                        Kegiatan badan internasional dan badan ekstra internasional lainnya
                                                    </option>
                                                    <option value="Rumah tangga" {{ ($customer->sektor_pekerjaan === 'Rumah tangga') ? 'selected' : '' }}>
                                                        Rumah tangga
                                                    </option>
                                                    <option value="Bukan Lapangan Usaha Lainnya" {{ ($customer->sektor_pekerjaan === 'Bukan Lapangan Usaha Lainnya') ? 'selected' : '' }}>
                                                        Bukan Lapangan Usaha Lainnya
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4">
                                            <div class="mb-3">
                                                <label
                                                    for=""
                                                    class="text-semibold text-muted"
                                                >
                                                    Nama Perusahaan
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control editable"
                                                    name="nama_perusahaan"
                                                    value="{{ $customer->nama_perusahaan }}"
                                                    disabled
                                                />
                                            </div>
                                        </div>
                                        <div class="col-xxl-4">
                                            <div class="mb-3">
                                                <label
                                                    for=""
                                                    class="text-semibold text-muted"
                                                >
                                                    Alamat Perusahaan
                                                </label>
                                                <input
                                                    class="form-control editable"
                                                    name="alamat_perusahaan"
                                                    disabled
                                                    value="{{ $customer->alamat_perusahaan }}"
                                                />
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <hr class="my-2" />
                                <div class="col-xxl-12">
                                    <p class="fw-semibold text-muted fs-15">
                                        KONTAK DARURAT
                                    </p>
                                    <div class="row">
                                        <div class="col-xxl-4">
                                            <label
                                                for=""
                                                class="text-semibold text-muted"
                                            >
                                                Nama Kontak Darurat
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control editable"
                                                name="name_kontak_darurat"
                                                value="{{ $customer->name_kontak_darurat }}"
                                                disabled
                                            />
                                        </div>
                                        <div class="col-xxl-4">
                                            <label
                                                for=""
                                                class="text-semibold text-muted"
                                            >
                                                Nomor Kontak Darurat
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control editable"
                                                name="phone_kontak_darurat"
                                                value="{{ $customer->phone_kontak_darurat }}"
                                                disabled
                                            />
                                        </div>
                                        <div class="col-xxl-4">
                                            <label for="" class="text-semibold text-muted">Hubungan Status</label>
                                            <select class="form-select editable" name="hubungan_kontak_darurat" disabled>
                                                <option value="">Pilih Hubungan</option>
                                                <option value="Orang Tua" {{ ($customer->hubungan_kontak_darurat === 'Orang Tua') ? 'selected' : '' }}>Orang Tua</option>
                                                <option value="Pasangan (Suami/Istri)" {{ ($customer->hubungan_kontak_darurat === 'Pasangan (Suami/Istri)') ? 'selected' : '' }}>Pasangan (Suami/Istri)</option>
                                                <option value="Saudara" {{ ($customer->hubungan_kontak_darurat === 'Saudara') ? 'selected' : '' }}>Saudara</option>
                                                <option value="Teman" {{ ($customer->hubungan_kontak_darurat === 'Teman') ? 'selected' : '' }}>Teman</option>
                                                <option value="Lainnya" {{ ($customer->hubungan_kontak_darurat === 'Lainnya') ? 'selected' : '' }}>Lainnya</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-12">
                            {{-- FOTO KTP (ganti menjadi versi ini) --}}
                            <div class="card">
                                <div
                                    class="card-header d-flex justify-content-between align-items-center"
                                >
                                    <h5 class="card-title mb-0">Foto KTP</h5>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div id="ktpUploadWrap" class="position-relative" style="cursor: default;">
                                                <img
                                                    id="ktpPreview"
                                                    class="img-fluid w-100"
                                                    style="display:block;"
                                                    src="{{ $customer->path_ktp ? asset('storage/' . $customer->path_ktp) : asset('assets/images/no-image.png') }}"
                                                    alt="KTP"
                                                />

                                                {{-- overlay hover (default hidden) --}}
                                                <div
                                                    id="ktpOverlay"
                                                    class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-white d-none"
                                                    style="background: rgba(0,0,0,0.45);"
                                                >
                                                    <i class="ri-camera-line" style="font-size: 34px;"></i>
                                                    <div class="mt-2 fw-semibold">ganti foto ktp</div>
                                                </div>

                                                {{-- input file (default disabled via JS, dibuka saat mode edit) --}}
                                                <input
                                                    type="file"
                                                    id="ktpFileInput"
                                                    name="ktp_file"
                                                    accept="image/*"
                                                    class="d-none"
                                                />
                                            </div>
                                            <small id="ktpHint" class="text-muted d-none">Klik foto untuk memilih file.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div
                                    class="card-header d-flex justify-content-between align-items-center"
                                >
                                    <h5 class="card-title mb-0">Statistik</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div
                                                class="alert alert-primary alert-dismissible alert-label-icon rounded-label fade show"
                                                role="alert"
                                            >
                                                <i
                                                    class="ri-user-smile-line label-icon"
                                                ></i>
                                                <strong>Total Transaksi</strong>
                                                - {{ $totalTransaksi }}
                                                Transaksi
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div
                                                class="alert alert-success alert-dismissible alert-label-icon rounded-label fade show"
                                                role="alert"
                                            >
                                                <i
                                                    class="ri-user-smile-line label-icon"
                                                ></i>
                                                <strong>
                                                    Total Pinjaman Aktif
                                                </strong>
                                                - Rp.
                                                {{ number_format($totalPinjamanAktif, 0, ",", ".") }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @php
                                $kualitasTerbaru = $customer->kualitas;
                                $riwayatKualitas = $customer->customerKualitas ?? collect();
                                $kualitasLabel = $kualitasTerbaru?->kualitas ?? "Belum ada data";
                                $kualitasBadge = match ($kualitasTerbaru?->kualitas) {
                                    "Lancar" => "success",
                                    "Dalam Perhatian Khusus" => "warning",
                                    "Kurang Lancar" => "info",
                                    "Diragukan" => "primary",
                                    "Macet" => "danger",
                                    default => "secondary",
                                };
                            @endphp

                            <div class="card">
                                <div
                                    class="card-header d-flex justify-content-between align-items-center"
                                >
                                    <h5 class="card-title mb-0">
                                        Kualitas Customer
                                    </h5>
                                    <button
                                        class="btn btn-sm btn-primary"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#customerKualitasHistory"
                                        aria-expanded="false"
                                        aria-controls="customerKualitasHistory"
                                    >
                                        <i class="ri-history-line align-bottom"></i>
                                        Riwayat
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between gap-3">
                                        <div>
                                            <p class="text-muted mb-1">
                                                Kualitas terbaru
                                            </p>
                                            <span class="badge bg-{{ $kualitasBadge }} fs-12">
                                                {{ $kualitasLabel }}
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <p class="text-muted mb-1">
                                                Diperbarui
                                            </p>
                                            <span class="fw-semibold">
                                                {{ $kualitasTerbaru?->created_at?->format("d/m/Y H:i") ?? "-" }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-3 small text-muted">
                                        No. Transaksi:
                                        <span class="fw-semibold text-body">
                                            {{ $kualitasTerbaru?->loan?->no_sbg ?? "-" }}
                                        </span>
                                    </div>

                                    @hasanyrole("Superadmin|Admin")
                                        <div class="mt-3">
                                            <label
                                                for="customerKualitasSelect"
                                                class="form-label fw-semibold text-muted"
                                            >
                                                Ubah Kualitas
                                            </label>
                                            <div class="d-flex gap-2">
                                                <select
                                                    id="customerKualitasSelect"
                                                    class="form-select"
                                                >
                                                    @foreach (["Lancar", "Dalam Perhatian Khusus", "Kurang Lancar", "Diragukan", "Macet"] as $kualitasOption)
                                                        <option
                                                            value="{{ $kualitasOption }}"
                                                            {{ $kualitasTerbaru?->kualitas === $kualitasOption ? "selected" : "" }}
                                                        >
                                                            {{ $kualitasOption }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button
                                                    id="btn-update-kualitas"
                                                    class="btn btn-success flex-shrink-0"
                                                    type="button"
                                                    data-url="{{ route("customer.kualitas.update", $customer) }}"
                                                >
                                                    <i class="ri-save-line align-bottom"></i>
                                                    Update
                                                </button>
                                            </div>
                                        </div>
                                    @endhasanyrole

                                    <div class="collapse mt-3" id="customerKualitasHistory">
                                        @if ($riwayatKualitas->isEmpty())
                                            <div class="alert alert-info mb-0">
                                                Belum ada riwayat kualitas customer.
                                            </div>
                                        @else
                                            <div class="table-responsive">
                                                <table class="table table-sm table-nowrap align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Tanggal</th>
                                                            <th>Kualitas</th>
                                                            <th>No. Transaksi</th>
                                                            <th>Diubah Oleh</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($riwayatKualitas as $riwayat)
                                                            @php
                                                                $riwayatBadge = match ($riwayat->kualitas) {
                                                                    "Lancar" => "success",
                                                                    "Dalam Perhatian Khusus" => "warning",
                                                                    "Kurang Lancar" => "info",
                                                                    "Diragukan" => "primary",
                                                                    "Macet" => "danger",
                                                                    default => "secondary",
                                                                };
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    {{ $riwayat->created_at?->format("d/m/Y H:i") ?? "-" }}
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-{{ $riwayatBadge }}">
                                                                        {{ $riwayat->kualitas ?? "-" }}
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    {{ $riwayat->loan?->no_sbg ?? "-" }}
                                                                </td>
                                                                <td>
                                                                    {{ $riwayat->rewritenBy?->name ?? "Sistem" }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div
                            class="card-header d-flex justify-content-between align-items-center"
                        >
                            <h5 class="card-title mb-0">
                                Informasi Riwayat Transaksi
                            </h5>
                            @can('create_data_transactions')
                                <a
                                    href="{{ route('transaksi.create', ['customer_id' => $customer->id]) }}"
                                    id="btn-tambah-transaksi"
                                    class="btn btn-primary js-show-loading"
                                >
                                    <i class="ri-add-line"></i>
                                    Tambah Transaksi
                                </a>
                            @endcan
                        </div>
                        <div class="card-body">
                            @php
                                $currentSort = request("sort", "invoice_date");
                                $currentDirection = request("direction", "desc");
                                $directionFor = function (string $sortKey) use ($currentSort, $currentDirection): string {
                                    if ($currentSort !== $sortKey) {
                                        return "asc";
                                    }

                                    return $currentDirection === "asc" ? "desc" : "asc";
                                };

                                $sortUrl = function (string $sortKey) use ($directionFor): string {
                                    return request()->fullUrlWithQuery([
                                        "sort" => $sortKey,
                                        "direction" => $directionFor($sortKey),
                                        "page" => 1,
                                    ]);
                                };
                            @endphp

                            @if ($loans->count() === 0)
                                <div class="alert alert-info mb-0">
                                    Belum ada transaksi
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table
                                        class="table table-nowrap align-middle mb-0"
                                        style="width: 100%"
                                    >
                                        <thead>
                                            <tr>
                                                <th
                                                    scope="col"
                                                    style="width: 10px"
                                                >
                                                    No
                                                </th>
                                                <th scope="col">
                                                    <a
                                                        class="js-show-loading text-decoration-none text-reset"
                                                        href="{{ $sortUrl("tanggal_pinjaman") }}"
                                                    >
                                                        Tanggal
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    No. Transaksi
                                                </th>
                                                <th scope="col">Barang</th>
                                                <th scope="col">
                                                    <a
                                                        class="js-show-loading text-decoration-none text-reset"
                                                        href="{{ $sortUrl("total_pinjaman") }}"
                                                    >
                                                        Total Pinjaman
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a
                                                        class="js-show-loading text-decoration-none text-reset"
                                                        href="{{ $sortUrl("status") }}"
                                                    >
                                                        Status
                                                    </a>
                                                </th>
                                                <th scope="col">Jatuh Tempo</th>
                                                <th scope="col">Tanggal Lelang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($loans as $loan)
                                                @php
                                                    $pawnItem = $loan?->pawnItem;
                                                    $item = $pawnItem?->item;
                                                    $gold = $pawnItem?->goldItem;
                                                    $vehicle = $pawnItem?->vehicleItem;
                                                    $brandName = $item?->brand?->name ? ucwords($item->brand->name) : null;
                                                    $barang = $item
                                                    ? trim(($brandName ? $brandName . " " : "") . $item->name)
                                                    : ($gold
                                                        ? $gold->name
                                                        : ($vehicle
                                                            ? trim(($vehicle->brand ? $vehicle->brand . " " : "") . $vehicle->name)
                                                            : "-"));

                                                    $status = $loan->status ?? "-";
                                                    $statusColor = match ($status) {
                                                        "aktif" => "success",
                                                        "terjual di lelang" => "primary",
                                                        "pending" => "warning",
                                                        "diperpanjang" => "info",
                                                        "gagal pelunasan" => "danger",
                                                        "lunas" => "secondary",
                                                        "ditolak" => "danger",
                                                        "hapus buku" => "danger",
                                                        default => "secondary",
                                                    };
                                                    $today = \Carbon\Carbon::today();
                                                    $dueDate = $loan->jatuh_tempo ? \Carbon\Carbon::parse($loan->jatuh_tempo)->startOfDay() : null;
                                                    $auctionDate = $loan->tanggal_lelang ? \Carbon\Carbon::parse($loan->tanggal_lelang)->startOfDay() : null;
                                                    $lateDays = $dueDate && $dueDate->lt($today)
                                                        ? $dueDate->diffInDays($today)
                                                        : null;
                                                    $auctionGapDays = $dueDate && $auctionDate
                                                        ? $dueDate->diffInDays($auctionDate, false)
                                                        : null;
                                                    $isDueReached = $dueDate && $dueDate->lte($today);
                                                    $isAuctionReached = $auctionDate && $auctionDate->lte($today);
                                                @endphp

                                                <tr>
                                                    <td>
                                                        {{ ($loans->firstItem() ?? 0) + $loop->index }}
                                                    </td>
                                                    <td>
                                                        {{ $loan->tanggal_pinjaman?->format("d/m/Y") ?? "-" }}
                                                    </td>
                                                    <td class="fw-semibold">
                                                        <a
                                                            class="js-show-loading text-decoration-none"
                                                            href="{{ route("transaction.show", ["sbg" => str_replace("/", "-", $loan->no_sbg), "customer_id" => $customer->id]) }}"
                                                        >
                                                            {{ $loan->no_sbg }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $barang }}</td>
                                                    <td>
                                                        Rp.
                                                        {{ number_format((float) $loan->total_awal_pinjaman, 2, ",", ".") }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $statusColor }}"
                                                        >
                                                            {{ ucfirst($status) }}
                                                        </span>

                                                        @if ($status === "ditolak")
                                                            @php
                                                                $rejectedApproval = $loan->latestRejectedApproval;
                                                                $rejectReason = $rejectedApproval?->rejection_reason ?: $rejectedApproval?->notes;
                                                                $customerIsActive = $customer->approval_status === "approved";
                                                            @endphp

                                                            @if ($rejectReason)
                                                                <div class="small text-danger mt-1">
                                                                    Alasan: {{ $rejectReason }}
                                                                </div>
                                                            @endif

                                                            @if ($customerIsActive)
                                                                <a
                                                                    class="btn btn-sm btn-outline-primary mt-2 js-show-loading"
                                                                    href="{{ route("transaksi.create", ["customer_id" => $customer->id, "sbg" => $loan->no_sbg, "revision" => 1]) }}"
                                                                >
                                                                    Revisi
                                                                </a>
                                                            @else
                                                                <div class="alert alert-warning py-2 px-3 mt-2 mb-0 small">
                                                                    Tidak bisa revisi karena status customer belum aktif.
                                                                </div>
                                                            @endif
                                                        @elseif ($status !== "-")
                                                            <div class="small text-muted mt-1">
                                                                Revisi hanya tersedia untuk pinjaman yang ditolak.
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="{{ $isDueReached ? "text-danger fw-semibold" : "" }}">
                                                            {{ $dueDate?->format("d/m/Y") ?? "-" }}
                                                        </div>
                                                        <div class="small text-muted">
                                                            @if ($lateDays)
                                                                Tenor {{ $loan->loan_period_days ?? "-" }} hari (H-{{ $lateDays }} telat membayar)
                                                            @elseif ($dueDate && $dueDate->isSameDay($today))
                                                                Jatuh tempo hari ini
                                                            @else
                                                                Tenor {{ $loan->loan_period_days ?? "-" }} hari
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="{{ $isAuctionReached ? "text-danger fw-semibold" : "" }}">
                                                            {{ $auctionDate?->format("d/m/Y") ?? "-" }}
                                                        </div>
                                                        @if (! is_null($auctionGapDays))
                                                            <div class="small text-muted">
                                                                {{ abs($auctionGapDays) }} hari
                                                                {{ $auctionGapDays >= 0 ? "setelah" : "sebelum" }}
                                                                JT
                                                            </div>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    {{ $loans->onEachSide(1)->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>

    {{--
        <div id="pageLoadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none" style="z-index: 1055; background: rgba(255,255,255,0.6);">
        <div class="position-absolute top-50 start-50 translate-middle">
        <div class="spinner-border text-primary" role="status" aria-label="Loading"></div>
        </div>
        </div>
    --}}
@endsection

@push("script")
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <!-- prismjs plugin -->
    <script src="assets/libs/prismjs/prism.js"></script>

    <!-- Lord Icon -->
    <script src="https://cdn.lordicon.com/libs/mssddfmo/lord-icon-2.1.0.js"></script>

    <!-- Modal Js -->
    <script src="assets/js/pages/modal.init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function () {
            const btnEdit   = document.getElementById('btn-edit');
            const btnCancel = document.getElementById('btn-cancel');
            const btnSave   = document.getElementById('btn-save');

            const wrap   = document.getElementById('ktpUploadWrap');
            const overlay= document.getElementById('ktpOverlay');
            const input  = document.getElementById('ktpFileInput');
            const preview= document.getElementById('ktpPreview');
            const hint   = document.getElementById('ktpHint');

            if (!wrap || !overlay || !input || !preview) return;

            let ktpEnabled = false;
            let selectedFile = null;

            function enableKtpUpload() {
                ktpEnabled = true;
                wrap.style.cursor = 'pointer';
                if (hint) hint.classList.remove('d-none');
            }

            function disableKtpUpload() {
                ktpEnabled = false;
                wrap.style.cursor = 'default';
                overlay.classList.add('d-none');
                if (hint) hint.classList.add('d-none');
                input.value = '';
                selectedFile = null;
            }

            wrap.addEventListener('mouseenter', () => {
                if (!ktpEnabled) return;
                overlay.classList.remove('d-none');
            });

            wrap.addEventListener('mouseleave', () => {
                overlay.classList.add('d-none');
            });

            wrap.addEventListener('click', () => {
                if (!ktpEnabled) return;
                input.click();
            });

            input.addEventListener('change', () => {
                const file = input.files && input.files[0] ? input.files[0] : null;
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'File harus berupa gambar.' });
                    input.value = '';
                    return;
                }

                selectedFile = file;

                const url = URL.createObjectURL(file);
                preview.src = url;
            });

            if (btnEdit)   btnEdit.addEventListener('click', enableKtpUpload);
            if (btnCancel) btnCancel.addEventListener('click', disableKtpUpload);

            if (btnSave) {
                btnSave.addEventListener('click', () => {
                });
            }

            window.__ktpUpload = {
                getFile: () => selectedFile,
                reset: disableKtpUpload
            };
        })();
    </script>

    <script>
        let originalValues = {};
        const customerId = '{{ $customer->id }}';

        $('#btn-update-kualitas').on('click', function () {
            const button = $(this);
            const kualitas = $('#customerKualitasSelect').val();

            Swal.fire({
                icon: 'question',
                title: 'Update kualitas customer?',
                text: 'Semua transaksi customer ini akan ditandai sudah rewrite kualitas.',
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: button.data('url'),
                    method: 'POST',
                    data: { kualitas: kualitas },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    beforeSend: function () {
                        button.prop('disabled', true);
                        Swal.fire({
                            title: 'Menyimpan...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading(),
                        });
                    },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false,
                        }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        let errorMessage = 'Terjadi kesalahan saat mengubah kualitas customer';
                        if (xhr.responseJSON && xhr.responseJSON.message) errorMessage = xhr.responseJSON.message;
                        if (xhr.responseJSON && xhr.responseJSON.errors) errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');

                        Swal.fire({ icon: 'error', title: 'Gagal', text: errorMessage });
                    },
                    complete: function () {
                        button.prop('disabled', false);
                    },
                });
            });
        });

        $('#btn-edit').on('click', function () {
            $('.editable').each(function () {
                originalValues[$(this).attr('name')] = $(this).val();
            });

            $('.editable').prop('disabled', false);

            $('#btn-edit').addClass('d-none');
            $('#btn-save, #btn-cancel').removeClass('d-none');
        });

        $('#btn-cancel').on('click', function () {
            $('.editable').each(function () {
                let name = $(this).attr('name');
                if (originalValues[name] !== undefined) {
                    $(this).val(originalValues[name]);
                }
            });

            $('.editable').prop('disabled', true);

            $('#btn-save, #btn-cancel').addClass('d-none');
            $('#btn-edit').removeClass('d-none');
        });

        $('#btn-save').on('click', function () {
            const formData = new FormData();

            $('.editable').each(function () {
                const name = $(this).attr('name');
                if (name) formData.append(name, $(this).val());
            });

            const sameAs = document.getElementById('sameAsKtp');
            if (sameAs) formData.set('same_as_ktp', sameAs.checked ? '1' : '0');

            const ktpFile = window.__ktpUpload?.getFile?.();
            if (ktpFile) formData.append('ktp_file', ktpFile);

            $.ajax({
                url: '/customer/' + customerId,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content',
                    ),
                },
                beforeSend: function() {
                    formData.append('_method', 'PUT');
                    Swal.fire({
                        title: 'Menyimpan...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        $('.editable').each(function () {
                            const name = $(this).attr('name');
                            if (name) originalValues[name] = $(this).val();
                        });

                        $('.editable').prop('disabled', true);
                        $('#btn-save, #btn-cancel').addClass('d-none');
                        $('#btn-edit').removeClass('d-none');

                        if (window.__ktpUpload?.reset) window.__ktpUpload.reset();
                    });
                },
                error: function (xhr) {
                    let errorMessage = 'Terjadi kesalahan saat menyimpan data';
                    if (xhr.responseJSON && xhr.responseJSON.message) errorMessage = xhr.responseJSON.message;
                    if (xhr.responseJSON && xhr.responseJSON.errors) errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');

                    Swal.fire({ icon: 'error', title: 'Gagal', text: errorMessage });
                }
            });
        });
    </script>

    <script>
        const pageLoadingOverlay =
            document.getElementById('pageLoadingOverlay');
        const showPageLoading = () => {
            if (pageLoadingOverlay)
                pageLoadingOverlay.classList.remove('d-none');
        };

        document.querySelectorAll('.js-show-loading').forEach((el) => {
            el.addEventListener('click', showPageLoading);
        });

        document.addEventListener('click', (event) => {
            if (event.target.closest('.pagination a')) {
                showPageLoading();
            }
        });

        window.addEventListener('beforeunload', showPageLoading);
    </script>

    <script>
        const branchStatus = '{{ $branchStatus }}';

        document.addEventListener('DOMContentLoaded', function () {
            const btnTambahTransaksi = document.getElementById(
                'btn-tambah-transaksi',
            );

            if (btnTambahTransaksi) {
                btnTambahTransaksi.addEventListener('click', function (e) {
                    if (branchStatus === 'close') {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kasir Sedang Tutup',
                            text: 'Buka kasir untuk melanjutkan transaksi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK',
                        });
                    }
                });
            }
        });
    </script>

    <script>
        (function () {
            function resetSelect(sel, placeholder) {
                sel.innerHTML = '';
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = placeholder;
                sel.appendChild(opt);
            }

            async function loadOptions(url, params, targetSelect, placeholder) {
                resetSelect(targetSelect, placeholder);
                const qs = new URLSearchParams(params).toString();
                const res = await fetch(url + '?' + qs, {
                    headers: { Accept: 'application/json' },
                });
                const data = await res.json();

                data.forEach((row) => {
                    const opt = document.createElement('option');
                    opt.value = row.id;
                    opt.textContent = row.name;
                    targetSelect.appendChild(opt);
                });
            }

            // ===== KTP =====
            const ktpProvince = document.getElementById('ktp_province');
            const ktpCity = document.getElementById('ktp_city');
            const ktpSub = document.getElementById('ktp_subdistrict');
            const ktpVillage = document.getElementById('ktp_village');

            if (ktpProvince && ktpCity && ktpSub && ktpVillage) {
                ktpProvince.addEventListener('change', async function () {
                    const provinceId = this.value;
                    resetSelect(ktpCity, 'Pilih Kota');
                    resetSelect(ktpSub, 'Pilih Kecamatan');
                    resetSelect(ktpVillage, 'Pilih Desa');
                    if (!provinceId) return;

                    await loadOptions(
                        '{{ route("locations.cities") }}',
                        { province_id: provinceId },
                        ktpCity,
                        'Pilih Kota',
                    );
                });

                ktpCity.addEventListener('change', async function () {
                    const cityId = this.value;
                    resetSelect(ktpSub, 'Pilih Kecamatan');
                    resetSelect(ktpVillage, 'Pilih Desa');
                    if (!cityId) return;

                    await loadOptions(
                        '{{ route("locations.subdistricts") }}',
                        { city_id: cityId },
                        ktpSub,
                        'Pilih Kecamatan',
                    );
                });

                ktpSub.addEventListener('change', async function () {
                    const subId = this.value;
                    resetSelect(ktpVillage, 'Pilih Desa');
                    if (!subId) return;

                    await loadOptions(
                        '{{ route("locations.villages") }}',
                        { subdistrict_id: subId },
                        ktpVillage,
                        'Pilih Desa',
                    );
                });
            }

            // ===== Domisili =====
            const domProvince = document.getElementById('dom_province');
            const domCity = document.getElementById('dom_city');
            const domSub = document.getElementById('dom_subdistrict');
            const domVillage = document.getElementById('dom_village');

            if (domProvince && domCity && domSub && domVillage) {
                domProvince.addEventListener('change', async function () {
                    const provinceId = this.value;

                    resetSelect(domCity, 'Pilih Kota');
                    resetSelect(domSub, 'Pilih Kecamatan');
                    resetSelect(domVillage, 'Pilih Desa');

                    if (!provinceId) return;

                    await loadOptions(
                        '{{ route("locations.cities") }}',
                        { province_id: provinceId },
                        domCity,
                        'Pilih Kota',
                    );
                });

                domCity.addEventListener('change', async function () {
                    const cityId = this.value;

                    resetSelect(domSub, 'Pilih Kecamatan');
                    resetSelect(domVillage, 'Pilih Desa');

                    if (!cityId) return;

                    await loadOptions(
                        '{{ route("locations.subdistricts") }}',
                        { city_id: cityId },
                        domSub,
                        'Pilih Kecamatan',
                    );
                });

                domSub.addEventListener('change', async function () {
                    const subId = this.value;

                    resetSelect(domVillage, 'Pilih Desa');

                    if (!subId) return;

        await loadOptions("{{ route('locations.villages') }}", { subdistrict_id: subId }, domVillage, 'Pilih Desa');
        });
    }
    })();
</script>

{{-- JS CUSTOM Jabatan --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectEl = document.getElementById('jabatanSelect');
        const wrapEl   = document.getElementById('jabatanCustomWrap');
        const inputEl  = document.getElementById('jabatanCustomInput');
        const backEl   = document.getElementById('jabatanBackToSelect');

        if (!selectEl || !wrapEl || !inputEl || !backEl) return;

        const initialSelectValue = selectEl.value;

        function syncBackLinkVisibility() {
            if (inputEl.disabled) backEl.classList.add('d-none');
            else backEl.classList.remove('d-none');
        }

        function showCustomInput(clearIfLainnya = true) {
            selectEl.classList.add('d-none');
            wrapEl.classList.remove('d-none');

            if (clearIfLainnya && selectEl.value === 'Lainnya') inputEl.value = '';

            if (!inputEl.disabled) inputEl.focus();

            syncBackLinkVisibility();
        }

        function showSelect() {
            wrapEl.classList.add('d-none');
            selectEl.classList.remove('d-none');

            inputEl.value = '';
            selectEl.value = initialSelectValue;

            syncBackLinkVisibility();
        }

        selectEl.addEventListener('change', function () {
            if (selectEl.value === 'Lainnya') showCustomInput(true);
        });

        backEl.addEventListener('click', function () {
            if (inputEl.disabled) return;
            showSelect();
        });

        const known = new Set(['', 'Staff', 'Karyawan', 'Supervisor', 'Manager', 'Direktur', 'Lainnya']);
        const dbValue = @json($customer->jabatan ?? '');

        if (dbValue && !known.has(dbValue)) {
            selectEl.value = 'Lainnya';
            inputEl.value = dbValue;
            showCustomInput(false);
        } else {
            if (selectEl.value === 'Lainnya') showCustomInput(false);
            else syncBackLinkVisibility();
        }

        let lastDisabled = inputEl.disabled;
        setInterval(() => {
            if (inputEl.disabled !== lastDisabled) {
                lastDisabled = inputEl.disabled;
                syncBackLinkVisibility();
            }
        }, 150);

        const approvalStatus = @json($customer->approval_status);
        const branchStatus = @json($branchStatus);
        const btnTambahTransaksi = document.getElementById('btn-tambah-transaksi');

        function showApprovalBlockedAlert() {
            Swal.fire({
                icon: 'warning',
                title: 'Ditolak',
                text: 'Setujui perubahan data untuk melanjutkan transaksi.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
            });
        }

        if (btnTambahTransaksi) {
            btnTambahTransaksi.addEventListener('click', function (e) {
                if (approvalStatus === 'pending' || approvalStatus === 'rejected') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    showApprovalBlockedAlert();
                    return false;
                }

                if (branchStatus === 'close') {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    Swal.fire({
                        icon: 'warning',
                        title: 'Kasir Sedang Tutup',
                        text: 'Buka kasir untuk melanjutkan transaksi.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                    });

                    return false;
                }
            });
        }
    });
</script>

<script>
(function () {
    const same = document.getElementById('sameAsKtp');

    const ktp = {
        prov: document.getElementById('ktp_province'),
        city: document.getElementById('ktp_city'),
        sub:  document.getElementById('ktp_subdistrict'),
        vil:  document.getElementById('ktp_village'),
        house: document.querySelector('[name="address_ktp_house_number"]'),
        postal: document.querySelector('[name="address_ktp_postal_code"]'),
    };

    const dom = {
        prov: document.getElementById('dom_province'),
        city: document.getElementById('dom_city'),
        sub:  document.getElementById('dom_subdistrict'),
        vil:  document.getElementById('dom_village'),
        house: document.querySelector('[name="address_domisili_house_number"]'),
        postal: document.querySelector('[name="address_domisili_postal_code"]'),
    };

    if (!same || !ktp.prov || !dom.prov) return;

    function setDisabledDomisili(disabled) {
        [dom.prov, dom.city, dom.sub, dom.vil, dom.house, dom.postal].forEach(el => {
            if (!el) return;
            el.disabled = disabled ? true : false;
        });
    }

    function setSelectValue(selectEl, value) {
        if (!selectEl) return;
        selectEl.value = value || '';
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
    }

    async function loadOptions(url, params, targetSelect, placeholder) {
        targetSelect.innerHTML = '';
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = placeholder;
        targetSelect.appendChild(opt);

        const qs = new URLSearchParams(params).toString();
        const res = await fetch(url + '?' + qs, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();

        data.forEach(row => {
            const o = document.createElement('option');
            o.value = row.id;
            o.textContent = row.name;
            targetSelect.appendChild(o);
        });
    }

    async function copyKtpToDomisili() {
        // province
        setSelectValue(dom.prov, ktp.prov.value);
        if (ktp.prov.value) {
            await loadOptions("{{ route('locations.cities') }}", { province_id: ktp.prov.value }, dom.city, 'Pilih Kota');
        }
        // city
        setSelectValue(dom.city, ktp.city.value);
        if (ktp.city.value) {
            await loadOptions("{{ route('locations.subdistricts') }}", { city_id: ktp.city.value }, dom.sub, 'Pilih Kecamatan');
        }
        // subdistrict
        setSelectValue(dom.sub, ktp.sub.value);
        if (ktp.sub.value) {
            await loadOptions("{{ route('locations.villages') }}", { subdistrict_id: ktp.sub.value }, dom.vil, 'Pilih Desa');
        }
        // village
        setSelectValue(dom.vil, ktp.vil.value);

        if (dom.house) dom.house.value = ktp.house ? (ktp.house.value || '') : '';
        if (dom.postal) dom.postal.value = ktp.postal ? (ktp.postal.value || '') : '';
    }

    function ktpFilled() {
        // minimal check: prov+city+sub+vil terisi
        return !!(ktp.prov?.value && ktp.city?.value && ktp.sub?.value && ktp.vil?.value);
    }

    same.addEventListener('change', async function () {
        if (!this.checked) {
            setDisabledDomisili(false);
            return;
        }

        if (!ktpFilled()) {
            this.checked = false;
            return;
        }

        await copyKtpToDomisili();
        setDisabledDomisili(true);
    });

    // saat masuk edit mode: checkbox ikut enabled/disabled oleh .editable
    // paksa domisili lock jika checkbox already checked
    document.getElementById('btn-edit')?.addEventListener('click', async () => {
        if (same.checked) {
            await copyKtpToDomisili();
            setDisabledDomisili(true);
        }
    });

    document.getElementById('btn-cancel')?.addEventListener('click', () => {
        setDisabledDomisili(true); // kembali ke view mode (semua disabled)
    });
})();
</script>
@endpush
