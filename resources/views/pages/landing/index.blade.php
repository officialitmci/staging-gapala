<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Breakdown Gadai | GAPALA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --gapala-blue: #11188f;
            --gapala-blue-dark: #080d59;
            --gapala-red: #d71920;
            --gapala-light: #f5f7ff;
            --gapala-text: #1f2937;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #f7f9ff 0%, #ffffff 45%, #eef2ff 100%);
            color: var(--gapala-text);
            min-height: 100vh;
        }

        .landing-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid rgba(17, 24, 143, 0.1);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .navbar-logo {
            height: 48px;
            width: auto;
        }

        .hero-section {
            position: relative;
            padding: 80px 0 60px;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            background: rgba(17, 24, 143, 0.08);
            border-radius: 50%;
            top: -160px;
            right: -120px;
            z-index: 0;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            background: rgba(215, 25, 32, 0.08);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: var(--gapala-blue);
            border: 1px solid rgba(17, 24, 143, 0.12);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(17, 24, 143, 0.08);
        }

        .hero-title {
            font-size: clamp(34px, 5vw, 58px);
            font-weight: 800;
            line-height: 1.08;
            color: var(--gapala-blue-dark);
            letter-spacing: -1px;
            margin-top: 22px;
        }

        .hero-title span {
            color: var(--gapala-red);
        }

        .hero-desc {
            font-size: 17px;
            color: #5b6475;
            max-width: 620px;
            margin-top: 18px;
        }

        .search-card {
            background: #ffffff;
            border: 1px solid rgba(17, 24, 143, 0.08);
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.10);
            padding: 28px;
        }

        .search-card-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--gapala-blue-dark);
        }

        .form-control {
            height: 54px;
            border-radius: 14px;
            border-color: #dbe2f0;
        }

        .form-control:focus {
            border-color: var(--gapala-blue);
            box-shadow: 0 0 0 0.2rem rgba(17, 24, 143, 0.12);
        }

        .btn-gapala {
            height: 54px;
            border-radius: 14px;
            background: var(--gapala-blue);
            border-color: var(--gapala-blue);
            color: #ffffff;
            font-weight: 700;
            padding: 0 22px;
        }

        .btn-gapala:hover {
            background: var(--gapala-blue-dark);
            border-color: var(--gapala-blue-dark);
            color: #ffffff;
        }

        .btn-callcenter {
            height: 38px;
            font-size: 14px;
            background: var(--gapala-blue);
            border-color: var(--gapala-blue);
            color: #ffffff;
        }

        .btn-callcenter:hover {
            background: var(--gapala-blue-dark);
            border-color: var(--gapala-blue-dark);
            color: #ffffff;
        }

        .btn-outline-gapala {
            border-radius: 12px;
            border-color: var(--gapala-blue);
            color: var(--gapala-blue);
            font-weight: 700;
        }

        .btn-outline-gapala:hover {
            background: var(--gapala-blue);
            color: #ffffff;
        }

        .info-card {
            background: var(--gapala-blue-dark);
            color: #ffffff;
            border-radius: 24px;
            padding: 28px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .info-card::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -70px;
            bottom: -70px;
            background: rgba(215, 25, 32, 0.35);
            border-radius: 50%;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 22px 0 0;
        }

        .info-list li {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
            color: rgba(255, 255, 255, 0.9);
        }

        .info-list i {
            color: #ffffff;
            background: var(--gapala-red);
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .result-section {
            position: relative;
            z-index: 1;
            padding: 10px 0 70px;
        }

        .result-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(17, 24, 143, 0.08);
            box-shadow: 0 18px 48px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .result-header {
            background: linear-gradient(135deg, var(--gapala-blue), var(--gapala-blue-dark));
            color: #ffffff;
            padding: 24px 28px;
        }

        .result-header h4 {
            margin: 0;
            font-weight: 800;
        }

        .result-body {
            padding: 28px;
        }

        .meta-box {
            background: var(--gapala-light);
            border-radius: 18px;
            padding: 18px;
            height: 100%;
        }

        .meta-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .meta-value {
            font-weight: 800;
            color: var(--gapala-blue-dark);
        }

        .table thead th {
            background: #f1f4ff;
            color: var(--gapala-blue-dark);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .table td,
        .table th {
            vertical-align: middle;
            white-space: nowrap;
        }

        .table-success-custom {
            background: rgba(25, 135, 84, 0.08);
        }

        .empty-state {
            background: #ffffff;
            border-radius: 24px;
            padding: 32px;
            border: 1px dashed rgba(17, 24, 143, 0.25);
            text-align: center;
            color: #6b7280;
        }

        .footer {
            margin-top: auto;
            background: #ffffff;
            border-top: 1px solid rgba(17, 24, 143, 0.08);
            padding: 22px 0;
            color: #6b7280;
            font-size: 14px;
        }

        #print-interest-breakdown {
            display: none;
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 48px 0 36px;
            }

            .navbar-logo {
                height: 38px;
            }

            .search-card,
            .info-card,
            .result-body {
                padding: 20px;
            }

            .result-header {
                padding: 20px;
            }

            .btn-gapala {
                width: 100%;
            }
        }

        #print-interest-breakdown {
    display: none;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    body.printing-breakdown .landing-wrapper > *:not(main) {
        display: none !important;
    }

    body.printing-breakdown main > *:not(.result-section) {
        display: none !important;
    }

    body.printing-breakdown .result-section {
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    body.printing-breakdown .result-section .container,
    body.printing-breakdown .result-card,
    body.printing-breakdown .result-body {
        display: block !important;
        max-width: none !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        border: 0 !important;
    }

    body.printing-breakdown .result-header,
    body.printing-breakdown .row,
    body.printing-breakdown .table-responsive,
    body.printing-breakdown .alert {
        display: none !important;
    }

    body.printing-breakdown #print-interest-breakdown {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .interest-print-wrapper {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: Arial, sans-serif !important;
        color: #000 !important;
        font-size: 11px !important;
    }

    .interest-print-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        border-bottom: 2px solid #11188f !important;
        padding-bottom: 8px !important;
        margin-bottom: 10px !important;
    }

    .interest-print-title {
        font-size: 16px !important;
        font-weight: 800 !important;
        margin: 0 !important;
    }

    .interest-print-subtitle {
        font-size: 10px !important;
        margin: 2px 0 0 0 !important;
    }

    .interest-print-logo {
        height: 34px !important;
        width: auto !important;
    }

    .interest-print-meta {
        margin-bottom: 10px !important;
    }

    .interest-print-meta-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 5px 16px !important;
        font-size: 10px !important;
    }

    .interest-print-meta-item {
        display: flex !important;
        line-height: 1.3 !important;
    }

    .interest-print-meta-label {
        width: 105px !important;
        font-weight: 700 !important;
        flex-shrink: 0 !important;
    }

    .interest-print-table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 10px !important;
        margin: 0 !important;
    }

    .interest-print-table th,
    .interest-print-table td {
        border: 1px solid #333 !important;
        padding: 5px 6px !important;
        line-height: 1.25 !important;
    }

    .interest-print-footer {
        display: flex !important;
        justify-content: space-between !important;
        margin-top: 12px !important;
        font-size: 10px !important;
    }
}
    </style>
