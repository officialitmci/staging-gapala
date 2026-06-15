@extends("template.index")

@section("title")
    Detail Kas Cabang
@endsection

@push("css")
    <style>
        .cashflow-page {
            --cash-bg: linear-gradient(135deg, rgba(16, 185, 129, 0.14), rgba(14, 116, 144, 0.08));
            --cash-panel: #ffffff;
            --cash-panel-alt: #f8fafc;
            --cash-border: rgba(148, 163, 184, 0.2);
            --cash-text: #0f172a;
            --cash-muted: #64748b;
            --cash-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        }

        [data-bs-theme="dark"] .cashflow-page {
            --cash-bg: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(15, 23, 42, 0.95));
            --cash-panel: #111827;
            --cash-panel-alt: #172033;
            --cash-border: rgba(148, 163, 184, 0.16);
            --cash-text: #e2e8f0;
            --cash-muted: #94a3b8;
            --cash-shadow: 0 22px 50px rgba(2, 6, 23, 0.4);
        }

        .cashflow-page .hero-card,
        .cashflow-page .cash-card,
        .cashflow-page .cash-table-card {
            background: var(--cash-panel);
            border: 1px solid var(--cash-border);
            box-shadow: var(--cash-shadow);
        }

        .cashflow-page .hero-card {
            background-image: var(--cash-bg);
            border-radius: 24px;
            overflow: hidden;
        }

        .cashflow-page .cash-card,
        .cashflow-page .cash-table-card {
            border-radius: 20px;
        }

        .cashflow-page .cash-card-soft {
            background: var(--cash-panel-alt);
            border: 1px solid var(--cash-border);
            border-radius: 18px;
        }

        .cashflow-page .cash-title,
        .cashflow-page .cash-amount,
        .cashflow-page .cash-label-strong,
        .cashflow-page .table thead th {
            color: var(--cash-text);
        }

        .cashflow-page .cash-muted,
        .cashflow-page .table tbody td {
            color: var(--cash-muted);
        }

        .cashflow-page .metric-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.55);
            color: var(--cash-text);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(12px);
        }

        [data-bs-theme="dark"] .cashflow-page .metric-pill {
            background: rgba(15, 23, 42, 0.55);
            border-color: rgba(148, 163, 184, 0.14);
        }

        .cashflow-page .insight-item + .insight-item {
            border-top: 1px dashed var(--cash-border);
        }

        .cashflow-page .progress {
            background-color: rgba(148, 163, 184, 0.18);
            height: 8px;
        }

        .cashflow-page .table > :not(caption) > * > * {
            background-color: transparent;
            border-bottom-color: var(--cash-border);
            vertical-align: middle;
        }

        .cashflow-page .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .cashflow-page .breakdown-card {
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .cashflow-page .breakdown-card:hover {
            transform: translateY(-2px);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .cashflow-page .empty-state {
            min-height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--cash-muted);
        }
    </style>
@endpush

@section("main")
    @php
        $formatCurrency = fn ($amount) => "Rp " . number_format((int) $amount, 0, ",", ".");
        $totalFlow = (int) $incomeSummary->total + (int) $expenseSummary->total;
        $incomeShare = $totalFlow > 0 ? round(((int) $incomeSummary->total / $totalFlow) * 100) : 0;
        $expenseShare = $totalFlow > 0 ? 100 - $incomeShare : 0;
        $highestIncome = $incomeBreakdown->first();
        $filterPeriodLabel = \Carbon\Carbon::parse($filterStartDate)->translatedFormat("d M Y") . " - " . \Carbon\Carbon::parse($filterEndDate)->translatedFormat("d M Y");
    @endphp

    <div class="page-content cashflow-page">
        <div class="container-fluid mb-4">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 cash-title">
                            <a href="{{ route("dashboard") }}" class="text-decoration-none text-muted">
                                <i class="ri-arrow-left-line me-1"></i>
                            </a>
                            Detail Kas Cabang
                        </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route("dashboard") }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Detail Kas Cabang</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card hero-card border-0 mb-4">
                <div class="card-body p-4 p-lg-5">
                    <div class="row align-items-center g-4">
                        <div class="col-xl-7">
                            <span class="metric-pill mb-3">
                                <i class="ri-bank-line"></i>
                                {{ $selectedBranchLabel }}
                            </span>
                            <h2 class="cash-title mb-2">Pantau arus kas masuk dan keluar dalam satu layar kerja.</h2>
                            <p class="cash-muted fs-15 mb-4">
                                Fokus pada posisi saldo, ritme transaksi pada periode terpilih, dan jenis pemasukan yang paling berkontribusi ke kas cabang.
                            </p>

                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <div class="cash-card-soft p-3 h-100">
                                        <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Saldo cabang saat ini</p>
                                        <h3 class="cash-amount mb-1">{{ $formatCurrency($visibleBranchBalance) }}</h3>
                                        <span class="badge bg-success-subtle text-success">
                                            {{ $selectedBranchId ? "Posisi saldo live cabang" : "Akumulasi saldo cabang terpilih" }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="cash-card-soft p-3 h-100">
                                        <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Cashflow bersih</p>
                                        <h3 class="cash-amount mb-1 {{ $netCashflow >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $formatCurrency($netCashflow) }}
                                        </h3>
                                        <span class="cash-muted fs-12">Akumulasi seluruh log cabang</span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="cash-card-soft p-3 h-100">
                                        <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Transaksi tercatat</p>
                                        <h3 class="cash-amount mb-1">{{ number_format($transactionCount, 0, ",", ".") }}</h3>
                                        <span class="cash-muted fs-12">{{ $filterPeriodLabel }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-5">
                            <div class="cash-card-soft p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <p class="text-uppercase fw-semibold cash-muted mb-1 fs-12">Performa periode</p>
                                        <h4 class="cash-title mb-0">{{ $formatCurrency($todayNet) }}</h4>
                                    </div>
                                    <span class="badge {{ $todayIncomeDelta >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                        {{ $todayIncomeDelta >= 0 ? "+" : "" }}{{ $formatCurrency($todayIncomeDelta) }}
                                    </span>
                                </div>

                                <div class="insight-item py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="cash-label-strong fw-semibold">Kas masuk periode</div>
                                        <div class="cash-muted fs-13">Pendapatan yang tercatat dalam filter aktif</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="cash-title fw-semibold">{{ $formatCurrency($todayIncome) }}</div>
                                    </div>
                                </div>
                                <div class="insight-item py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="cash-label-strong fw-semibold">Kas keluar periode</div>
                                        <div class="cash-muted fs-13">Pencairan dan pengeluaran dalam filter aktif</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="cash-title fw-semibold">{{ $formatCurrency($todayExpense) }}</div>
                                    </div>
                                </div>
                                <div class="insight-item pt-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="cash-label-strong fw-semibold">Coverage ratio</div>
                                        <div class="cash-muted fs-13">Perbandingan pendapatan terhadap pengeluaran</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="cash-title fw-semibold">{{ number_format($coverageRatio, 1, ",", ".") }}%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card cash-card mb-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route("kas-cabang") }}">
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session("error"))
                            <div class="alert alert-danger mb-3" role="alert">
                                {{ session("error") }}
                            </div>
                        @endif
                        <div class="row g-3 align-items-end">
                            <div class="col-xl-4 col-lg-6">
                                <label for="branch_id" class="form-label fw-semibold cash-title">Filter Cabang</label>
                                @if ($canViewAllBranches)
                                    <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                        <option value="">Semua Cabang</option>
                                        @foreach ($branches as $branchOption)
                                            <option value="{{ $branchOption->id }}" @selected((string) $selectedBranchId === (string) $branchOption->id)>
                                                {{ $branchOption->name }}{{ $branchOption->code ? " (" . $branchOption->code . ")" : "" }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control" value="{{ $selectedBranchLabel }}" readonly>
                                @endif
                            </div>
                            <div class="col-xl-3 col-lg-6">
                                <label for="start_date" class="form-label fw-semibold cash-title">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ request('start_date', $filterStartDate) }}">
                            </div>
                            <div class="col-xl-3 col-lg-6">
                                <label for="end_date" class="form-label fw-semibold cash-title">Tanggal Selesai</label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ request('end_date', $filterEndDate) }}">
                            </div>
                            <div class="col-xl-2 col-lg-6">
                                <label for="no_sbg" class="form-label fw-semibold cash-title">Nomor SBG</label>
                                <input type="text" name="no_sbg" id="no_sbg" class="form-control @error('no_sbg') is-invalid @enderror" placeholder="Cari no SBG" value="{{ request('no_sbg', $filterNoSbg) }}">
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-filter-3-line me-1"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route("kas-cabang") }}" class="btn btn-light">
                                        <i class="ri-refresh-line me-1"></i> Reset
                                    </a>
                                    <a href="{{ route("kas-cabang.report.download", request()->only(["branch_id", "start_date", "end_date", "no_sbg"])) }}" class="btn btn-success">
                                        <i class="ri-file-excel-2-line me-1"></i> Download Report
                                    </a>
                                    <span class="cash-muted fs-13 align-self-center">
                                        Periode aktif: {{ $filterPeriodLabel }}{{ $filterNoSbg ? " • SBG: " . $filterNoSbg : "" }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card cash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Pemasukan total</p>
                                    <h4 class="cash-title mb-2">{{ $formatCurrency($incomeSummary->total) }}</h4>
                                </div>
                                <a href="#aktivitas">
                                    <span class="avatar-sm rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                                        <i class="ri-arrow-left-down-line fs-18"></i>
                                    </span>
                                </a>
                            </div>
                            <div class="progress mt-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $incomeShare }}%"></div>
                            </div>
                            <div class="cash-muted fs-13 mt-2">Kontribusi {{ $incomeShare }}% dari total arus kas</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card cash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Pengeluaran total</p>
                                    <h4 class="cash-title mb-2">{{ $formatCurrency($expenseSummary->total) }}</h4>
                                </div>
                                <span class="avatar-sm rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center">
                                    <i class="ri-arrow-right-up-line fs-18"></i>
                                </span>
                            </div>
                            <div class="progress mt-3">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $expenseShare }}%"></div>
                            </div>
                            <div class="cash-muted fs-13 mt-2">Pengeluaran terbesar dari pencairan pinjaman</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card cash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Neraca bulan ini</p>
                                    <h4 class="cash-title mb-2 {{ $monthNet >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $formatCurrency($monthNet) }}
                                    </h4>
                                </div>
                                <span class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                                    <i class="ri-calendar-event-line fs-18"></i>
                                </span>
                            </div>
                            <div class="cash-muted fs-13">Masuk {{ $formatCurrency($monthIncome) }}</div>
                            <div class="cash-muted fs-13">Keluar {{ $formatCurrency($monthExpense) }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <a href="{{ route("uang-kelebihan") }}" class="text-decoration-none">
                        <div class="card cash-card h-100 mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-uppercase fw-semibold cash-muted mb-2 fs-12">Uang Kelebihan Nasabah</p>
                                        <h4 class="cash-title mb-2">{{ $formatCurrency($auctionProfit) }}</h4>
                                    </div>
                                    <span class="avatar-sm rounded-circle bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center">
                                        <i class="ri-safe-2-line fs-18"></i>
                                    </span>
                                </div>
                                <div class="cash-muted fs-13">Bisa dipakai {{ $formatCurrency($dummyExcessCustomerFunds["available"]) }}</div>
                                <div class="cash-muted fs-13">Dibekukan {{ $formatCurrency($dummyExcessCustomerFunds["frozen"]) }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-8">
                    <div class="card cash-table-card h-100 mb-0">
                        <div class="card-header border-0 pt-4 px-4 pb-0 bg-transparent">
                            <div class="d-flex flex-wrap gap-3 justify-content-between align-items-start">
                                <div>
                                    <h5 class="cash-title mb-1">Tren Arus Kas</h5>
                                    <p class="cash-muted mb-0">Bandingkan pemasukan dan pengeluaran pada periode {{ $filterPeriodLabel }}.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-3 px-lg-4">
                            <div id="branch-cashflow-trend" style="min-height: 320px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card cash-table-card h-100 mb-0">
                        <div class="card-header border-0 pt-4 px-4 pb-0 bg-transparent">
                            <h5 class="cash-title mb-1">Komposisi Pendapatan</h5>
                            <p class="cash-muted mb-0">Prioritaskan area yang paling mempengaruhi arus kas.</p>
                        </div>
                        <div class="card-body pt-3">
                            @foreach ($incomeBreakdown as $item)
                                @php
                                    $share = (int) $incomeSummary->total > 0 ? min(100, round(($item["amount"] / max(1, (int) $incomeSummary->total)) * 100, 2)) : 0;
                                @endphp
                                <div class="breakdown-card cash-card-soft p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar-xs rounded-circle bg-{{ $item["tone"] }}-subtle text-{{ $item["tone"] }} d-inline-flex align-items-center justify-content-center">
                                                <i class="{{ $item["icon"] }}"></i>
                                            </span>
                                            <span class="cash-label-strong fw-semibold">{{ $item["label"] }}</span>
                                        </div>
                                        <span class="cash-title fw-semibold">{{ $formatCurrency($item["amount"]) }}</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-{{ $item["tone"] === "dark" ? "secondary" : $item["tone"] }}" role="progressbar" style="width: {{ $share }}%"></div>
                                    </div>
                                    <div class="cash-muted fs-12 mt-2">
                                        {{ number_format($share, 2, ",", ".") }}% dari total pemasukan
                                        @if ($loop->first && $highestIncome && $highestIncome["amount"] > 0)
                                            • kontributor terbesar saat ini
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="aktivitas">
                <div class="col-12">
                    <div class="card cash-table-card mb-0">
                        <div class="card-header border-0 pt-4 px-4 pb-0 bg-transparent">
                            <div class="d-flex flex-wrap gap-3 justify-content-between align-items-start">
                                <div>
                                    <h5 class="cash-title mb-1">Aktivitas Kas Terkini</h5>
                                    <p class="cash-muted mb-0">Log transaksi terbaru agar operator cepat melacak perubahan saldo.</p>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Menampilkan {{ $recentLogs->count() }} dari {{ $recentLogs->total() }} transaksi
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($recentLogs->isEmpty())
                                <div class="empty-state">
                                    <div>
                                        <div class="avatar-md mx-auto mb-3 rounded-circle bg-light text-muted d-flex align-items-center justify-content-center">
                                            <i class="ri-database-2-line fs-24"></i>
                                        </div>
                                        <h6 class="cash-title mb-1">Belum ada data kas cabang</h6>
                                        <p class="mb-0">Transaksi yang masuk ke `TransactionLog` akan muncul di tabel ini.</p>
                                    </div>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Waktu</th>
                                                <th>Cabang</th>
                                                <th>Tipe</th>
                                                <th>Referensi</th>
                                                <th>Operator</th>
                                                <th>Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentLogs as $log)
                                                @php
                                                    $reference = collect([
                                                        "Bunga" => $log->amount_bunga,
                                                        "Denda" => $log->amount_denda,
                                                        "Admin" => $log->amount_admin,
                                                        "Cetak SBG" => $log->amount_cetak_sbg,
                                                        "Lelang" => $log->amount_lelang,
                                                        "Pinjaman" => $log->amount_pinjaman,
                                                        "Top up" => $log->amount_topup,
                                                        "Setor" => $log->amount_setor,
                                                    ])->filter(fn ($amount) => (int) $amount > 0)->keys()->implode(", ");
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="cash-label-strong fw-semibold">{{ $log->created_at?->format("d M Y") ?? "-" }}</div>
                                                        <div class="cash-muted fs-12">{{ $log->created_at?->format("H:i") ?? "-" }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="cash-label-strong fw-semibold">{{ $log->branch?->name ?? "-" }}</div>
                                                        <div class="cash-muted fs-12">{{ $log->branch?->code ?? "-" }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $log->type === "income" ? "bg-success-subtle text-success" : "bg-danger-subtle text-danger" }}">
                                                            {{ $log->type === "income" ? "Kas Masuk" : "Kas Keluar" }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="cash-label-strong fw-semibold">{{ $reference ?: "Mutasi transaksi" }}</div>
                                                        <div class="cash-muted fs-12">
                                                            {{ $log->transaction?->loan?->no_sbg ?? ($log->transaction?->number ?? ("TRX-" . str_pad($log->transaction_id ?? 0, 6, "0", STR_PAD_LEFT))) }}
                                                        </div>
                                                    </td>
                                                    <td>{{ $log->createdBy?->name ?? "-" }}</td>
                                                    <td class="fw-semibold {{ $log->type === "income" ? "text-success" : "text-danger" }}">
                                                    <div>
                                                        {{ $log->type === "income" ? "+" : "-" }}{{ $formatCurrency($log->amount_total) }}
                                                    </div>

                                                    @php
                                                        $paymentMethods = $log->transaction?->loanPayments
                                                            ?->pluck('payment_method')
                                                            ->filter()
                                                            ->unique()
                                                            ->map(fn ($method) => ucwords(str_replace('_', ' ', $method)))
                                                            ->implode(', ');
                                                    @endphp

                                                    <div class="cash-muted fs-12 fw-normal">
                                                        Metode: {{ $paymentMethods ?: '-' }}
                                                    </div>
                                                </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4 d-flex justify-content-end">
                                    {{ $recentLogs->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const chartElement = document.querySelector("#branch-cashflow-trend");

            if (!chartElement || typeof ApexCharts === "undefined") {
                return;
            }

            const isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
            const labels = @json($trendSeries->pluck("label"));
            const incomeSeries = @json($trendSeries->pluck("income"));
            const expenseSeries = @json($trendSeries->pluck("expense"));
            const netSeries = @json($trendSeries->pluck("net"));

            const options = {
                chart: {
                    height: 320,
                    type: "line",
                    toolbar: { show: false },
                    foreColor: isDark ? "#94a3b8" : "#64748b"
                },
                series: [
                    { name: "Kas Masuk", type: "column", data: incomeSeries },
                    { name: "Kas Keluar", type: "column", data: expenseSeries },
                    { name: "Net", type: "line", data: netSeries }
                ],
                colors: ["#10b981", "#f97316", "#0f766e"],
                stroke: {
                    width: [0, 0, 3],
                    curve: "smooth"
                },
                plotOptions: {
                    bar: {
                        columnWidth: "36%",
                        borderRadius: 6
                    }
                },
                dataLabels: { enabled: false },
                xaxis: {
                    categories: labels,
                    axisBorder: { color: isDark ? "rgba(148, 163, 184, 0.2)" : "rgba(148, 163, 184, 0.28)" },
                    axisTicks: { color: isDark ? "rgba(148, 163, 184, 0.2)" : "rgba(148, 163, 184, 0.28)" }
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat("id-ID").format(Math.round(value));
                        }
                    }
                },
                grid: {
                    borderColor: isDark ? "rgba(148, 163, 184, 0.14)" : "rgba(148, 163, 184, 0.2)",
                    strokeDashArray: 4
                },
                legend: {
                    position: "top",
                    horizontalAlign: "left"
                },
                tooltip: {
                    shared: true,
                    y: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat("id-ID").format(Math.round(value));
                        }
                    }
                }
            };

            new ApexCharts(chartElement, options).render();
        });
    </script>
@endpush
