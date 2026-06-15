@extends("template.index")

@section("title")
    Gapala | Detail Approval Edit Customer
@endsection

@push("css")
    <style>
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .approval-summary-card {
            border: 1px solid #e9ebec;
            border-radius: 12px;
            background: #fff;
        }

        .compare-card {
            border: 1px solid #e9ebec;
            border-radius: 12px;
            background: #fff;
            height: 100%;
        }

        .compare-card .card-header {
            border-bottom: 1px solid #e9ebec;
            background-color: #f8f9fa;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .field-row {
            padding: 10px 0;
            border-bottom: 1px dashed #eef0f2;
        }

        .field-row:last-child {
            border-bottom: none;
        }

        .field-label {
            font-size: 12px;
            font-weight: 600;
            color: #878a99;
            margin-bottom: 4px;
        }

        .field-value {
            font-size: 14px;
            color: #212529;
            word-break: break-word;
        }

        .changed-old {
            background-color: #fff5f5;
            border-left: 4px solid #dc3545;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .changed-new {
            background-color: #f0fff4;
            border-left: 4px solid #198754;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .unchanged-box {
            background-color: #f8f9fa;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #495057;
            margin-bottom: 16px;
        }

        .ktp-preview {
            width: 100%;
            max-height: 320px;
            object-fit: contain;
            border: 1px solid #e9ebec;
            border-radius: 12px;
            background: #f8f9fa;
            padding: 8px;
        }

        .diff-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            background-color: #0d6efd;
            padding: 3px 8px;
            border-radius: 999px;
            margin-left: 8px;
        }

        .info-mini {
            font-size: 12px;
            color: #878a99;
        }

        .sticky-action {
            position: sticky;
            top: 90px;
        }
    </style>
@endpush