</head>

<body>
<div class="landing-wrapper">

    <nav class="navbar navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing.breakdown') }}">
                <img src="{{ asset('assets/images/logo/gapala-logo.png') }}" class="navbar-logo" alt="GAPALA">
            </a>

            <a href="https://wa.me/628113332526" target="_blank" class="btn btn-callcenter rounded-pill">
                <i class="ri-phone-line"></i> Call Center
            </a>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="container hero-content">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="hero-badge">
                            <i class="ri-shield-check-line"></i>
                            Layanan Informasi Nasabah
                        </div>

                        <h1 class="hero-title">
                            Cek Estimasi <span>Pembayaran Gadai</span>
                        </h1>

                        <p class="hero-desc">
                            Masukkan No SBG untuk melihat estimasi breakdown pembayaran, bunga,
                            dan jadwal jatuh tempo gadai secara cepat dan mudah.
                        </p>
                    </div>

                    <div class="col-lg-5">
                        <div class="search-card">
                            <div class="mb-3">
                                <div class="search-card-title">Cari Data Gadai</div>
                                <p class="text-muted mb-0 mt-1">
                                    Gunakan nomor SBG yang tertera pada transaksi gadai Anda.
                                </p>
                            </div>

                            <form id="estimationForm" method="POST" action="{{ route('landing.breakdown') }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="no_sbg" class="form-label fw-bold">No SBG</label>
                                    <input
                                        type="text"
                                        id="no_sbg"
                                        name="no_sbg"
                                        class="form-control @error('no_sbg') is-invalid @enderror"
                                        placeholder="Contoh: GPL-000001"
                                        value="{{ old('no_sbg', request('no_sbg')) }}"
                                        required
                                    >

                                    @error('no_sbg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @error('g-recaptcha-response')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="button" id="btnOpenCaptcha" class="btn btn-gapala w-100">
                                    <i class="ri-search-line me-1"></i>
                                    Cek Estimasi
                                </button>
                            </form>

                            @if(isset($notFound) && $notFound)
                                <div class="alert alert-danger mt-3 mb-0">
                                    <i class="ri-error-warning-line me-1"></i>
                                    No SBG tidak ditemukan.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-lg-4">
                        <div class="info-card">
                            <h5 class="fw-bold mb-1">Informasi yang Ditampilkan</h5>
                            <p class="mb-0 opacity-75">
                                Ringkasan simulasi kewajiban gadai.
                            </p>

                            <ul class="info-list">
                                <li>
                                    <i class="ri-calendar-check-line"></i>
                                    <span>Estimasi jatuh tempo setiap periode.</span>
                                </li>
                                <li>
                                    <i class="ri-money-dollar-circle-line"></i>
                                    <span>Perhitungan bunga dan total pembayaran.</span>
                                </li>
                                <li>
                                    <i class="ri-printer-line"></i>
                                    <span>Breakdown dapat dicetak sebagai dokumen.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        @if(empty($loan))
                            <div class="empty-state h-100 d-flex flex-column justify-content-center">
                                <div class="mb-3">
                                    <i class="ri-file-search-line" style="font-size: 46px; color: var(--gapala-blue);"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Belum Ada Data Ditampilkan</h5>
                                <p class="mb-0">
                                    Silakan masukkan No SBG terlebih dahulu untuk melihat breakdown pembayaran gadai.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        @if(!empty($loan))
            <section class="result-section">
                <div class="container">
                    <div class="result-card">
                        <div class="result-header d-flex flex-column flex-md-row justify-content-between gap-3">
                            <div>
                                <h4>Estimasi Pembayaran Gadai</h4>
                                <div class="opacity-75 mt-1">
                                    No SBG: {{ $loan->no_sbg ?? '-' }}
                                </div>
                            </div>

                            @if(!empty($simulationSchedule))
                                <button type="button" class="btn btn-light fw-bold" id="btnPrintInterestBreakdown">
                                    <i class="ri-printer-line me-1"></i>
                                    Cetak Breakdown
                                </button>
                            @endif
                        </div>

                        <div class="result-body">
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Nasabah</div>
                                        <div class="meta-value">
                                            @php
                                                $name = $loan->customer?->name ?? '-';

                                                $maskedName = $name !== '-'
                                                    ? collect(explode(' ', $name))->map(function ($word) {
                                                        $length = strlen($word);

                                                        if ($length <= 2) {
                                                            return str_repeat('*', $length);
                                                        }

                                                        return substr($word, 0, 2)
                                                            . str_repeat('*', max($length - 4, 3))
                                                            . substr($word, -2);
                                                    })->implode(' ')
                                                    : '-';
                                            @endphp

                                            {{ $maskedName }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Cabang</div>
                                        <div class="meta-value">{{ $loan->branch?->name ?? '-' }}</div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Tanggal Transaksi</div>
                                        <div class="meta-value">
                                            {{ $loan->created_at ? \Carbon\Carbon::parse($loan->created_at)->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Tenor</div>
                                        <div class="meta-value">
                                            {{ (int) ($loan->loan_period_days ?? 0) }} hari
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Pokok Awal</div>
                                        <div class="meta-value">
                                            Rp {{ number_format((int) ($loan->total_pinjaman ?? 0), 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="meta-box">
                                        <div class="meta-label">Tipe Perhitungan</div>
                                        <div class="meta-value">
                                            {{ ucfirst($loan->tipe_perhitungan_bunga ?? '-') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if(!empty($simulationSchedule) && count($simulationSchedule) > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Periode</th>
                                                <th>Pokok Awal</th>
                                                <th>Bunga</th>
                                                <th>Pinjaman + Bunga</th>
                                                <th>Estimasi Jatuh Tempo</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($simulationSchedule as $row)
                                                <tr class="{{ $row['is_past_start'] ? 'table-success-custom' : '' }}">
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            {{ $row['period'] }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        Rp {{ number_format($row['principal'], 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        Rp {{ number_format($row['total_interest'], 0, ',', '.') }}
                                                    </td>
                                                    <td class="fw-bold text-primary">
                                                        Rp {{ number_format($row['repayment'], 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($row['due_date'])->format('d F Y') }}
                                                    </td>
                                                    <td>
                                                        @if($row['is_past_start'])
                                                            <span class="badge bg-success">Berjalan</span>
                                                        @else
                                                            <span class="badge bg-secondary">Akan Datang</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info mb-3">
                                    <i class="ri-information-line me-1"></i>
                                    Breakdown tidak tersedia. Menampilkan ringkasan pelunasan.
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Pokok Pinjaman</th>
                                                <th>Total Pelunasan</th>
                                                <th>Jatuh Tempo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    Rp {{ number_format($loan->total_pinjaman ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="fw-bold text-primary">
                                                    Rp {{ number_format($loan->total_pelunasan ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td>
                                                    {{ $loan->jatuh_tempo
                                                        ? \Carbon\Carbon::parse($loan->jatuh_tempo)->format('d F Y')
                                                        : '-' }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <div id="print-interest-breakdown">
                                <div class="interest-print-wrapper">
                                    <div class="interest-print-header">
                                        <div>
                                            <h1 class="interest-print-title ps-3">Breakdown Perhitungan Bunga Gadai</h1>
                                            <p class="interest-print-subtitle">Dokumen informasi simulasi kewajiban gadai</p>
                                        </div>
                                        <div>
                                            <img class="interest-print-logo" src="{{ asset('assets/images/logo/gapala-logo.png') }}" alt="Gapala">
                                        </div>
                                    </div>

                                    <div class="interest-print-meta">
                                        <div class="interest-print-meta-grid">
                                            <div class="interest-print-meta-item">
                                                <div class="interest-print-meta-label">No SBG</div>
                                                <div>: {{ $loan->no_sbg ?? '-' }}</div>
                                            </div>
                                            <div class="interest-print-meta-item">
                                                <div class="interest-print-meta-label">Cabang</div>
                                                <div>: {{ $loan->branch?->name ?? '-' }}</div>
                                            </div>
                                            <div class="interest-print-meta-item">
                                                <div class="interest-print-meta-label">Nasabah</div>
                                                <div>
                                                    :
                                                    @php
                                                        $name = $loan->customer?->name ?? '-';

                                                        $maskedName = $name !== '-'
                                                            ? collect(explode(' ', $name))->map(function ($word) {
                                                                $length = strlen($word);

                                                                if ($length <= 2) {
                                                                    return str_repeat('*', $length);
                                                                }

                                                                return substr($word, 0, 2)
                                                                    . str_repeat('*', max($length - 4, 3))
                                                                    . substr($word, -2);
                                                            })->implode(' ')
                                                            : '-';
                                                    @endphp

                                                    {{ $maskedName }}
                                                </div>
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
                                                <div>: {{ $loan->created_at ? \Carbon\Carbon::parse($loan->created_at)->format('d/m/Y') : '-' }}</div>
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
                                                <tr>
                                                    <td>{{ $row['period'] }}</td>
                                                    <td>Rp {{ number_format($row['principal'], 0, ',', '.') }}</td>
                                                    <td>Rp {{ number_format($row['total_interest'], 0, ',', '.') }}</td>
                                                    <td>Rp {{ number_format($row['repayment'], 0, ',', '.') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($row['due_date'])->format('d F Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="interest-print-footer">
                                        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
                                        <div>No SBG: {{ $loan->no_sbg ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>

    <div class="modal fade" id="captchaModal" tabindex="-1" aria-labelledby="captchaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="captchaModalLabel">
                        Verifikasi Keamanan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center">
                    <p class="text-muted mb-3">
                        Selesaikan verifikasi berikut sebelum melihat estimasi pembayaran.
                    </p>

                    <div class="d-flex justify-content-center">
                        <div
                            class="g-recaptcha"
                            data-sitekey="{{ config('services.recaptcha.site_key') }}"
                            data-callback="onCaptchaSuccess"
                        ></div>
                    </div>

                    <div id="captchaError" class="text-danger small mt-3 d-none">
                        Silakan selesaikan reCAPTCHA terlebih dahulu.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <div>© {{ date('Y') }} GAPALA. Gadai Pasti Lancar.</div>
            <div class="fw-semibold text-primary">Aman • Cepat • Transparan</div>
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    const estimationForm = document.getElementById('estimationForm');
    const btnOpenCaptcha = document.getElementById('btnOpenCaptcha');
    const captchaModalElement = document.getElementById('captchaModal');
    const captchaModal = new bootstrap.Modal(captchaModalElement);
    const captchaError = document.getElementById('captchaError');

    btnOpenCaptcha.addEventListener('click', function () {
        const noSbgInput = document.getElementById('no_sbg');

        if (!noSbgInput.value.trim()) {
            noSbgInput.reportValidity();
            return;
        }

        captchaError.classList.add('d-none');

        if (typeof grecaptcha !== 'undefined') {
            grecaptcha.reset();
        }

        captchaModal.show();
    });

    function onCaptchaSuccess() {
        captchaError.classList.add('d-none');
        captchaModal.hide();

        setTimeout(function () {
            estimationForm.submit();
        }, 300);
    }
</script>

<script>
    const printButton = document.getElementById('btnPrintInterestBreakdown');

    if (printButton) {
        printButton.addEventListener('click', function () {
            document.body.classList.add('printing-breakdown');

            setTimeout(function () {
                window.print();
            }, 100);
        });

        window.addEventListener('afterprint', function () {
            document.body.classList.remove('printing-breakdown');
        });
    }
</script>
</body>
</html>
