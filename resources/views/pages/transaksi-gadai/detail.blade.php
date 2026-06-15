@extends('template.index')

@section('title')
    Gapala | Detail Transaksi
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/transaksi-gadai-detail.css') }}">
@endpush

@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Transaksi</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Transaksi</a></li>
                                <li class="breadcrumb-item active">Data Transaksi</li>
                                <li class="breadcrumb-item active">Detail Transaksi</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="row col-12 mb-3">


                    @if($loan->status == 'pending')
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="ri-information-line me-2"></i>
                        <div class="ms-2">
                            Transaksi ini masih dalam proses verifikasi. Silakan menunggu hingga proses verifikasi selesai.
                        </div>
                    </div>
                    @endif
                    @if($goldPriceInfo && !$goldPriceInfo['is_updated'])
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="ri-information-line me-2"></i>
                        <div class="ms-2">
                           Harga emas belum terupdate. Untuk saat ini tidak bisa melakukan melakukan pelunasan atau perpanjangan.
                        </div>
                    </div>
                    @endif
                    @if($loan->denda_dihapus)
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="ri-checkbox-circle-line me-2"></i>
                        <div class="ms-2">
                            Denda keterlambatan telah dihapus untuk pinjaman ini.
                        </div>
                    </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('transaksi-gadai.reminder-whatsapp', $loan->no_sbg) }}"
                            target="_blank" class="btn btn-info">
                            <i class="ri-whatsapp-line"></i> Reminder
                        </a>
                        @if(
                            $canProcessLoan &&
                            in_array($loan->status, ['aktif', 'diperpanjang', 'jatuh tempo', 'tenggang'], true)
                        )
                            <a href="/transaksi-gadai/cetak-sbg/{{ $loan->no_sbg }}" type="button" class="btn btn-secondary">
                                Cetak SBG
                                @if($loan->quota_print_sbg)
                                    <span class="badge bg-danger ms-1">{{ $loan->quota_print_sbg }}</span>
                                @endif
                            </a>

                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                <i class="ri-money-dollar-circle-line me-1"></i> Bayar
                            </button>
                        @endif

                        @php
                            $isTenggang = $loan->status === 'tenggang'
                                && $loan->jatuh_tempo
                                && $loan->jatuh_tempo->lt(today());
                            $canRequestHapusDenda = $isTenggang && !$loan->denda_dihapus && auth()->user()->can('create_data_transactions');
                        @endphp
                        @if($canRequestHapusDenda)
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#hapusDendaModal">
                                <i class="ri-delete-bin-line me-1"></i> Ajukan Hapus Denda
                            </button>
                        @endif

                        <a class="btn btn-danger" href="{{ route('customer.show', ['customer' => $loan->customer_id]) }}">
                            Kembali
                        </a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">INFORMASI DATA TRANSAKSI</h5>
                        </div>
                                                <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted form-label">Nomor SBG</label>
                                        <div class="input-group">
                                            <span class="fw-semibold">

                                                {{ $loan->no_sbg ?? '-' }}

                                                </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">No. CIF</label>
                                        <div class="input-group">
                                            <span>{{ $loan->customer?->cif ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Customer</label>
                                        <div class="input-group">
                                            <span>{{ $loan->customer?->name ?? '-' }}</span>
                                        </div>
                                        <div id="nik" class="form-text">
                                            NIK : {{ $loan->customer?->nik ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Tanggal Dibuat</label>
                                        <div class="input-group">
                                            <span>{{ $loan->tanggal_pinjaman?->format('d/m/Y') ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Jatuh Tempo</label>
                                        <div class="input-group">
                                            <span>{{ $loan?->jatuh_tempo?->format('d/m/Y') ?? '-' }}</span>
                                            @if (!empty($dueBadge))
                                                <span class="ms-2 badge bg-{{ $dueBadge['color'] }}">{{ $dueBadge['label'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Kontak Darurat</label>
                                        <div class="input-group">
                                            <span>{{ $loan->customer?->phone_kontak_darurat ?? '-' }}</span>
                                        </div>
                                        <div id="nik" class="form-text">
                                            No : {{ $loan->customer?->name_kontak_darurat ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Cabang</label>
                                        <div class="input-group">
                                            <span>{{ $loan?->branch?->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Item</label>
                                        <div class="input-group">
                                            <span>{{ $collateralName ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Bunga @if($loan->is_nego) <span class="badge text-bg-light ms-1">Nego</span> @endif</label>

                                        <div class="input-group">
                                            @if ($loan->tipe_perhitungan_bunga == 'frekuensi')
                                                <span>
                                                    {{ number_format((float) ($loan['rate_frequency_interest'] ?? 0), 2, ',', '.') }}% setiap {{ (int) ($loan['frequency_period_days'] ?? 0) }} hari.
                                                </span>
                                            @else
                                                <span>
                                                    {{ number_format((float) ($loan['rate_loan_interest'] ?? 0), 2, ',', '.') }}% untuk {{ (int) ($loan['loan_period_days'] ?? 0) }} hari.
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Tanggal Lelang</label>
                                        <div class="input-group">
                                            <span>{{ $loan->tanggal_lelang?->format('d/m/Y') ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Kualitas Gadai</label>
                                        <div class="input-group">
                                            @php
                                                $kualitasGadai = $loan->customer?->kualitas?->kualitas;
                                                $kualitasGadaiBadge = match ($kualitasGadai) {
                                                    'Macet' => 'danger',
                                                    'Diragukan' => 'warning',
                                                    'Kurang Lancar' => 'info',
                                                    'Dalam Perhatian Khusus' => 'primary',
                                                    'Lancar' => 'success',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $kualitasGadaiBadge }}">
                                                {{ $kualitasGadai ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="fw-semibold text-muted">Status</label>
                                        <div class="input-group">
                                            @if($loan->status == 'ditolak')
                                            <span class="badge bg-danger text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'aktif' || $loan->status == 'lunas')
                                            <span class="badge bg-success text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'pending')
                                            <span class="badge bg-warning text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'diperpanjang')
                                            <span class="badge bg-info text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'gagal pelunasan')
                                            <span class="badge bg-danger text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'hapus buku')
                                            <span class="badge bg-danger text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @elseif($loan->status == 'terjual di lelang')
                                            <span class="badge bg-primary text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @else
                                            <span class="badge bg-secondary text-uppercase">{{ $loan->status ?? '-' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!--end col-->
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">FOTO BARANG JAMINAN</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 position-relative image-preview-wrapper d-flex justify-content-center cursor-pointer">
                                            <img id="mainImage"
                                                class="img-fluid rounded cursor-pointer">
                                            <div class="image-overlay position-absolute text-white fw-bold d-flex justify-content-center align-items-center rounded-4">
                                                Klik untuk memperbesar gambar
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="thumbnail-container d-flex pb-2 overflow-x-auto gap-2">
                                        @php
                                            $images = $pawnItemImages ?? collect();
                                        @endphp
                                        @if ($images->count() > 0)
                                            @foreach ($images as $image)
                                                <img
                                                    class="thumbnail cursor-pointer {{ $loop->first ? 'active' : '' }}"
                                                    src="{{ asset('storage/' . $image->image) }}"
                                                    alt="Foto barang"
                                                >
                                            @endforeach
                                        @else
                                            <img class="thumbnail cursor-pointer active" src="{{ asset('assets/images/no-image.png') }}" alt="Foto barang">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Detail Jaminan (Pawn Items) -->
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="ri-shield-check-line me-2"></i>DETAIL JAMINAN
                            </h5>
                            @if ($collateralCategory !== 'unknown')
                                <span class="badge bg-secondary text-uppercase">
                                    @if ($collateralCategory === 'emas')
                                        <i class="ri-vip-diamond-line me-1"></i>Emas
                                    @elseif ($collateralCategory === 'barang')
                                        <i class="ri-box-3-line me-1"></i>Barang
                                    @endif
                                </span>
                            @endif
                        </div>
                        <div class="card-body px-4">


                            @if (!empty($collateralDetails))
                                @if ($collateralCategory === 'emas')
                                    @php
                                        $displayGoldPricePerGram = (int) ($loan->pawnItem->gold_price_per_gram ?? ($collateralDetails['gold_price_per_gram'] ?? 0));
                                    @endphp
                                    <!-- Detail Emas -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-lg-4">
                                            <div class="card rounded-4 border-0 shadow-sm">
                                                <div class="card-body rounded-4 bg-warning-subtle text-warning-emphasis">
                                                    <h5 class="card-title text-warning-emphasis">
                                                        <i class="ri-coins-line me-1"></i> Harga Emas / Gram
                                                    </h5>
                                                    <p class="card-text fs-4 fw-bold mb-0">
                                                        Rp {{ number_format($displayGoldPricePerGram, 0, ',', '.') }}
                                                    </p>
                                                    <small class="text-muted">Karat {{ $collateralDetails['carat_type'] ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="card rounded-4 border-0 shadow-sm">
                                                <div class="card-body rounded-4 bg-info-subtle text-info-emphasis">
                                                    <h5 class="card-title text-info-emphasis">
                                                        <i class="ri-calculator-line me-1"></i> Estimasi Dasar
                                                    </h5>
                                                    <p class="card-text fs-4 fw-bold mb-0">
                                                        Rp {{ number_format((int) ($collateralDetails['formula_base_estimate'] ?? 0), 0, ',', '.') }}
                                                    </p>
                                                    <small class="text-muted">Rumus: Karat/24 x Berat x Harga Emas</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="card rounded-4 border-0 shadow-sm">
                                                <div class="card-body rounded-4 bg-success-subtle text-success">
                                                    <h5 class="card-title text-success">
                                                        <i class="ri-shield-check-line me-1"></i> Nilai Taksiran
                                                    </h5>
                                                    <p class="card-text fs-4 fw-bold mb-0">
                                                        Rp {{ number_format((int) ($collateralDetails['nilai_taksiran'] ?? 0), 0, ',', '.') }}
                                                    </p>
                                                    <small class="text-muted">Hasil akhir taksiran sistem</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Nama Barang</div>
                                            <div class="detail-value">{{ $collateralDetails['name'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Kategori</div>
                                            <div class="detail-value">{{ $collateralDetails['category'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Berat</div>
                                            <div class="detail-value">{{ $collateralDetails['weight'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Karat</div>
                                            <div class="detail-value">
                                                {{ $collateralDetails['carat_type'] ?? '-' }}
                                                @if (($collateralDetails['carat_value'] ?? 0) > 0)
                                                    ({{ number_format((float) $collateralDetails['carat_value'], 2, ',', '.') }})
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Harga Pasar (Total)</div>
                                            <div class="detail-value">Rp {{ number_format((int) ($collateralDetails['market_price_total'] ?? 0), 0, ',', '.') }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Nilai Taksiran</div>
                                            <div class="detail-value text-success">Rp {{ number_format((int) ($collateralDetails['nilai_taksiran'] ?? 0), 0, ',', '.') }}</div>
                                        </div>

                                        <div class="col-12 fs-15">
                                            <div class="mt-3 p-4 rounded-3 shadow-sm border">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="mb-0 fw-semibold">Rincian Perhitungan Emas</h4>
                                                    <i class="bx bx-calculator fs-24"></i>
                                                </div>

                                                <div class="card mb-3 border-1">
                                                    <div class="card-body p-3">
                                                        <h5 class="card-title fw-semibold">Formula Nilai Taksiran</h5>
                                                        <p class="mb-2 text-muted">
                                                            (Karat / 24) × Harga Emas × Berat
                                                        </p>
                                                        <div class="row g-2">
                                                            <div class="col-md-4 d-flex justify-content-between">
                                                                <span class="text-muted">Karat</span>
                                                                <span class="fw-medium">{{ number_format((float) ($collateralDetails['carat_value'] ?? 0), 2, ',', '.') }}</span>
                                                            </div>
                                                            <div class="col-md-4 d-flex justify-content-between">
                                                                <span class="text-muted">Harga Emas / gram</span>
                                                                <span class="fw-medium">Rp {{ number_format($displayGoldPricePerGram, 0, ',', '.') }}</span>
                                                            </div>
                                                            <div class="col-md-4 d-flex justify-content-between">
                                                                <span class="text-muted">Berat (gram)</span>
                                                                <span class="fw-medium">{{ number_format((float) ($collateralDetails['weight_gram'] ?? 0), 2, ',', '.') }}</span>
                                                            </div>
                                                        </div>
                                                        <hr class="my-3">
                                                        @php
                                                            $nilaiTaksuran = (int) round(
                                                                (($collateralDetails['carat_value'] ?? 0) / 24) *
                                                                $displayGoldPricePerGram *
                                                                ($collateralDetails['weight_gram'] ?? 0)
                                                            );
                                                        @endphp
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Nilai Taksiran</span>
                                                            <span class="fw-semibold text-primary">Rp {{ number_format($nilaiTaksuran, 0, ',', '.') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="card mb-0 border-1">
                                                    <div class="card-body p-3">
                                                        <h5 class="card-title fw-semibold">Perhitungan Pinjaman</h5>
                                                        @php
                                                            $persentasePinjaman = (float) ($loan->plafon_pinjaman_percentage ?? 0);
                                                            $maksimalPinjaman = (int) round($nilaiTaksuran * $persentasePinjaman / 100);
                                                        @endphp
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Nilai Taksiran</span>
                                                            <span class="fw-medium">Rp {{ number_format($nilaiTaksuran, 0, ',', '.') }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Persentase Pinjaman</span>
                                                            <span class="fw-medium">{{ number_format($persentasePinjaman, 2, ',', '.') }}%</span>
                                                        </div>
                                                        <hr class="my-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Maksimal Pinjaman</span>
                                                            <span class="fw-semibold text-success">Rp {{ number_format($maksimalPinjaman, 0, ',', '.') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($collateralCategory === 'barang')
                                    <!-- Detail Barang -->

                                    <div class="row">
                                        <div class="row g-3">
                                        <!-- Total Tambahan/Potongan -->
                                        @php
                                            $amountGrade = $loan->pawnItem->amount_grade ?? 0;
                                            $isPotongan = $amountGrade <= 0;
                                        @endphp

                                        <div class="col-lg-4">
                                            <div class="card rounded-4 border-0 shadow-sm">
                                                <div class="card-body rounded-4 {{ $isPotongan?  'bg-danger-subtle text-danger' : 'bg-success-subtle        text-success' }}">
                                                    <h5 class="card-title {{ $isPotongan?  'text-danger' : 'text-success' }}">
                                                       <i data-feather="{{ $isPotongan ? 'trending-down' : 'trending-up' }}" class="me-1"></i> Total {{         $isPotongan ? 'Potongan' : 'Tambahan' }}
                                                    </h5>
                                                    <p class="card-text fs-4 fw-bold">
                                                        Rp {{ number_format(abs($amountGrade), 0, ',', '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Presentase Potongan -->
                                        <div class="col-lg-4">
                                            <div class="card rounded-3 border-0 shadow-sm">
                                                <div class="card-body rounded-4 bg-secondary-subtle">
                                                    <h5 class="card-title text-secondary">
                                                       <i class="bx bx-calculator me-1"></i> Total {{ $isPotongan ? 'Potongan' : 'Tambahan' }}
                                                    </h5>
                                                    <p class="card-text text-secondary fw-bold fs-5">
                                                        {{ number_format($loan->pawnItem->grade_percentage ?? 0, 2, ',',        '.') }} %
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Nilai Setelah Potongan -->
                                        <div class="col-lg-4">
                                            <div class="card rounded-3 border-0 shadow-sm">
                                                <div class="card-body bg-success-subtle text-success">
                                                    <h5 class="card-title text-success">Nilai Taksiran</h5>
                                                    <p class="card-text fs-4 fw-bold">
                                                        Rp {{ number_format($loan->pawnItem->nilai_taksiran ?? 0, 0, ',',       '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Nama Barang</div>
                                            <div class="detail-value">{{ $collateralDetails['name'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Merek</div>
                                            <div class="detail-value">{{ $collateralDetails['brand'] ?? '-' }}</div>
                                        </div>

                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Kategori</div>
                                            <div class="detail-value">{{ $collateralDetails['category'] ?? '-' }}</div>
                                        </div>

                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Spesifikasi</div>
                                            <div class="detail-value">{{ $collateralDetails['specification'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Serial Number</div>
                                            <div class="detail-value">{{ $collateralDetails['serial_number'] ?? '-' }}</div>
                                        </div>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="detail-label">Grade</div>
                                            <div class="detail-value">{{ $collateralDetails['grade'] ?? '-' }}</div>
                                        </div>

                                        <div class="col-12 fs-15">
                                            <div class="mt-4 p-4 rounded-3 shadow-sm">
                                            <!-- Header -->
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <h4 class="mb-0 fw-semibold">Rincian Perhitungan</h4>
                                               <i class="bx bx-calculator fs-24"></i>
                                            </div>

                                            <!-- Nilai Estimasi -->
                                            <div class="card mb-3 border-1">
                                                <div class="card-body p-3">
                                                    <h5 class="card-title fw-semibold">Nilai Estimasi Awal</h5>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-muted">Estimasi Nilai Barang:</span>
                                                        <span class="fw-medium">Rp {{ number_format($collateralDetails['price'], 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Analisis Potongan -->
                                            <div class="card mb-3 border-1">
                                                <div class="card-body p-3">
                                                    <h5 class="card-title fw-semibold">Analisis HPS</h5>
                                                    <div class="row g-2">
                                                        <div class="col-12 d-flex">
                                                            <span>Grade: {{ $collateralDetails['grade'] ?? '-' }}</span>
                                                        </div>
                                                        <div class="col-6 d-flex justify-content-between">
                                                            <span class="text-muted">Total Persentase:</span>
                                                            <span class="fw-medium {{ $loan->pawnItem->grade_percentage < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($loan->pawnItem->grade_percentage ?? 0, 2, ',', '.') }}%</span>
                                                        </div>
                                                            @php
                                                                $amountGrade = $loan->pawnItem->amount_grade;

                                                            @endphp
                                                            <div class="col-6 d-flex justify-content-between">
                                                                <span class="text-muted">Nilai Potongan:</span>
                                                                <span class="fw-medium text-danger">{{ $amountGrade < 0 ? '-' : '' }} Rp {{ number_format(($amountGrade < 0 ? $amountGrade * -1 : $amountGrade), 0, ',', '.') }}</span>
                                                            </div>

                                                            <div class="col-6 offset-6 d-flex justify-content-between">
                                                                <span class="text-muted">Hasil:</span>
                                                                <span class="fw-medium">Rp {{ number_format($loan->pawnItem->hps) }}</span>
                                                            </div>

                                                        </div>
                                                </div>
                                            </div>

                                            <!-- Perhitungan Pinjaman -->
                                            <div class="card mb-3 border-1">
                                                <div class="card-body p-3">
                                                    <h5 class="card-title fw-semibold">Perhitungan Pinjaman</h5>
                                                    <div class="row g-2">
                                                        <div class="col-6 d-flex justify-content-between">
                                                            <span class="text-muted">Patok Taksiran ({{ $loan->pawnItem->patok_taksiran_percentage ?? 0 }}%):</span>
                                                            <span class="fw-medium">Rp {{ number_format($loan->pawnItem->nilai_taksiran, 0, ",", ".") }}</span>
                                                        </div>
                                                        <div class="col-6"></div>
                                                        <div class="col-6 d-flex justify-content-between">
                                                            <span class="text-muted">Maksimal Pinjaman (95.0%):</span>
                                                            <span class="fw-medium">Rp {{ number_format($loan->pawnItem->plafon_pinjaman, 0, ",", ".") }}</span>
                                                        </div>
                                                        <div class="col-6 d-flex justify-content-between">
                                                            <span class="text-muted">Pinjaman Diambil:</span>
                                                            <span class="fw-medium text-success">Rp {{ number_format($loan->total_awal_pinjaman, 0, ",", ".") }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning mb-0">
                                    <i class="ri-alert-line me-2"></i>Detail jaminan tidak tersedia.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($collateralCategory === 'emas' && !empty($goldPriceInfo))
                    @php
                        $status = $goldPriceInfo['status'] ?? 'same';
                        $panelClass = match ($status) {
                            'up' => 'gold-difference-panel-up',
                            'down' => 'gold-difference-panel-down',
                            default => 'gold-difference-panel-same',
                        };

                        $badgeClass = match ($status) {
                            'up' => 'bg-success-subtle text-success',
                            'down' => 'bg-danger-subtle text-danger',
                            default => 'bg-secondary-subtle text-secondary',
                        };

                        $iconClass = match ($status) {
                            'up' => 'ri-arrow-up-circle-fill',
                            'down' => 'ri-arrow-down-circle-fill',
                            default => 'ri-subtract-line',
                        };

                        $statusLabel = match ($status) {
                            'up' => 'Harga Naik',
                            'down' => 'Harga Turun',
                            default => 'Harga Stabil',
                        };

                        $message = match ($status) {
                            'up' => 'Harga emas naik, top-up pinjaman bisa dipertimbangkan',
                            'down' => 'Harga emas turun, harap evaluasi nilai jaminan',
                            default => 'Harga emas tetap, tidak ada selisih',
                        };
                    @endphp

                    <div class="col-lg-12">
                        <div class="card shadow-sm border-0 gold-difference-card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="ri-information-line me-2"></i>Informasi Selisih Harga Emas
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        Perbandingan harga emas saat gadai dengan harga emas terbaru.
                                    </p>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">
                                    <i class="{{ $iconClass }} me-1"></i>{{ $statusLabel }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="gold-difference-shell">
                                    <div class="row g-3 mb-3">
                                        <div class="col-12 col-lg-4">
                                            <div class="gold-difference-stat-card">
                                                <div class="gold-difference-stat-label">Harga Saat Gadai</div>
                                                <div class="gold-difference-stat-value">
                                                    Rp {{ number_format($goldPriceInfo['initial_price_per_gram'] ?? 0, 0, ',', '.') }}
                                                    <span>/ gram</span>
                                                </div>
                                                <div class="gold-difference-stat-subtitle">
                                                    Total nilai: Rp {{ number_format($goldPriceInfo['initial_total_price'] ?? 0, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-4">
                                            <div class="gold-difference-stat-card">
                                                <div class="gold-difference-stat-label">Harga Hari Ini</div>
                                                <div class="gold-difference-stat-value">
                                                    Rp {{ number_format($goldPriceInfo['latest_price_per_gram'] ?? 0, 0, ',', '.') }}
                                                    <span>/ gram</span>
                                                </div>
                                                <div class="gold-difference-stat-subtitle">
                                                    Total nilai: Rp {{ number_format($goldPriceInfo['latest_total_price'] ?? 0, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-4">
                                            <div class="gold-difference-stat-card">
                                                <div class="gold-difference-stat-label">Profil Jaminan</div>
                                                <div class="gold-difference-stat-value">
                                                    {{ number_format($goldPriceInfo['weight_gram'] ?? 0, 2, ',', '.') }}
                                                    <span>gram</span>
                                                </div>
                                                <div class="gold-difference-stat-subtitle">
                                                    Karat: {{ $goldPriceInfo['carat_type'] ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="gold-difference-panel {{ $panelClass }}">
                                        <div class="gold-difference-panel-main">
                                            <div class="gold-difference-panel-label">Ringkasan Selisih</div>
                                            <div class="gold-difference-panel-total">
                                                {{ ($goldPriceInfo['difference_total'] ?? 0) >= 0 ? '+' : '-' }}
                                                Rp {{ number_format(abs($goldPriceInfo['difference_total'] ?? 0), 0, ',', '.') }}
                                            </div>
                                            <div class="gold-difference-panel-message">
                                                {{ $message }}
                                            </div>
                                        </div>

                                        <div class="gold-difference-panel-side">
                                            <div class="gold-difference-mini-stat">
                                                <span class="gold-difference-mini-label">Selisih / gram</span>
                                                <strong>
                                                    {{ ($goldPriceInfo['difference_per_gram'] ?? 0) >= 0 ? '+' : '-' }}
                                                    Rp {{ number_format(abs($goldPriceInfo['difference_per_gram'] ?? 0), 0, ',', '.') }}
                                                </strong>
                                            </div>
                                            <div class="gold-difference-mini-stat">
                                                <span class="gold-difference-mini-label">Nilai terbaru</span>
                                                <strong>Rp {{ number_format($goldPriceInfo['latest_total_price'] ?? 0, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($loan['status'] != "pending")
                @php
                    $hasLateFine = $loan->status === 'tenggang'
                        && $loan->jatuh_tempo
                        && $loan->jatuh_tempo->lt(today())
                        && !$loan->denda_dihapus;
                @endphp


                <!-- Section: Ringkasan Pembayaran -->
                <div class="col-lg-12">

                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-cash-register me-2"></i>Ringkasan Pembayaran


                            </h5>
                        </div>
                      <div class="card-body">
                        <div class="row g-4">
                          <div class="col-12 col-md-6">
                            <div class="card p-3 shadow-sm">
                              <div class="d-flex align-items-center mb-2">
                                <span class="fw-bold text-secondary"> <i class="ri-checkbox-circle-fill text-success fs-4 me-1"></i> Pelunasan Penuh</span>
                              </div>

                                @if(!$hasLateFine && in_array($loan['status'], ['aktif', 'diperpanjang', 'jatuh tempo', 'tenggang'], true))
                                    <div class="d-flex justify-content-between small">
                                        <span>Pokok Pinjaman:</span>
                                        <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] ?? 0), 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                      <span>Bunga ({{ $loan['rate_loan_interest'] }}%):</span>
                                      <span class="fw-bold">Rp {{ number_format((int) ($loan['total_bunga'] ?? 0), 0, ',', '.') }}</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between fw-bold">
                                      <span>Total Bayar:</span>
                                      <span class="text-success">Rp {{ number_format((int) ($loan->totalPelunasan() ?? 0), 0, ',', '.') }}</span>
                                    </div>

                                @elseif($hasLateFine)

                                    <div class="d-flex justify-content-between small">
                                        <span>Pokok Pinjaman:</span>
                                        <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] ?? 0), 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                      <span>Bunga ({{ $loan['rate_loan_interest'] }}%):</span>
                                      <span class="fw-bold">Rp {{ number_format((int) ($loan['total_bunga'] ?? 0), 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                      <span>Denda ({{ $loan['denda_keterlambatan_percentage'] }}%):</span>
                                      <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] * $loan['denda_keterlambatan_percentage'] / 100 ?? 0), 0, ',', '.') }}</span>
                                    </div>

                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between fw-bold">
                                      <span>Total Tagihan:</span>
                                      <span class="text-secondary">Rp {{ number_format((int) ($loan->minAmountPaymentDendaPelunasan() ?? 0), 0, ',', '.') }}</span>
                                    </div>

                                @endif
                            </div>
                          </div>

                          <div class="col-12 col-md-6">
                            <div class="card p-3 shadow-sm">
                              <div class="d-flex align-items-center mb-2">
                                <span class="fw-bold text-secondary"> <i class=" ri-alert-line text-warning fs-4 me-1"></i> Pembayaran Sebagian</span>
                              </div>

                               @if(!$hasLateFine && in_array($loan['status'], ['aktif', 'diperpanjang', 'jatuh tempo', 'tenggang'], true))
                                 <div class="d-flex justify-content-between small">
                                  <span>Pokok Pinjaman:</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] ?? 0), 0, ',', '.') }}</span>
                                </div>
                                <hr class="my-2">
                                 <div class="d-flex justify-content-between small">
                                     @if($loan->isGoldCollateral())
                                     @php $goldShortfall = $loan->goldShortfallAmount(); @endphp
                                     <span>Setor/Selisih harga emas:</span>
                                     @if($goldShortfall > 0)
                                     <span class="fw-bold text-danger">Rp {{ number_format($goldShortfall, 0, ',', '.') }}</span>
                                     @else
                                     <span class="fw-bold text-muted">-</span>
                                     @endif
                                     @else

                                    <span>Pinjaman (10.00%):</span>
                                    <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] * 0.1 ?? 0), 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between small">
                                  <span>Bunga ({{ $loan['rate_loan_interest'] }}%):</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['total_bunga'] ?? 0), 0, ',', '.') }}</span>
                                </div>

                                <hr class="my-2">
                                <div class="d-flex justify-content-between fw-bold">
                                  <span>Minimal Bayar:</span>
                                  <span class="text-secondary">Rp {{ number_format((int) ($loan->minAmountPaymentPerpanjangan() ?? 0), 0, ',', '.') }}</span>
                                </div>

                                @elseif($hasLateFine)

                                <div class="d-flex justify-content-between small">
                                  <span>Pokok Pinjaman:</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] ?? 0), 0, ',', '.') }}</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between small">
                                  <span>Pinjaman (10.00%):</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['total_pinjaman'] * 0.1 ?? 0), 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                  <span>Bunga ({{ $loan['rate_loan_interest'] }}%):</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['total_bunga'] ?? 0), 0, ',', '.') }}</span>
                                </div>

                                <div class="d-flex justify-content-between small">
                                  <span>Denda ({{ $loan['denda_keterlambatan_perpanjangan_percentage'] }}%):</span>
                                  <span class="fw-bold">Rp {{ number_format((int) ($loan['denda_keterlambatan_perpanjangan_percentage'] * $loan['total_pinjaman'] / 100 ?? 0), 0, ',', '.') }}</span>
                                </div>

                                <hr class="my-2">
                                <div class="d-flex justify-content-between fw-bold">
                                  <span>Minimal Bayar:</span>
                                  <span class="text-secondary">Rp {{ number_format((int) ($loan->minAmountPaymentDendaPerpanjangan() ?? 0), 0, ',', '.') }}</span>
                                </div>
                                @endif
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>

                @endif

                <!-- Section: Riwayat Transaksi -->
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="ri-history-line me-2"></i>RIWAYAT TRANSAKSI
                            </h5>
                        </div>
                        <div class="card-body">
                            @if (!empty($transactionHistory) && count($transactionHistory) > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-nowrap align-middle mb-0 small">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No. Transaksi</th>
                                                <th>Tipe</th>
                                                <th>Cabang</th>
                                                <th>Pinjaman</th>
                                                <th>Bunga</th>
                                                <th>Admin</th>
                                                <th>Denda</th>
                                                @if($loan->isGoldCollateral())
                                                <th>Setor</th>
                                                @endif
                                                <th>Pelunasan</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transactionHistory as $history)
                                                <tr>
                                                    <td>
                                                        <p class="fw-semibold text-secondary mb-0">{{ $history['number'] }}
                                                        </p>
                                                        <span class="fw-medium text-muted" style="font-size: 0.5rem;">Dibuat: {{ $history['created_at'] }}</span>
                                                        @if ($history["type"] === "pinjaman")
                                                            <div class="text-muted small">
                                                                {{ $history["disbursement_method_label"] ?? "Cash" }}
                                                                @if (($history["disbursement_method"] ?? "") === "transfer")
                                                                    -
                                                                    {{ $history["transfer_bank_name"] ?? "-" }}
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($history['type'] === 'pinjaman')
                                                            <span class="badge bg-success">{{ $history['type_label'] }}</span>
                                                        @elseif ($history['type'] === 'perpanjangan')
                                                            <span class="badge bg-info">{{ $history['type_label'] }}</span>
                                                        @elseif ($history['type'] === 'topup')
                                                            <span class="badge bg-success">Top up</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $history['type_label'] }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <i class="ri-building-line me-1 text-muted"></i>
                                                        {{ $history['branch_name'] }}
                                                    </td>
                                                    <td class="fw-semibold">

                                                        <p class="mb-0">Rp {{ number_format($history['amount_pinjaman'], 0, ',', '.') }}</p>

                                                        @if($history['type'] == "topup")
                                                        <span class="fw-normal text-success">+ Rp {{ number_format($history['amount_topup'], 0, ',', '.') }}</span>
                                                        @endif
                                                    </td>

                                                    @if($history['amount_interest'])

                                                    <td>Rp {{ number_format($history['amount_interest'], 0, ',', '.') }} ({{ $history['rate_interest'] }}%)</td>

                                                    @else
                                                        <td>-</td>
                                                    @endif

                                                    @if($history['amount_admin'])
                                                        <td>
                                                            Rp {{ number_format($history['amount_admin'], 0, ',', '.') }}
                                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                                {{ $history['type'] === 'topup' ? 'Admin top up' : ($history['admin_payment_type_label'] ?? 'Admin awal') }}
                                                            </div>
                                                        </td>
                                                    @else
                                                        <td>-</td>
                                                    @endif

                                                    @if($history['amount_denda'])
                                                        <td>Rp {{ number_format($history['amount_denda'], 0, ',', '.') }} </td>
                                                    @else
                                                        <td>-</td>
                                                    @endif

                                                    @if($loan->isGoldCollateral())
                                                        @php
                                                            $isLastActiveTransaction = $loop->last
                                                                && in_array($history['status_pinjaman'], ['aktif', 'diperpanjang', 'jatuh tempo', 'tenggang'], true);
                                                            $displaySetor = $isLastActiveTransaction
                                                                ? $loan->goldShortfallAmount()
                                                                : (int) ($history['amount_setor'] ?? 0);
                                                        @endphp
                                                        <td>
                                                            @if($displaySetor > 0)
                                                                <span class="text-danger">Rp {{ number_format($displaySetor, 0, ',', '.') }}</span>
                                                                @if($isLastActiveTransaction)
                                                                    <div class="text-muted" style="font-size: 0.7rem;">(selisih saat ini)</div>
                                                                @endif
                                                            @else
                                                                <span>-</span>
                                                            @endif
                                                        </td>
                                                    @endif

                                                    <td class="fw-semibold">Rp {{ number_format($history['total_pelunasan'], 0, ',', '.') }}</td>
                                                    <td>
                                                        @if ($history['status_pinjaman'] === 'aktif' || $history['status_pinjaman'] === 'lunas')
                                                            <span class="badge bg-success">{{ ucfirst($history['status_pinjaman']) }}</span>
                                                        @elseif ($history['status_pinjaman'] === 'pending' || $history['status_pinjaman'] === 'ditolak' ||  $history['status_pinjaman'] === 'gagal pelunasan')
                                                            <span class="badge bg-warning">{{ ucfirst($history['status_pinjaman']) }}</span>
                                                        @elseif ($history['status_pinjaman'] === 'diperpanjang')
                                                            <span class="badge bg-info">Bayar sebagian</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ ucfirst($history['status_pinjaman'] ?? '-') }}</span>
                                                        @endif

                                                        @if (($history['total_bayar'] ?? 0) > 0 && $history['status_pinjaman'] !== 'lunas')
                                                            <div class="text-muted" style="font-size: 0.75rem; margin-top: 2px;">
                                                                Dibayar: Rp {{ number_format($history['total_bayar'], 0, ',', '.') }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($history['status_pinjaman'] === 'diperpanjang')
                                                            <a href="{{ route('transaksi.print-renewal', $history['id']) }}"
                                                            target="_blank"
                                                            class="btn btn-sm btn-info"
                                                            title="Cetak Bukti Perpanjangan">
                                                                <i class="ri-printer-line me-1"></i>
                                                            </a>
                                                        @elseif ($history['status_pinjaman'] === 'lunas')
                                                            <a href="{{ route('transaksi.print', $history['id']) }}"
                                                            target="_blank"
                                                            class="btn btn-sm btn-info"
                                                            title="Cetak Bukti Pelunasan">
                                                                <i class="ri-printer-line me-1"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="ri-information-line me-2"></i>Belum ada riwayat transaksi.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if($loan->status != 'pending')

                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">DETAIL PINJAMAN</h5>
                        </div>



                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Pinjaman Awal</label>
                                    <p class="fs-20 text-success  fw-semibold mb-0">Rp {{ number_format((int) ($loan['total_awal_pinjaman'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Bunga</label>
                                    <p class="fs-20 fw-semibold mb-0">Rp {{ number_format((int) ($loan['status'] === 'lunas' ?  0 : $loan['total_bunga']), 0, ',', '.') }}</p>
                                </div>

                                @php


                                $totalBayar = $loanPayments->sum('amount') ?? 0;

                                @endphp

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Total Bayar</label>
                                    <p class="fs-20 text-success-emphasis fw-semibold mb-0">Rp {{ number_format((int) ($totalBayar ?? 0), 0, ',', '.') }}</p>
                                </div>


                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Sisa Pinjaman</label>
                                    <p class="fs-20 text-secondary fw-semibold mb-0">

                                        Rp {{ number_format((int) ($loan['status'] === 'lunas' ?  0 : $loan['total_pinjaman']), 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Admin Awal</label>
                                    <p class="fs-20 text-body-tertiary fw-semibold mb-0">
                                        Rp {{ number_format((int) ($loan['biaya_admin'] ?? 0), 0, ',', '.') }}
                                    </p>
                                    <div class="text-muted small">
                                        {{ $loan->adminPaymentTypeLabel() }} dan tidak masuk total tagihan.
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Diterima Nasabah</label>
                                    <p class="fs-20 text-success-emphasis fw-semibold mb-0">
                                        Rp {{ number_format((int) ($loan->netDisbursementAmount() ?? 0), 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Metode Pencairan</label>
                                    <p class="fs-20 fw-semibold mb-0">
                                        {{ $loan->disbursementMethodLabel() }}
                                    </p>
                                    @if (($loan->disbursement_method ?? "") === "transfer")
                                        <div class="text-muted small">
                                            {{ $loan->transfer_account_name ?? "-" }}
                                            -
                                            {{ $loan->transfer_account_number ?? "-" }}
                                            ({{ $loan->transfer_bank_name ?? "-" }})
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Total Tagihan</label>
                                    <p class="fs-20 text-danger-emphasis fw-semibold mb-0">Rp {{ number_format((int) ($loan['status'] === 'lunas' ? 0 : ($loan->totalPelunasan() ?? 0)), 0, ',', '.') }}</p>
                                </div>

                                @if($loan->isGoldCollateral())

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="fs-15 text-muted">Setor/Selisih harga emas</label>
                                    <p class="fs-20 text-danger-emphasis fw-semibold mb-0">
                                        Rp {{ number_format((int) ($loan->goldShortfallAmount()), 0, ',', '.') }}
                                    </p>
                                </div>

                                @endif


                                 <div class="col-12 col-md-4 mb-3"></div>

                            </div>

                            <div class="d-flex align-items-center pb-2 mt-4">
                                <div class="flex-grow-1">

                                    @php

                                        $totalPelunasan = (int) ($loan['total_pelunasan'] ?? 0);
                                        $sisaPelunasan = $loan->status === "lunas" ? 0 : (int) ($loan->totalPelunasan() ?? 0);
                                        $percent = $totalPelunasan > 0 && $totalPelunasan !== $sisaPelunasan
                                            ? (int) (100 - (($sisaPelunasan / $totalPelunasan) * 100))
                                            : 0;

                                            @endphp

                                    <div class="progress animated-progress custom-progress progress-label">
                                        <div
                                            class="progress-bar bg-primary"
                                            role="progressbar"
                                            style="width: {{ (int) ($percent ?? 0) }}%"
                                            aria-valuenow="{{ (int) ($percent ?? 0) }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        >
                                            <div class="label">{{ (int) ($percent ?? 0) }}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion mt-3" id="interestAccordion">
                                @if(!empty($simulationSchedule))
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="interestBreakdownHeading">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#interestBreakdownCollapse" aria-expanded="true" aria-controls="interestBreakdownCollapse">
                                            Breakdown Pembayaran {{ $loan->loan_period_days }} hari
                                        </button>
                                    </h2>
                                    <div id="interestBreakdownCollapse" class="accordion-collapse collapse show" aria-labelledby="interestBreakdownHeading" data-bs-parent="#interestAccordion">
                                        <div class="accordion-body">
                                            <div class="interest-breakdown-actions no-print">
                                                <button type="button" class="btn btn-outline-primary btn-sm" id="btnPrintInterestBreakdown">
                                                    <i class="ri-printer-line me-1"></i> Cetak Breakdown
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-nowrap align-middle mb-0">
                                                    <thead>
                                                        <tr class="table-light">
                                                            <th>Periode</th>
                                                            <th>Pokok Awal</th>
                                                            <th>Bunga</th>
                                                            <th>Pinjaman + Bunga</th>
                                                            <th>Estimasi Jatuh Tempo</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($simulationSchedule as $row)
                                                        <tr class="{{ $row['is_past_start'] ? 'table-success' : '' }}">
                                                            <td>{{ $row['period'] }}</td>
                                                            <td>Rp. {{ number_format($loan['total_pinjaman'], 0, ',', '.') }}</td>
                                                            <td>Rp {{ number_format($row['total_interest'], 0, ',', '.') }}</td>
                                                            <td>Rp {{ number_format($row['repayment'], 0, ',', '.') }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($row['due_date'])->format('d F Y') }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div id="print-interest-breakdown">
                                                <div class="interest-print-wrapper">
                                                    <div class="interest-print-header">
                                                        <div>
                                                            <h1 class="interest-print-title">Breakdown Perhitungan Bunga Emas</h1>
                                                            <p class="interest-print-subtitle">Dokumen untuk perhitungan kewajiban gadai</p>
                                                        </div>
                                                        <div>
                                                            <img class="interest-print-logo" src="{{ asset("assets/images/logo/gapala-logo.png") }}" alt="Gapala">
                                                        </div>
                                                    </div>

                                                    <div class="interest-print-meta">
                                                        <div class="interest-print-meta-grid">
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">No Transaksi</div>
                                                                <div>: {{ $loan->no_sbg ?? '-' }}</div>
                                                            </div>
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">Cabang</div>
                                                                <div>: {{ $loan->branch?->name ?? '-' }}</div>
                                                            </div>
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">Nasabah</div>
                                                                <div>: {{ $loan->customer?->name ?? '-' }}</div>
                                                            </div>
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">Tenor</div>
                                                                <div>: {{ (int) ($loan->loan_period_days ?? 0) }} hari</div>
                                                            </div>
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">Pokok Awal</div>
                                                                <div>: Rp {{ number_format((int) ($loan->total_pinjaman ?? 0), 0, ',', '.') }}</div>
                                                            </div>
                                                            <div class="interest-print-meta-item">
                                                                <div class="interest-print-meta-label">Tanggal Transaksi</div>
                                                                <div>: {{ \Carbon\Carbon::parse($loan->created_at)->format('d/m/Y') }}</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <table class="interest-print-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Periode</th>
                                                                <th>Pokok Awal</th>
                                                                <th>Bunga</th>
                                                                <th>Pinjaman + Bunga</th>
                                                                <th>Estimasi Jatuh Tempo</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                           @foreach ($simulationSchedule as $row)
                                                                <tr class="{{ $row['is_past_start'] ? 'table-success' : '' }}">
                                                                    <td>{{ $row['period'] }}</td>
                                                                    <td>Rp. {{ number_format($loan['total_pinjaman'], 0, ',', '.') }}</td>
                                                                    <td>Rp {{ number_format($row['total_interest'], 0, ',', '.') }}</td>
                                                                    <td>Rp {{ number_format($row['repayment'], 0, ',', '.') }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($row['due_date'])->format('d F Y') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>

                                                    <div class="interest-print-footer">
                                                        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
                                                        <div>No Transaksi: {{ $loan->no_sbg ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="interestHistoryHeading">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#interestHistoryCollapse" aria-expanded="false" aria-controls="interestHistoryCollapse">
                                            Riwayat Pelunasan Gadai
                                        </button>
                                    </h2>
                                    <div id="interestHistoryCollapse" class="accordion-collapse collapse" aria-labelledby="interestHistoryHeading" data-bs-parent="#interestAccordion">
                                        <div class="accordion-body">
                                            @if (!empty($loanPayments) && count($loanPayments) > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-nowrap align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Tanggal & Waktu</th>
                                                                <th>Bayar</th>
                                                                <th>Metode</th>
                                                                <th>Catatan</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ($loanPayments as $row)
                                                                @php
                                                                    $paymentMethod = $row['payment_method'] ?? null;
                                                                    $transferBook = $row['transfer_book'] ?? null;
                                                                @endphp
                                                                <tr>
                                                                    <td><i class="ri ri-check-line text-success me-1"></i> {{ \Carbon\Carbon::parse($row['created_at'])->format('d/m/Y H:i') }}</td>
                                                                    <td>Rp {{ number_format($row['amount'], 0, ',', '.') }}</td>
                                                                    <td>{{ $paymentMethod ?? '-' }}</td>
                                                                    <td>{{ $row['notes'] ?? '-' }}</td>
                                                                    <td>
                                                                        @if ($paymentMethod === 'transfer' && $transferBook)
                                                                            <button
                                                                                type="button"
                                                                                class="btn btn-sm btn-outline-secondary loan-payment-proof-button"
                                                                                data-proof-image="{{ asset('storage/' . $transferBook) }}"
                                                                            >
                                                                                <i class="ri-image-line me-1"></i> Bukti Transfer
                                                                            </button>
                                                                        @elseif ($paymentMethod === 'transfer')
                                                                            <span class="badge bg-warning-subtle text-warning">Bukti tidak tersedia</span>
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                             <tr>
                                                                    <td class="fw-bold"> <strong>Total</strong></td>
                                                                    <td class="fw-bold">Rp {{ number_format($loanPayments->sum('amount'), 0, ',', '.') }}</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="alert alert-info mb-0">
                                                    Belum ada riwayat pelunasan.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!--end col-->

                @endif
            </div><!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade"
        id="paymentModal"
        tabindex="-1"
        data-is-gold="{{ $collateralCategory === 'emas' ? '1' : '0' }}"
        data-gold-price-updated="{{ !empty($goldPriceInfo) && !empty($goldPriceInfo['is_updated']) ? '1' : '0' }}"
    >
        @php
            $isTenggang = $hasLateFine ?? (
                $loan->status === 'tenggang'
                && $loan->jatuh_tempo
                && $loan->jatuh_tempo->lt(today())
            );
            $fullAmountNormal = (int) ($loan->totalPelunasan() ?? 0);
            $fullAmountLate = (int) ($loan->minAmountPaymentDendaPelunasan() ?? 0);
            $partialAmountNormal = (int) ($loan->minAmountPaymentPerpanjangan() ?? 0);
            $partialAmountLate = (int) ($loan->minAmountPaymentDendaPerpanjangan() ?? 0);
            $topUpBaseAmount = (int) ($loan->goldTopUpBaseAmount() ?? 0);
            $topUpChargeNormal = (int) ($loan->extensionChargesAmount() ?? 0);
            $topUpChargeLate = (int) ($loan->extensionChargesAmount(true) ?? 0);
            $selectedFullAmount = $isTenggang ? $fullAmountLate : $fullAmountNormal;
            $selectedPartialAmount = $isTenggang ? $partialAmountLate : $partialAmountNormal;
            $lateFeeFull = max(0, $fullAmountLate - $fullAmountNormal);
            $lateFeePartial = max(0, $partialAmountLate - $partialAmountNormal);
            $selectedTopUpCharge = $isTenggang ? $topUpChargeLate : $topUpChargeNormal;
        @endphp
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title mb-1">Pembayaran Gadai</h5>
                        <p class="text-muted small mb-0">
                            Pilih jenis pembayaran sesuai kondisi pinjaman saat ini.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($collateralCategory === 'emas' && !empty($goldPriceInfo))
                        @php
                            $goldStatus = $goldPriceInfo['status'] ?? 'same';
                            $goldBgClass = match ($goldStatus) {
                                'up' => 'bg-success-subtle border-success',
                                'down' => 'bg-danger-subtle border-danger',
                                default => 'bg-secondary-subtle border-secondary',
                            };
                            $goldTextClass = match ($goldStatus) {
                                'up' => 'text-success',
                                'down' => 'text-danger',
                                default => 'text-secondary',
                            };
                            $goldIconClass = match ($goldStatus) {
                                'up' => 'ri-arrow-up-circle-fill',
                                'down' => 'ri-arrow-down-circle-fill',
                                default => 'ri-checkbox-blank-circle-fill',
                            };
                            $goldMessage = match ($goldStatus) {
                                'up' => 'Harga emas naik, nilai jaminan meningkat',
                                'down' => 'Harga emas turun, nilai jaminan menurun',
                                default => 'Harga emas tetap, tidak ada perubahan',
                            };
                        @endphp

                        @if($goldPriceInfo && !$goldPriceInfo['is_updated'])
                            <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="ri-information-line fs-4 me-2"></i>
                                <div class="ms-2">
                                    Harga emas belum terupdate. Untuk saat ini tidak bisa melakukan melakukan pelunasan atau perpanjangan.
                                </div>
                            </div>
                        @endif

                        <div class="alert {{ $goldBgClass }} {{ $goldTextClass }} d-flex align-items-center mb-3 border" role="alert">
                            <i class="{{ $goldIconClass }} fs-4 me-2"></i>
                            <div>
                                <div class="fw-semibold">
                                    @if ($goldStatus === 'up')
                                        Harga Emas Naik
                                    @elseif ($goldStatus === 'down')
                                        Harga Emas Turun
                                    @else
                                        Harga Emas Stabil
                                    @endif
                                </div>
                                <small class="d-block mt-1">
                                    {{ $goldMessage }}
                                    @if ($goldStatus !== 'same')
                                        <span class="fw-medium">
                                            ({{ $goldStatus === 'up' ? '+' : '-' }}Rp {{ number_format(abs($goldPriceInfo['difference_per_gram'] ?? 0), 0, ',', '.') }}/gram)
                                        </span>
                                    @endif
                                </small>
                                <small class="text-muted d-block mt-1">
                                    Harga saat gadai: Rp {{ number_format($goldPriceInfo['initial_price_per_gram'] ?? 0, 0, ',', '.') }}/gram →
                                    Harga sekarang: Rp {{ number_format($goldPriceInfo['latest_price_per_gram'] ?? 0, 0, ',', '.') }}/gram
                                </small>
                            </div>
                        </div>
                    @endif
                    <div
                        class="payment-status-banner mb-3"
                        data-status="{{ $loan->status }}"
                        data-is-late="{{ $isTenggang ? '1' : '0' }}"
                        data-total-pinjaman="{{ (int) ($loan->total_pinjaman ?? 0) }}"
                        data-total-bunga="{{ (int) ($loan->total_bunga ?? 0) }}"
                        data-full-normal="{{ $fullAmountNormal }}"
                        data-full-late="{{ $fullAmountLate }}"
                        data-partial-normal="{{ $partialAmountNormal }}"
                        data-partial-late="{{ $partialAmountLate }}"
                        data-denda-full="{{ $lateFeeFull }}"
                        data-denda-partial="{{ $lateFeePartial }}"
                        data-gold-shortfall="{{ (int) ($loan->goldShortfallAmount() ?? 0) }}"
                        data-topup-base="{{ $topUpBaseAmount }}"
                        data-topup-charge-normal="{{ $topUpChargeNormal }}"
                        data-topup-charge-late="{{ $topUpChargeLate }}"
                    >
                        <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
                            <div>
                                <div class="text-muted small">Status Pinjaman</div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <span class="badge rounded-pill {{ $isTenggang ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                        {{ $isTenggang ? 'Tenggang' : 'Aktif / Diperpanjang / Jatuh Tempo' }}
                                    </span>
                                    <span class="small text-muted">Jatuh tempo: {{ $loan?->jatuh_tempo?->format('d/m/Y') ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted small">{{ $isTenggang ? 'Tagihan Pelunasan Penuh' : 'Estimasi Pelunasan Penuh' }}</div>
                                <div class="fs-5 fw-bold text-secondary">
                                    Rp {{ number_format($selectedFullAmount, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-2">Pilih Jenis Pembayaran</label>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="form-check form-check-card mb-0">
                                    <input class="form-check-input" type="radio" name="payment_type" id="paymentFull" value="full" checked>
                                    <label class="form-check-label d-block" for="paymentFull">
                                        <div class="card h-100 payment-option-card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">
                                                        {{ $isTenggang ? 'Pelunasan Penuh + Denda' : 'Pelunasan Penuh' }}
                                                    </h6>
                                                    <span class="badge bg-secondary-subtle text-secondary">Sekali Bayar</span>
                                                </div>
                                                <p class="card-text small text-muted mb-2">
                                                    {{ $isTenggang ? 'Melunasi seluruh pokok + bunga + denda keterlambatan.' : 'Melunasi seluruh pokok + bunga.' }}
                                                </p>
                                                <p class="card-text fw-bold text-success mt-2 mb-0">
                                                    Rp {{ number_format($selectedFullAmount, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-check form-check-card mb-0">
                                    <input class="form-check-input" type="radio" name="payment_type" id="paymentPartial" value="partial">
                                    <label class="form-check-label d-block" for="paymentPartial">
                                        <div class="card h-100 payment-option-card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">
                                                        {{ $isTenggang ? 'Pelunasan Sebagian + Denda' : 'Pelunasan Sebagian' }}
                                                    </h6>
                                                    <span class="badge bg-warning-subtle text-warning">Perpanjangan</span>
                                                </div>

                                                <p class="card-text small text-muted mb-2">
                                                    @if($collateralCategory === 'emas' && !empty($goldPriceInfo) && ($goldPriceInfo['status'] ?? 'same') === 'down')
                                                        {{ $isTenggang ? 'Bayar minimal selisih emas turun + bunga + denda perpanjangan.' : 'Bayar minimal selisih emas turun + bunga.' }}
                                                    @elseif($collateralCategory === 'emas')
                                                        {{ $isTenggang ? 'Bayar minimal bunga + denda perpanjangan.' : 'Bayar minimal bunga untuk perpanjangan.' }}
                                                    @else
                                                        {{ $isTenggang ? 'Bayar minimal 10% pokok + bunga + denda perpanjangan.' : 'Bayar minimal 10% pokok + bunga untuk perpanjangan.' }}
                                                    @endif
                                                </p>
                                                <p class="card-text fw-bold text-warning mt-2 mb-0">
                                                    Minimal Rp {{ number_format($selectedPartialAmount, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            @if ($collateralCategory === 'emas' && !empty($goldPriceInfo))
                                @php
                                    $goldPriceStatus = $goldPriceInfo['status'] ?? 'same';
                                    $showTopUp = $goldPriceStatus === 'up';
                                @endphp

                                @if ($showTopUp && $topUpBaseAmount > 0)
                                    <div class="col-12 col-md-6">
                                        <div class="form-check form-check-card mb-0">
                                            <input class="form-check-input" type="radio" name="payment_type" id="paymentTopUp" value="topup">
                                            <label class="form-check-label d-block" for="paymentTopUp">
                                                <div class="card h-100 payment-option-card">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <h6 class="card-title mb-0">
                                                                <i class="ri-arrow-up-circle-fill text-success me-1"></i> Top Up Pinjaman
                                                            </h6>
                                                            <span class="badge bg-success-subtle text-success">Emas Naik</span>
                                                        </div>
                                                        <p class="card-text small text-muted mb-2">
                                                            Kenaikan nilai emas menambah pinjaman. Nasabah wajib membayar bunga, biaya admin top up, dan denda perpanjangan bila lewat jatuh tempo sebelum top up diproses.
                                                        </p>
                                                        <div class="topup-info-list small">
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>Total kenaikan emas</span>
                                                                <span class="fw-semibold text-success">+ Rp {{ number_format($topUpBaseAmount, 0, ',', '.') }}</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>Wajib dibayar: bunga + admin top up{{ $isTenggang ? ' + denda' : '' }}</span>
                                                                <span class="fw-semibold text-danger" id="topUpChargeDisplay">Rp {{ number_format($selectedTopUpCharge, 0, ',', '.') }}</span>
                                                            </div>
                                                            <hr class="my-2">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="fw-semibold">Tambahan pinjaman</span>
                                                                <span class="fw-bold text-success" id="topUpNetDisplay">Rp {{ number_format($topUpBaseAmount, 0, ',', '.') }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="alert alert-warning mt-3 mb-0 py-2" id="topUpInsufficientWarning" style="{{ $topUpBaseAmount < $selectedTopUpCharge ? '' : 'display: none;' }}">
                                                            Total kenaikan emas lebih kecil dari bunga, biaya admin top up, dan denda yang wajib dibayar terlebih dahulu.
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="mb-3" id="partialPaymentTypeContainer" style="display: none;">
                        <label class="form-label">Jenis Pembayaran<span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <div class="form-check form-check-card mb-2">
                                <input class="form-check-input" type="radio" name="cicil_emas" id="cicilEmasTidakPerpanjang" value="tidak_perpanjang" checked>
                                <label class="form-check-label" for="cicilEmasTidakPerpanjang">
                                    <div class="card">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <i class="ri-money-dollar-circle-line me-2 fs-5 text-success"></i>
                                                <span class="fw-semibold">Cicil Pokok</span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="form-check form-check-card mb-2">
                                <input class="form-check-input" type="radio" name="cicil_emas" id="cicilEmasPerpanjangTempo" value="perpanjang_tempo">
                                <label class="form-check-label" for="cicilEmasPerpanjangTempo">
                                    <div class="card">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <i class="ri-money-dollar-circle-line me-2 fs-5 text-success"></i>
                                                <span class="fw-semibold">Perbaharui Tempo</span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="partialPaymentAmountContainer" style="display: none;">
                        <label for="paymentAmount" class="form-label">Jumlah Pembayaran <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control" id="paymentAmount" placeholder="Masukkan jumlah pembayaran" value="{{ number_format($selectedPartialAmount, 0, ',', '.') }}">
                        </div>
                        <div class="form-text">
                            Minimal: <span id="minAmountText">Rp {{ number_format($selectedPartialAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mb-3" id="topUpAdminAmountContainer" style="display: none;">
                        <label for="topUpAdminAmount" class="form-label">Biaya Admin Top Up <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control" id="topUpAdminAmount" placeholder="Masukkan biaya admin top up" value="0">
                        </div>
                        <div class="form-text">
                            Biaya admin hanya dikenakan untuk top up emas dan nominalnya diinput manual.
                        </div>
                    </div>

                    <div class="card payment-breakdown-card mb-3">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Rincian Tagihan Dipilih</div>
                            <div class="payment-breakdown-list small">
                                <div class="d-flex justify-content-between mb-1" id="summaryPrincipalRow">
                                    <span id="summaryPrincipalLabel">Pokok Pinjaman</span>
                                    <span id="summaryPrincipal">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span id="summaryInterestLabel">Bunga</span>
                                    <span id="summaryInterest">Rp 0</span>
                                </div>
                                <div class="justify-content-between mb-1" id="summaryAdminRow" style="display: none;">
                                    <span id="summaryAdminLabel">Admin Top Up</span>
                                    <span id="summaryAdmin">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span id="summaryFineLabel">Denda</span>
                                    <span id="summaryFine">Rp 0</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span id="summaryTotalLabel">Total Bayar</span>
                                    <span class="text-secondary" id="summaryTotal">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <div class="form-check form-check-card mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="paymentCash" value="cash" checked>
                                <label class="form-check-label" for="paymentCash">
                                    <div class="card">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <i class="ri-money-dollar-circle-line me-2 fs-5 text-success"></i>
                                                <span class="fw-semibold">Tunai (Cash)</span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="form-check form-check-card">
                                <input class="form-check-input" type="radio" name="payment_method" id="paymentTransfer" value="transfer">
                                <label class="form-check-label" for="paymentTransfer">
                                    <div class="card">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <i class="ri-bank-card-line me-2 fs-5 text-secondary"></i>
                                                <span class="fw-semibold">Transfer</span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="transferBookContainer" style="display: none;">
                        <label for="transferBook" class="form-label">Bukti Transfer <span class="text-danger">*</span></label>
                        <input class="form-control" type="file" id="transferBook" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Format JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                    </div>

                    <div class="mb-3">
                        <label for="paymentNotes" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="paymentNotes" rows="3" placeholder="Tambahkan catatan untuk pembayaran ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="submitPayment" data-customer-id="{{ $loan->customer_id }}" data-payment-url="{{ route('transactions.loan-payment', ['sbg' => $loan->no_sbg]) }}">
                        <i class="ri-check-line me-1"></i> Proses Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="hapusDendaModal" tabindex="-1" aria-labelledby="hapusDendaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title mb-1" id="hapusDendaModalLabel">Ajukan Hapus Denda</h5>
                        <p class="text-muted small mb-0">
                            Ajukan penghapusan denda keterlambatan untuk keringanan nasabah.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-start" role="alert">
                        <i class="ri-alert-line me-2 mt-1"></i>
                        <div>
                            <strong>Perhatian:</strong> Penghapusan denda memerlukan approval dari Supervisor/Admin/Superadmin sebelum diproses.
                        </div>
                    </div>

                    <div class="card bg-light mb-3">
                        <div class="card-body py-2 px-3">
                            @php
                                $dendaAmount = (int) round($loan->total_pinjaman * $loan->denda_keterlambatan_percentage / 100);
                            @endphp
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Denda Keterlambatan ({{ $loan->denda_keterlambatan_percentage }}%):</span>
                                <span class="fw-bold text-danger">Rp {{ number_format($dendaAmount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="hapusDendaAlasan" class="form-label">Alasan Penghapusan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="hapusDendaAlasan" rows="3" placeholder="Contoh: Toko gadai tutup, nasabah mengalami kesulitan ekonomi..." required></textarea>
                        <div class="form-text">Wajib diisi. Minimal 10 karakter.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning" id="submitHapusDenda" data-transaction-id="{{ $transaction->id ?? $loan->latestTransaction->id ?? '' }}" data-url="{{ route('transaksi.approval.request-hapus-denda', ['transactionId' => $transaction->id ?? $loan->latestTransaction->id ?? 0]) }}">
                        <i class="ri-delete-bin-line me-1"></i> Ajukan Hapus Denda
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/transaksi-gadai-detail.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const submitBtn = document.getElementById('submitHapusDenda');
            if (!submitBtn) return;

            submitBtn.addEventListener('click', function () {
                const alasan = document.getElementById('hapusDendaAlasan').value.trim();
                const transactionId = this.dataset.transactionId;
                const url = this.dataset.url;

                if (!alasan || alasan.length < 10) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Alasan diperlukan',
                        text: 'Masukkan alasan penghapusan denda (minimal 10 karakter).',
                    });
                    return;
                }

                Swal.fire({
                    title: 'Ajukan Hapus Denda?',
                    text: 'Permintaan akan dikirim ke Supervisor untuk approval.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Ajukan',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="ri-loader-4-line me-1 spin"></i> Mengirim...';

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ alasan: alasan }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            bootstrap.Modal.getInstance(document.getElementById('hapusDendaModal')).hide();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message,
                                confirmButtonColor: '#0d6efd',
                            }).then(() => location.reload());
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message || 'Terjadi kesalahan.',
                            });
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat mengirim permintaan.',
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="ri-delete-bin-line me-1"></i> Ajukan Hapus Denda';
                    });
                });
            });
        });
    </script>

@endpush