@section("main")
    @php
        $oldCustomer = [
            'name' => $customer->name,
            'nik' => $customer->nik,
            'tanggal_lahir' => $customer->tanggal_lahir ? $customer->tanggal_lahir->format('Y-m-d') : null,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'pekerjaan' => $customer->pekerjaan,
            'penghasilan' => $customer->penghasilan,
            'jenis_kelamin' => $customer->jenis_kelamin,
            'tujuan_gadai' => $customer->tujuan_gadai,
            'sumber_penghasilan' => $customer->sumber_penghasilan,
            'jabatan' => $customer->jabatan,
            'sektor_pekerjaan' => $customer->sektor_pekerjaan,
            'nama_perusahaan' => $customer->nama_perusahaan,
            'alamat_perusahaan' => $customer->alamat_perusahaan,
            'kualitas' => $customer->kualitas?->kualitas,
            'name_kontak_darurat' => $customer->name_kontak_darurat,
            'phone_kontak_darurat' => $customer->phone_kontak_darurat,
            'hubungan_kontak_darurat' => $customer->hubungan_kontak_darurat,
        ];

        $newCustomer = [
            'name' => data_get($pendingCustomer, 'name', $customer->name),
            'nik' => data_get($pendingCustomer, 'nik', $customer->nik),
            'tanggal_lahir' => data_get($pendingCustomer, 'tanggal_lahir', $customer->tanggal_lahir ? $customer->tanggal_lahir->format('Y-m-d') : null),
            'phone' => data_get($pendingCustomer, 'phone', $customer->phone),
            'email' => data_get($pendingCustomer, 'email', $customer->email),
            'pekerjaan' => data_get($pendingCustomer, 'pekerjaan', $customer->pekerjaan),
            'penghasilan' => data_get($pendingCustomer, 'penghasilan', $customer->penghasilan),
            'jenis_kelamin' => data_get($pendingCustomer, 'jenis_kelamin', $customer->jenis_kelamin),
            'tujuan_gadai' => data_get($pendingCustomer, 'tujuan_gadai', $customer->tujuan_gadai),
            'sumber_penghasilan' => data_get($pendingCustomer, 'sumber_penghasilan', $customer->sumber_penghasilan),
            'jabatan' => data_get($pendingCustomer, 'jabatan', $customer->jabatan),
            'sektor_pekerjaan' => data_get($pendingCustomer, 'sektor_pekerjaan', $customer->sektor_pekerjaan),
            'nama_perusahaan' => data_get($pendingCustomer, 'nama_perusahaan', $customer->nama_perusahaan),
            'alamat_perusahaan' => data_get($pendingCustomer, 'alamat_perusahaan', $customer->alamat_perusahaan),
            'kualitas' => data_get($pendingCustomer, 'kualitas', $customer->kualitas?->kualitas),
            'name_kontak_darurat' => data_get($pendingCustomer, 'name_kontak_darurat', $customer->name_kontak_darurat),
            'phone_kontak_darurat' => data_get($pendingCustomer, 'phone_kontak_darurat', $customer->phone_kontak_darurat),
            'hubungan_kontak_darurat' => data_get($pendingCustomer, 'hubungan_kontak_darurat', $customer->hubungan_kontak_darurat),
        ];

        $oldAddressKtp = [
            'province_id' => optional($customer->addressKtp)->province_id,
            'city_id' => optional($customer->addressKtp)->city_id,
            'subdistrict_id' => optional($customer->addressKtp)->subdistrict_id,
            'village_id' => optional($customer->addressKtp)->village_id,
            'nomer_rumah' => optional($customer->addressKtp)->nomer_rumah,
            'postal_code' => optional($customer->addressKtp)->postal_code,
        ];

        $oldAddressDomisili = [
            'province_id' => optional($customer->addressDomisili)->province_id,
            'city_id' => optional($customer->addressDomisili)->city_id,
            'subdistrict_id' => optional($customer->addressDomisili)->subdistrict_id,
            'village_id' => optional($customer->addressDomisili)->village_id,
            'nomer_rumah' => optional($customer->addressDomisili)->nomer_rumah,
            'postal_code' => optional($customer->addressDomisili)->postal_code,
        ];

        $newAddressKtp = [
            'province_id' => data_get($pendingAddressKtp, 'province_id', optional($customer->addressKtp)->province_id),
            'city_id' => data_get($pendingAddressKtp, 'city_id', optional($customer->addressKtp)->city_id),
            'subdistrict_id' => data_get($pendingAddressKtp, 'subdistrict_id', optional($customer->addressKtp)->subdistrict_id),
            'village_id' => data_get($pendingAddressKtp, 'village_id', optional($customer->addressKtp)->village_id),
            'nomer_rumah' => data_get($pendingAddressKtp, 'nomer_rumah', optional($customer->addressKtp)->nomer_rumah),
            'postal_code' => data_get($pendingAddressKtp, 'postal_code', optional($customer->addressKtp)->postal_code),
        ];

        $newAddressDomisili = [
            'province_id' => data_get($pendingAddressDomisili, 'province_id', optional($customer->addressDomisili)->province_id),
            'city_id' => data_get($pendingAddressDomisili, 'city_id', optional($customer->addressDomisili)->city_id),
            'subdistrict_id' => data_get($pendingAddressDomisili, 'subdistrict_id', optional($customer->addressDomisili)->subdistrict_id),
            'village_id' => data_get($pendingAddressDomisili, 'village_id', optional($customer->addressDomisili)->village_id),
            'nomer_rumah' => data_get($pendingAddressDomisili, 'nomer_rumah', optional($customer->addressDomisili)->nomer_rumah),
            'postal_code' => data_get($pendingAddressDomisili, 'postal_code', optional($customer->addressDomisili)->postal_code),
        ];

        $findName = function ($collection, $id) {
            if (!$id) return '-';
            $row = collect($collection)->firstWhere('id', (int) $id);
            return $row->name ?? $id;
        };

        $renderValue = function ($value) {
            return filled($value) ? $value : '-';
        };

        $kualitasMeta = [
            'Macet' => [
                'badge' => 'danger',
                'description' => 'Terparah',
            ],
            'Diragukan' => [
                'badge' => 'warning',
                'description' => 'Sangat berisiko',
            ],
            'Kurang Lancar' => [
                'badge' => 'info',
                'description' => 'Bermasalah',
            ],
            'Dalam Perhatian Khusus' => [
                'badge' => 'primary',
                'description' => 'Perlu dipantau',
            ],
            'Lancar' => [
                'badge' => 'success',
                'description' => 'Terbaik / lancar',
            ],
        ];

        $renderFieldValue = function ($key, $value) use ($renderValue, $kualitasMeta) {
            if ($key !== 'kualitas') {
                return new \Illuminate\Support\HtmlString(e($renderValue($value)));
            }

            $label = filled($value) ? (string) $value : '-';
            $meta = $kualitasMeta[$label] ?? [
                'badge' => 'secondary',
                'description' => 'Belum ada keterangan',
            ];

            return new \Illuminate\Support\HtmlString(
                '<span class="badge bg-' . e($meta['badge']) . '">' . e($label) . '</span>' .
                '<div class="info-mini mt-1">Keterangan: ' . e($meta['description']) . '</div>'
            );
        };

        $isChanged = function ($old, $new) {
            return (string) ($old ?? '') !== (string) ($new ?? '');
        };

        $fields = [
            'name' => 'Nama Lengkap',
            'nik' => 'NIK',
            'tanggal_lahir' => 'Tanggal Lahir',
            'phone' => 'No. Telp',
            'email' => 'Email',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tujuan_gadai' => 'Tujuan Gadai',
            'pekerjaan' => 'Pekerjaan',
            'jabatan' => 'Jabatan',
            'sektor_pekerjaan' => 'Sektor Pekerjaan',
            'nama_perusahaan' => 'Nama Perusahaan',
            'alamat_perusahaan' => 'Alamat Perusahaan',
            'sumber_penghasilan' => 'Sumber Penghasilan',
            'penghasilan' => 'Penghasilan',
            'kualitas' => 'Kualitas',
            'name_kontak_darurat' => 'Nama Kontak Darurat',
            'phone_kontak_darurat' => 'No. Kontak Darurat',
            'hubungan_kontak_darurat' => 'Hubungan Kontak Darurat',
        ];
    @endphp

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Detail Approval Edit Customer</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('customer-approval.index') }}">Approval Customer</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Detail Approval
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="row mb-4">
                <div class="col-lg-9">
                    <div class="card approval-summary-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                                        <h4 class="mb-0">{{ data_get($pendingCustomer, 'name', $customer->name) }}</h4>

                                        <span class="status-badge status-{{ $customer->approval_status }}">
                                            @switch($customer->approval_status)
                                                @case("pending")
                                                    Pending
                                                    @break
                                                @case("approved")
                                                    Disetujui
                                                    @break
                                                @case("rejected")
                                                    Ditolak
                                                    @break
                                                @default
                                                    {{ ucfirst($customer->approval_status) }}
                                            @endswitch
                                        </span>
                                    </div>

                                    <div class="row g-3 mt-1">
                                        <div class="col-md-3">
                                            <div class="info-mini">CIF</div>
                                            <div class="fw-semibold">{{ $customer->cif ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-mini">Tanggal Pengajuan</div>
                                            <div class="fw-semibold">
                                                {{ $customer->updated_at ? $customer->updated_at->format('d/m/Y H:i') : '-' }}
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-mini">Diajukan Oleh</div>
                                            <div class="fw-semibold">{{ $customer->updater->name ?? $customer->creator->name ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="info-mini">Status Approval</div>
                                            <div class="fw-semibold">{{ ucfirst($customer->approval_status) }}</div>
                                        </div>
                                    </div>

                                    @if ($customer->approval_status === 'rejected' && $customer->rejection_reason)
                                        <div class="alert alert-danger mt-3 mb-0">
                                            <strong>Alasan Penolakan:</strong><br>
                                            {{ $customer->rejection_reason }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-4">
                                    <div class="d-grid gap-2">
                                        @if ($customer->approval_status === 'pending')
                                            <form
                                                action="{{ route('customer-approval.approve', $customer->id) }}"
                                                method="POST"
                                                class="approve-form"
                                            >
                                                @csrf
                                                <button
                                                    type="button"
                                                    class="btn btn-success w-100 btn-approve"
                                                    data-name="{{ data_get($pendingCustomer, 'name', $customer->name) }}"
                                                >
                                                    <i class="ri-check-line me-1"></i>
                                                    Setujui Perubahan
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                class="btn btn-danger w-100"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectModal"
                                                data-id="{{ $customer->id }}"
                                                data-name="{{ data_get($pendingCustomer, 'name', $customer->name) }}"
                                                data-url="{{ route('customer-approval.reject', $customer->id) }}"
                                            >
                                                <i class="ri-close-line me-1"></i>
                                                Tolak Perubahan
                                            </button>
                                        @else
                                            <a href="{{ route('customer-approval.index') }}" class="btn btn-primary w-100">
                                                <i class="ri-arrow-left-line me-1"></i>
                                                Kembali ke Daftar Approval
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card compare-card sticky-action">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ringkasan Perubahan</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $changedCount = 0;
                                foreach ($fields as $key => $label) {
                                    if ($isChanged($oldCustomer[$key] ?? null, $newCustomer[$key] ?? null)) {
                                        $changedCount++;
                                    }
                                }
                            @endphp

                            <div class="text-center">
                                <h2 class="mb-1">{{ $changedCount }}</h2>
                                <div class="text-muted">Field Berubah</div>
                            </div>

                            <hr>

                            <div class="small text-muted">
                                Halaman ini menampilkan data customer lama dan data perubahan yang menunggu persetujuan.
                            </div>

                            <hr>

                            <div class="small fw-semibold mb-2">
                                Keterangan Kualitas
                            </div>
                            @foreach (['Macet', 'Diragukan', 'Kurang Lancar', 'Dalam Perhatian Khusus', 'Lancar'] as $kualitasInfo)
                                @php
                                    $meta = $kualitasMeta[$kualitasInfo];
                                @endphp
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <span class="badge bg-{{ $meta['badge'] }}">
                                        {{ $kualitasInfo }}
                                    </span>
                                    <span class="info-mini text-end">
                                        {{ $meta['description'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Data utama --}}
            <div class="row">
                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data Saat Ini</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($fields as $key => $label)
                                @php
                                    $changed = $isChanged($oldCustomer[$key] ?? null, $newCustomer[$key] ?? null);
                                @endphp

                                <div class="field-row">
                                    <div class="field-label">
                                        {{ $label }}
                                        @if ($changed)
                                            <span class="diff-badge">BERUBAH</span>
                                        @endif
                                    </div>
                                    <div class="field-value {{ $changed ? 'changed-old' : 'unchanged-box' }}">
                                        {{ $renderFieldValue($key, $oldCustomer[$key] ?? null) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data Pengajuan Perubahan</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($fields as $key => $label)
                                @php
                                    $changed = $isChanged($oldCustomer[$key] ?? null, $newCustomer[$key] ?? null);
                                @endphp

                                <div class="field-row">
                                    <div class="field-label">
                                        {{ $label }}
                                        @if ($changed)
                                            <span class="diff-badge">BARU</span>
                                        @endif
                                    </div>
                                    <div class="field-value {{ $changed ? 'changed-new' : 'unchanged-box' }}">
                                        {{ $renderFieldValue($key, $newCustomer[$key] ?? null) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="row mt-2">
                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Alamat KTP</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $addressLabels = [
                                    'province_id' => 'Provinsi',
                                    'city_id' => 'Kota',
                                    'subdistrict_id' => 'Kecamatan',
                                    'village_id' => 'Desa',
                                    'nomer_rumah' => 'Nomor Rumah',
                                    'postal_code' => 'Kode Pos',
                                ];
                            @endphp

                            @foreach ($addressLabels as $key => $label)
                                @php
                                    $oldValue = $oldAddressKtp[$key] ?? null;
                                    $newValue = $newAddressKtp[$key] ?? null;

                                    if ($key === 'province_id') {
                                        $oldDisplay = $findName($provinces, $oldValue);
                                        $newDisplay = $findName($provinces, $newValue);
                                    } elseif ($key === 'city_id') {
                                        $oldDisplay = $findName($cities, $oldValue);
                                        $newDisplay = $findName($cities, $newValue);
                                    } elseif ($key === 'subdistrict_id') {
                                        $oldDisplay = $findName($subdistricts, $oldValue);
                                        $newDisplay = $findName($subdistricts, $newValue);
                                    } elseif ($key === 'village_id') {
                                        $oldDisplay = $findName($villages, $oldValue);
                                        $newDisplay = $findName($villages, $newValue);
                                    } else {
                                        $oldDisplay = $renderValue($oldValue);
                                        $newDisplay = $renderValue($newValue);
                                    }

                                    $changed = $isChanged($oldValue, $newValue);
                                @endphp

                                <div class="field-row">
                                    <div class="field-label">{{ $label }}</div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="{{ $changed ? 'changed-old' : 'unchanged-box' }}">
                                                <div class="info-mini mb-1">Saat Ini</div>
                                                <div class="field-value">{{ $oldDisplay }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="{{ $changed ? 'changed-new' : 'unchanged-box' }}">
                                                <div class="info-mini mb-1">Pengajuan</div>
                                                <div class="field-value">{{ $newDisplay }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Alamat Domisili</h5>
                            @if ($sameAsKtp)
                                <span class="badge bg-info">Sama dengan KTP</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @foreach ($addressLabels as $key => $label)
                                @php
                                    $oldValue = $oldAddressDomisili[$key] ?? null;
                                    $newValue = $newAddressDomisili[$key] ?? null;

                                    if ($key === 'province_id') {
                                        $oldDisplay = $findName($provinces, $oldValue);
                                        $newDisplay = $findName($provinces, $newValue);
                                    } elseif ($key === 'city_id') {
                                        $oldDisplay = $findName($domCities, $oldValue);
                                        $newDisplay = $findName($domCities, $newValue);
                                    } elseif ($key === 'subdistrict_id') {
                                        $oldDisplay = $findName($domSubdistricts, $oldValue);
                                        $newDisplay = $findName($domSubdistricts, $newValue);
                                    } elseif ($key === 'village_id') {
                                        $oldDisplay = $findName($domVillages, $oldValue);
                                        $newDisplay = $findName($domVillages, $newValue);
                                    } else {
                                        $oldDisplay = $renderValue($oldValue);
                                        $newDisplay = $renderValue($newValue);
                                    }

                                    $changed = $isChanged($oldValue, $newValue);
                                @endphp

                                <div class="field-row">
                                    <div class="field-label">{{ $label }}</div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="{{ $changed ? 'changed-old' : 'unchanged-box' }}">
                                                <div class="info-mini mb-1">Saat Ini</div>
                                                <div class="field-value">{{ $oldDisplay }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="{{ $changed ? 'changed-new' : 'unchanged-box' }}">
                                                <div class="info-mini mb-1">Pengajuan</div>
                                                <div class="field-value">{{ $newDisplay }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Foto KTP --}}
            <div class="row mt-2">
                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Foto KTP Saat Ini</h5>
                        </div>
                        <div class="card-body text-center">
                            <img
                                src="{{ $customer->path_ktp ? asset('storage/' . $customer->path_ktp) : asset('assets/images/no-image.png') }}"
                                alt="KTP Lama"
                                class="ktp-preview"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card compare-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Foto KTP Pengajuan</h5>
                        </div>
                        <div class="card-body text-center">
                            <img
                                src="{{ $customer->pending_path_ktp ? asset('storage/' . $customer->pending_path_ktp) : ($customer->path_ktp ? asset('storage/' . $customer->path_ktp) : asset('assets/images/no-image.png')) }}"
                                alt="KTP Baru"
                                class="ktp-preview"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal reject --}}
    <div
        class="modal fade"
        id="rejectModal"
        tabindex="-1"
        aria-labelledby="rejectModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tolak Approval Edit Customer</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Customer</label>
                            <input
                                type="text"
                                id="rejectCustomerName"
                                class="form-control"
                                readonly
                            />
                        </div>

                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">
                                Alasan / Catatan Penolakan <span class="text-danger">*</span>
                            </label>
                            <textarea
                                name="rejection_reason"
                                id="rejection_reason"
                                class="form-control"
                                rows="4"
                                required
                                placeholder="Masukkan alasan penolakan"
                            ></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger">
                            Tolak
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push("script")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Approve confirmation
            document.querySelectorAll('.btn-approve').forEach(function (button) {
                button.addEventListener('click', function () {
                    const form = button.closest('form');
                    const customerName = button.getAttribute('data-name') || '-';

                    Swal.fire({
                        title: 'Setujui perubahan?',
                        text: 'Perubahan data customer ' + customerName + ' akan diterapkan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, setujui',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed && form) {
                            form.submit();
                        }
                    });
                });
            });

            // Set reject modal action
            const rejectModal = document.getElementById('rejectModal');

            if (rejectModal) {
                rejectModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;

                    if (!button) {
                        return;
                    }

                    const name = button.getAttribute('data-name') || '-';
                    const url = button.getAttribute('data-url');

                    const form = document.getElementById('rejectForm');
                    const customerNameInput = document.getElementById('rejectCustomerName');
                    const rejectionReason = document.getElementById('rejection_reason');

                    if (form && url) {
                        form.action = url;
                    }

                    if (customerNameInput) {
                        customerNameInput.value = name;
                    }

                    if (rejectionReason) {
                        rejectionReason.value = '';
                    }
                });
            }

            // Reject validation + confirmation
            const rejectForm = document.getElementById('rejectForm');

            if (rejectForm) {
                rejectForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const rejectionReason = document.getElementById('rejection_reason');
                    const reason = rejectionReason ? rejectionReason.value.trim() : '';

                    if (!reason) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Alasan wajib diisi',
                            text: 'Silakan isi alasan atau catatan penolakan terlebih dahulu.',
                        });
                        return;
                    }

                    Swal.fire({
                        title: 'Tolak perubahan?',
                        text: 'Perubahan data customer akan ditolak.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, tolak',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            rejectForm.submit();
                        }
                    });
                });
            }

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                });
            @endif
        });
    </script>
@endpush
