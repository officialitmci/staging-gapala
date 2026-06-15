@extends("template.index")

@section("title")
    Gapala | Detail Approval Gadai
@endsection

@push("css")
    <link rel="stylesheet" href="{{ asset("css/approval-gadai-detail.css") }}">
@endpush

@section("main")
    @php
        $summary = $transactionTypeSummary ?? [];
        $approvalType = $normalizedApprovalType ?? "pinjaman";
        $summaryKey = $summary["key"] ?? $approvalType;
        $transaction = $approval->transaction;
        $loan = $transaction->loan;
        $pawnItem = $loan?->pawnItem;
        $vehicleItem = $pawnItem?->vehicleItem;
        $goldPriceInfo = $summary["gold_price_info"] ?? null;
        $showGoldDifference = (bool) ($summary["show_gold_difference"] ?? false);
        $showLateFine = (bool) ($summary["show_late_fine"] ?? false);
        $isVehicleCategory = (bool) ($summary["is_vehicle_category"] ?? false);
        $currency = static fn($amount) => "Rp " . number_format((int) $amount, 0, ",", ".");
        $typeIcon = match ($approvalType) {
            "topup" => "ri-arrow-up-circle-line",
            "perpanjangan" => "ri-time-line",
            "hapus_denda" => "ri-delete-bin-line",
            default => "ri-hand-coin-line",
        };
        $typeBadgeClass = match ($approvalType) {
            "topup" => "bg-success-subtle text-success",
            "perpanjangan" => "bg-info-subtle text-info",
            "hapus_denda" => "bg-danger-subtle text-danger",
            default => "bg-primary-subtle text-primary",
        };
        $loanChangeValue = (int) ($summary["loan_change"] ?? 0);
        $previousSettlementAmount = (int) ($previousTransaction?->total_pelunasan ?? 0);
        $currentSettlementAmount = (int) ($summary["settlement_estimate"] ?? $transaction?->total_pelunasan ?? $loan?->total_pelunasan ?? 0);
        $principalReductionAmount = max(0, ((int) ($summary["loan_before"] ?? 0)) - ((int) ($summary["loan_after"] ?? 0)));
        $bungaYangDibayar = (int) ($previousTransaction?->amount_interest ?? 0);
        // dd($previousTransaction);
        $cicilanPokok = max(0, ((int) ($summary["loan_before"] ?? 0)) - ((int) ($summary["loan_after"] ?? 0)));
        $financialHighlights = $approvalType === "hapus_denda" ? [
            [
                "label" => "Denda Dihapus",
                "value" => (int) ($summary["denda_sebelumnya"] ?? 0),
            ],
            [
                "label" => "Penghematan Nasabah",
                "value" => (int) ($summary["penghematan_nasabah"] ?? 0),
            ],
            [
                "label" => "Total Pelunasan Sebelum",
                "value" => (int) ($summary["total_pelunasan_sebelumnya"] ?? 0),
            ],
            [
                "label" => "Total Pelunasan Sesudah",
                "value" => (int) ($summary["total_pelunasan_sesudah"] ?? 0),
            ],
        ] : [
            [
                "label" => "Pinjaman Sebelum",
                "value" => (int) ($summary["loan_before"] ?? 0),
            ],
            [
                "label" => "Pinjaman Sesudah",
                "value" => (int) ($summary["loan_after"] ?? 0),
            ],
            [
                "label" => "Total Pelunasan",
                "value" => $currentSettlementAmount,
            ],
            [
                "label" => "Pembayaran Nasabah",
                "value" => (int) ($summary["payment_amount"] ?? 0),
            ],
        ];
        $principalFlowSteps = match ($approvalType) {
            "hapus_denda" => array_values(array_filter([
                [
                    "variant" => "neutral",
                    "icon" => "=",
                    "title" => "Denda Sebelumnya",
                    "note" => "Total denda keterlambatan sebelum penghapusan.",
                    "value" => (int) ($summary["denda_sebelumnya"] ?? 0),
                ],
                [
                    "variant" => "minus",
                    "icon" => "-",
                    "title" => "Denda Dihapus",
                    "note" => "Denda yang dihapus untuk keringanan nasabah.",
                    "value" => (int) ($summary["denda_sebelumnya"] ?? 0),
                ],
                [
                    "variant" => "total",
                    "icon" => "=",
                    "title" => "Denda Sesudah",
                    "note" => "Denda setelah penghapusan.",
                    "value" => (int) ($summary["denda_sesudah"] ?? 0),
                ],
            ])),
            "topup" => array_values(array_filter([
                [
                    "variant" => "neutral",
                    "icon" => "=",
                    "title" => "Pinjaman Sebelum",
                    "note" => "Pokok pinjaman sebelum top up diproses.",
                    "value" => (int) ($summary["loan_before"] ?? 0),
                ],
                [
                    "variant" => "plus",
                    "icon" => "+",
                    "title" => "Tambahan Pinjaman",
                    "note" => "Kenaikan plafon dari selisih nilai jaminan.",
                    "value" => (int) ($summary["loan_change"] ?? 0),
                ],
                [
                    "variant" => "total",
                    "icon" => "=",
                    "title" => "Pinjaman Setelah Top Up",
                    "note" => "Pokok pinjaman baru setelah approval.",
                    "value" => (int) ($summary["loan_after"] ?? 0),
                ],
            ])),
            "perpanjangan" => array_values(array_filter([
                [
                    "variant" => "neutral",
                    "icon" => "=",
                    "title" => "Pembayaran Nasabah",
                    "note" => "Nominal yang dibayarkan untuk memperpanjang transaksi.",
                    "value" => (int) ($summary["payment_amount"] ?? 0),
                ],
                (($summary["interest_amount"] ?? 0) > 0) ? [
                    "variant" => "minus",
                    "icon" => "-",
                    "title" => "Bunga",
                    "note" => "Dialokasikan untuk kewajiban bunga.",
                    "value" => (int) ($bungaYangDibayar ?? 0),
                ] : null,
                ($approvalType !== "perpanjangan" && ($summary["admin_amount"] ?? 0) > 0) ? [
                    "variant" => "minus",
                    "icon" => "-",
                    "title" => $approvalType === "topup" ? "Biaya Admin Top Up" : "Biaya Admin Awal",
                    "note" => $approvalType === "topup" ? "Biaya administrasi top up emas." : "Biaya administrasi awal yang tidak masuk pelunasan.",
                    "value" => (int) ($summary["admin_amount"] ?? 0),
                ] : null,
                ($showLateFine && ($summary["late_fine_amount"] ?? 0) > 0) ? [
                    "variant" => "minus",
                    "icon" => "-",
                    "title" => "Denda Keterlambatan",
                    "note" => "Potongan tambahan karena lewat jatuh tempo.",
                    "value" => (int) ($summary["late_fine_amount"] ?? 0),
                ] : null,
                ($showGoldDifference && ($summary["gold_shortfall_amount"] ?? 0) > 0) ? [
                    "variant" => "minus",
                    "icon" => "-",
                    "title" => "Kewajiban Selisih Emas",
                    "note" => "Pembayaran wajib akibat penurunan nilai emas.",
                    "value" => (int) ($summary["gold_shortfall_amount"] ?? 0),
                ] : null,
                [
                    "variant" => "total",
                    "icon" => "=",
                    "title" => "Sisa Untuk Kurangi Pokok",
                    "note" => "Bagian pembayaran yang benar-benar mengurangi pinjaman.",
                    "value" => $principalReductionAmount,
                ],
            ])),
            default => array_values(array_filter([
                [
                    "variant" => "neutral",
                    "icon" => "=",
                    "title" => "Nilai Taksiran",
                    "note" => "Dasar nilai jaminan yang digunakan.",
                    "value" => (int) ($loan?->hps ?? 0),
                ],
                (($loan?->nilai_taksiran ?? 0) > 0) ? [
                    "variant" => "plus",
                    "icon" => "+",
                    "title" => "Patok Taksiran",
                    "note" => "Nilai setelah persentase patok taksiran diterapkan.",
                    "value" => (int) ($loan?->nilai_taksiran ?? 0),
                ] : null,
                [
                    "variant" => "total",
                    "icon" => "=",
                    "title" => "Pinjaman Dicairkan",
                    "note" => "Nominal pinjaman yang diajukan untuk dicairkan.",
                    "value" => (int) ($summary["loan_after"] ?? 0),
                ],
            ])),
        };
        $comparisonItems = $approvalType === "hapus_denda" ? [
            [
                "title" => "Denda Keterlambatan",
                "before" => (int) ($summary["denda_sebelumnya"] ?? 0),
                "after" => 0,
                "change" => -((int) ($summary["denda_sebelumnya"] ?? 0)),
                "suffix" => "Dihapus",
            ],
            [
                "title" => "Total Pelunasan",
                "before" => (int) ($summary["total_pelunasan_sebelumnya"] ?? 0),
                "after" => (int) ($summary["total_pelunasan_sesudah"] ?? 0),
                "change" => -((int) ($summary["penghematan_nasabah"] ?? 0)),
                "suffix" => "Berkurang",
            ],
        ] : [
            [
                "title" => "Jumlah Pinjaman",
                "before" => (int) ($summary["loan_before"] ?? 0),
                "after" => (int) ($summary["loan_after"] ?? 0),
                "change" => $approvalType === "perpanjangan" ? -$loanChangeValue : $loanChangeValue,
                "suffix" => $approvalType === "perpanjangan" ? "Berkurang" : "Bertambah",
            ],
            [
                "title" => "Estimasi Total Pelunasan",
                "before" => (int) ($previousTransaction?->total_pelunasan ?? 0),
                "after" => $currentSettlementAmount,
                "change" => $currentSettlementAmount - ((int) ($previousTransaction?->total_pelunasan ?? 0)),
                "suffix" => "Perubahan",
            ],
        ];
        $customer = $transaction?->customer;
        $isNewCustomerApproval = (bool) ($customer?->is_new ?? data_get($approval->snapshot, "customer.is_new", false));
        $customerKualitas = $customer?->kualitas;
        $customerKualitasLabel = $customerKualitas?->kualitas ?? "Belum ada data";
        $customerKualitasScale = [
            "Lancar" => [
                "class" => "excellent",
                "description" => "Terbaik",
            ],
            "Dalam Perhatian Khusus" => [
                "class" => "attention",
                "description" => "Perlu perhatian",
            ],
            "Kurang Lancar" => [
                "class" => "slow",
                "description" => "Mulai berisiko",
            ],
            "Diragukan" => [
                "class" => "doubtful",
                "description" => "Risiko tinggi",
            ],
            "Macet" => [
                "class" => "bad",
                "description" => "Terburuk",
            ],
        ];
        $customerKualitasMeta = $customerKualitasScale[$customerKualitas?->kualitas] ?? [
            "class" => "unknown",
            "description" => "Belum tersedia",
        ];
    @endphp
    <div class="page-content approval-gadai-detail-page">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Detail Approval Gadai</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a
                                        href="{{ route("approval-gadai.index") }}"
                                    >
                                        Approval Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Detail</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            @if($approval->status === 'pending')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="ri-alert-line align-middle me-2"></i>
                            <strong>Menunggu Approval!</strong> Transaksi ini memerlukan persetujuan <strong>{{ $approval->required_role }}</strong> sebelum dapat diproses lebih lanjut.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @elseif($approval->status === 'approved')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ri-checkbox-circle-line align-middle me-2"></i>
                            <strong>Disetujui!</strong> Transaksi ini telah disetujui dan dapat diproses lebih lanjut.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @elseif($approval->status === 'rejected')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ri-close-circle-line align-middle me-2"></i>
                            <strong>Ditolak!</strong> Transaksi ini telah ditolak.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @elseif($approval->status === 'revision_requested')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="ri-edit-line align-middle me-2"></i>
                            <strong>Revisi Diminta!</strong> Transaksi ini memerlukan perbaikan/revisi data.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @elseif($approval->status === 'canceled')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                            <i class="ri-forbid-line align-middle me-2"></i>
                            <strong>Dibatalkan!</strong> Transaksi ini telah dibatalkan.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="transaction-type-banner">
                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="transaction-type-icon">
                                    <i class="{{ $typeIcon }}"></i>
                                </div>
                                <div>
                                    <div class="mb-2">
                                        <span class="badge {{ $typeBadgeClass }}">
                                            {{ $summary["label"] ?? "Transaksi" }}
                                        </span>
                                        @if ($isNewCustomerApproval)
                                            <span class="badge bg-warning-subtle text-warning ms-1">
                                                <i class="ri-user-add-line me-1"></i> Customer Baru
                                            </span>
                                        @endif
                                    </div>
                                    <h5 class="mb-1">Ringkasan Pengajuan Approval</h5>
                                    <p class="text-muted mb-0">
                                        {{ $summary["description"] ?? "-" }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-md-end">
                                <div class="text-muted small">Role approval</div>
                                <div class="fw-semibold">{{ $approval->required_role ?? "-" }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction Header -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-2">
                                        <i
                                            class="ri-file-list-3-line align-middle me-2"
                                        ></i>
                                        {{ $approval->transaction->number ?? "-" }}
                                    </h5>
                                    <p class="text-muted mb-0">
                                        <i
                                            class="ri-calendar-line align-middle me-1"
                                        ></i>
                                        {{ $approval->transaction->invoice_date ? $approval->transaction->invoice_date->format("d F Y") : "-" }}
                                    </p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span
                                        class="status-badge status-{{ $approval->status }}"
                                    >
                                        @switch($approval->status)
                                            @case("pending")
                                                Pending

                                                @break
                                            @case("approved")
                                                Disetujui

                                                @break
                                            @case("rejected")
                                                Ditolak

                                                @break
                                            @case("revision_requested")
                                                Revisi

                                                @break
                                            @case("canceled")
                                                Dibatalkan

                                                @break
                                            @default
                                                {{ ucfirst($approval->status) }}
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($approval->transaction->customer)
                        @if ($isNewCustomerApproval)
                            <div class="alert alert-warning d-flex align-items-start gap-2 mt-3 mb-3" role="alert">
                                <i class="ri-user-add-line fs-4"></i>
                                <div>
                                    <div class="fw-semibold">Customer baru</div>
                                    <div>
                                        Pengajuan ini berasal dari nasabah yang belum pernah memiliki pinjaman yang disetujui. Approval wajib dilakukan oleh Supervisor, Admin, atau Superadmin.
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="customer-quality-panel mt-3 mb-3">
                            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
                                <div>
                                    <label class="info-label d-block mb-2">
                                        Kualitas Customer
                                    </label>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="customer-quality-badge quality-{{ $customerKualitasMeta["class"] }}">
                                            {{ $customerKualitasLabel }}
                                        </span>
                                        <span class="text-muted small">
                                            {{ $customerKualitasMeta["description"] }}
                                        </span>
                                    </div>
                                </div>
                                <div class="customer-quality-meta">
                                    <div>
                                        <span class="text-muted small d-block">Diperbarui</span>
                                        <span class="fw-semibold">
                                            {{ $customerKualitas?->created_at?->format("d/m/Y H:i") ?? "-" }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-muted small d-block">Diubah Oleh</span>
                                        <span class="fw-semibold">
                                            {{ $customerKualitas?->rewritenBy?->name ?? ($customerKualitas ? "Sistem" : "-") }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="customer-quality-scale mt-3">
                                @foreach ($customerKualitasScale as $qualityName => $qualityMeta)
                                    <div class="quality-scale-item {{ $customerKualitas?->kualitas === $qualityName ? "active" : "" }}">
                                        <span class="quality-scale-dot quality-{{ $qualityMeta["class"] }}"></span>
                                        <span class="quality-scale-label">{{ $qualityName }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-7">
                    <!-- Customer Profile Section -->
                    <div class="detail-section">
                        <h5 class="section-title">
                            <i class="ri-user-line align-middle me-2"></i>
                            Profil Nasabah
                            @if ($isNewCustomerApproval)
                                <span class="badge bg-warning-subtle text-warning ms-2">
                                    Customer Baru
                                </span>
                            @endif
                        </h5>

                        @if ($approval->transaction->customer)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Nama Lengkap
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->name ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            NIK
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->nik ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            No. Telepon
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->phone ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Email
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->email ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Tanggal Lahir
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->tanggal_lahir ? \Carbon\Carbon::parse($approval->transaction->customer->tanggal_lahir)->format("d/m/Y") : "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Jenis Kelamin
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->jenis_kelamin ?? "-" }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Pekerjaan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->pekerjaan ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Jabatan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->jabatan ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Nama Perusahaan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->nama_perusahaan ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Sektor Pekerjaan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->sektor_pekerjaan ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Penghasilan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->penghasilan ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Tujuan Gadai
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->tujuan_gadai ?? "-" }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Address Information -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h6 class="mb-3">Alamat</h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Alamat KTP
                                        </label>
                                        <div class="read-only-field">
                                            @if ($approval->transaction->customer->addressKtp)
                                                {{ $approval->transaction->customer->addressKtp->nomer_rumah ?? "-" }},
                                                {{ $approval->transaction->customer->addressKtp->village->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressKtp->subdistrict->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressKtp->city->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressKtp->province->name ?? "-" }}
                                                {{ $approval->transaction->customer->addressKtp->postal_code ? "(" . $approval->transaction->customer->addressKtp->postal_code . ")" : "" }}
                                            @else
                                                    -
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Alamat Domisili
                                        </label>
                                        <div class="read-only-field">
                                            @if ($approval->transaction->customer->addressDomisili)
                                                {{ $approval->transaction->customer->addressDomisili->nomer_rumah ?? "-" }},
                                                {{ $approval->transaction->customer->addressDomisili->village->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressDomisili->subdistrict->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressDomisili->city->name ?? "-" }},
                                                {{ $approval->transaction->customer->addressDomisili->province->name ?? "-" }}
                                                {{ $approval->transaction->customer->addressDomisili->postal_code ? "(" . $approval->transaction->customer->addressDomisili->postal_code . ")" : "" }}
                                            @else
                                                    -
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Nama Kontak Darurat
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->name_kontak_darurat ?? "-" }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Hubungan
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->hubungan_kontak_darurat ?? "-" }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            No. Telepon
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->customer->phone_kontak_darurat ?? "-" }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- KTP Preview -->
                            @if ($approval->transaction->customer->path_ktp)
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <label class="info-label d-block mb-2">
                                            Foto KTP
                                        </label>
                                        <img
                                            src="{{ Storage::url($approval->transaction->customer->path_ktp) }}"
                                            alt="KTP"
                                            class="ktp-preview"
                                        />
                                    </div>
                                </div>
                            @endif
                        @else
                            <p class="text-muted">
                                Data nasabah tidak tersedia
                            </p>
                        @endif
                    </div>

                    <!-- Collateral Item Section -->
                    <div class="detail-section">
                        <h5 class="section-title">
                            <i
                                class="ri-shopping-bag-line align-middle me-2"
                            ></i>
                            Spesifikasi Barang Jaminan
                        </h5>

                        @if ($approval->transaction->loan && $approval->transaction->loan->pawn_item_id && $approval->transaction->loan->pawnItem)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Kategori
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->loan->pawnItem->item->name ?? "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Grade
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->loan->pawnItem->grade->name ?? "-" }}
                                        </span>
                                    </div>
                                    @if ($approval->transaction->loan->pawnItem->gold_item_id)
                                        <div class="mb-3">
                                            <label
                                                class="info-label d-block mb-1"
                                            >
                                                Item Emas
                                            </label>
                                            <span class="read-only-field">
                                                {{ $approval->transaction->loan->pawnItem->goldItem->name ?? "-" }}
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <label
                                                class="info-label d-block mb-1"
                                            >
                                                Karat
                                            </label>
                                            <span class="read-only-field">
                                                {{ $approval->transaction->loan->pawnItem->carat_type ?? "-" }}
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <label
                                                class="info-label d-block mb-1"
                                            >
                                                Berat (gram)
                                            </label>
                                            <span class="read-only-field">
                                                {{ $approval->transaction->loan->pawnItem->weight ? number_format($approval->transaction->loan->pawnItem->weight, 2, ",", ".") : "-" }}
                                            </span>
                                        </div>
                                    @elseif ($vehicleItem)
                                        <div class="mb-3">
                                            <label class="info-label d-block mb-1">
                                                Brand Kendaraan
                                            </label>
                                            <span class="read-only-field">
                                                {{ $vehicleItem->brand ?? "-" }}
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <label class="info-label d-block mb-1">
                                                Nama Kendaraan
                                            </label>
                                            <span class="read-only-field">
                                                {{ $vehicleItem->name ?? "-" }}
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <label class="info-label d-block mb-1">
                                                Kategori Kendaraan
                                            </label>
                                            <span class="read-only-field">
                                                {{ $vehicleItem->category->name ?? "-" }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Harga Barang
                                        </label>
                                        <span class="read-only-field">
                                            {{ $vehicleItem?->price ? "Rp " . number_format($vehicleItem->price, 0, ",", ".") : ($approval->transaction->loan->pawnItem->price ? "Rp " . number_format($approval->transaction->loan->pawnItem->price, 0, ",", ".") : "-") }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Nilai Taksiran
                                        </label>
                                        <span class="read-only-field">
                                            {{ $approval->transaction->loan->pawnItem->nilai_taksiran ? "Rp " . number_format($approval->transaction->loan->pawnItem->nilai_taksiran, 0, ",", ".") : "-" }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="info-label d-block mb-1">
                                            Deskripsi
                                        </label>
                                        <div class="read-only-field">
                                            {{ $approval->transaction->loan->pawnItem->description ?? "-" }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Collateral Images -->
                            @if ($approval->transaction->loan->pawnItem->images && $approval->transaction->loan->pawnItem->images->count() > 0)
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <label class="info-label d-block mb-2">
                                            Foto Barang Jaminan
                                        </label>
                                        @foreach ($approval->transaction->loan->pawnItem->images as $image)
                                            <img
                                                src="{{ asset("storage/" . $image->image) }}"
                                                alt="Barang Jaminan"
                                                class="collateral-image"
                                            />
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @else
                            <p class="text-muted">
                                Data barang jaminan tidak tersedia
                            </p>
                        @endif
                    </div>

                    <!-- Financial Calculation Section -->
                    <div class="detail-section">
                        <h5 class="section-title">
                            <i class="ri-scales-3-line align-middle me-2"></i>
                            Ringkasan Perubahan Transaksi
                        </h5>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="summary-card">
                                    <div class="summary-card-label">Jenis Pengajuan</div>
                                    <div class="summary-card-value fs-5">
                                        {{ $summary["label"] ?? "-" }}
                                    </div>
                                    <div class="summary-card-note">
                                        No. transaksi {{ $transaction->number ?? "-" }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                    <div class="summary-card">
                                        <div class="summary-card-label">
                                        @if ($approvalType === "topup")
                                            Tambahan Pinjaman
                                        @elseif ($approvalType === "perpanjangan")
                                            Pembayaran Nasabah
                                        @elseif ($approvalType === "hapus_denda")
                                            Denda Dihapus
                                        @else
                                            Pencairan Pinjaman
                                        @endif
                                        </div>
                                        <div class="summary-card-value">
                                            @if ($approvalType === "hapus_denda")
                                                {{ $currency($summary["denda_sebelumnya"] ?? 0) }}
                                            @else
                                                {{ $currency($approvalType === "topup" ? ($summary["loan_change"] ?? 0) : ($summary["payment_amount"] ?: ($summary["loan_after"] ?? 0))) }}
                                            @endif
                                        </div>
                                        <div class="summary-card-note">
                                        @if ($approvalType === "topup")
                                            Tambahan pinjaman dari kenaikan nilai emas.
                                        @elseif ($approvalType === "perpanjangan")
                                            Pembayaran sebagian untuk perpanjangan.
                                        @elseif ($approvalType === "hapus_denda")
                                            Denda keterlambatan yang dihapus untuk keringanan nasabah.
                                        @else
                                            {{ $isVehicleCategory ? "Pinjaman baru dengan jaminan kendaraan." : "Nilai pinjaman awal." }}
                                        @endif
                                        </div>
                                    </div>
                            </div>
                            <div class="col-md-4">
                                <div class="summary-card">
                                    <div class="summary-card-label">Estimasi Total Pelunasan Baru</div>
                                    <div class="summary-card-value">
                                        {{ $currency($summary["settlement_estimate"] ?? 0) }}
                                    </div>
                                    <div class="summary-card-note">
                                        Setelah transaksi ini disetujui.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="comparison-list">
                            @foreach ($comparisonItems as $item)
                                @php
                                    $change = (int) ($item["change"] ?? 0);
                                @endphp
                                <div class="comparison-item">
                                    <div class="comparison-item-header">
                                        <div class="comparison-item-title">{{ $item["title"] }}</div>
                                        <div class="comparison-item-change {{ $change > 0 ? "positive" : ($change < 0 ? "negative" : "") }}">
                                            {{ $item["suffix"] }}:
                                            {{ $change === 0 ? $currency(0) : ($change > 0 ? "+" : "-") . $currency(abs($change)) }}
                                        </div>
                                    </div>
                                    <div class="comparison-values">
                                        <div>
                                            <span class="comparison-value-label">Sebelum</span>
                                            <div class="comparison-value-number">{{ $currency($item["before"] ?? 0) }}</div>
                                        </div>
                                        <div>
                                            <span class="comparison-value-label">Setelah disetujui</span>
                                            <div class="comparison-value-number">{{ $currency($item["after"] ?? 0) }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($approvalType === "topup" && $goldPriceInfo)
                            <div class="alert alert-success mt-4 mb-0">
                                <div class="fw-semibold mb-1">Top up emas</div>
                                <div>
                                    Harga emas awal {{ $currency($goldPriceInfo["initial_price_per_gram"] ?? 0) }}/gram,
                                    harga terbaru {{ $currency($goldPriceInfo["latest_price_per_gram"] ?? 0) }}/gram,
                                    kenaikan nilai jaminan {{ $currency(max(0, (int) ($goldPriceInfo["difference_total"] ?? 0))) }}. Pegadaian menambah pinjaman dari {{ $currency($summary["loan_before"] ?? 0) }} menjadi {{ $currency($summary["loan_after"] ?? 0) }}.
                                </div>
                            </div>
                        @elseif ($approvalType === "perpanjangan")
                            <div class="alert alert-info mt-4 mb-0">
                                <div class="fw-semibold mb-1">Perpanjangan</div>
                                <div>
                                    @if ($summaryKey === "perpanjangan_emas_turun")
                                        Harga emas turun dari nilai awal gadai. Nasabah wajib membayar selisih harga emas sebesar {{ $currency($summary["gold_shortfall_amount"] ?? 0) }} sebelum perpanjangan diproses.
                                    @elseif ($summaryKey === "perpanjangan_terlambat")
                                        Perpanjangan dilakukan terlambat. Pembayaran nasabah dipakai untuk biaya perpanjangan dan denda, lalu sisa pembayaran mengurangi pokok pinjaman menjadi {{ $currency($summary["loan_after"] ?? 0) }}.
                                    @else
                                        Pembayaran nasabah dipakai untuk biaya perpanjangan dan, bila nominal mencukupi, mengurangi pokok pinjaman menjadi {{ $currency($summary["loan_after"] ?? 0) }}.
                                    @endif
                                </div>
                            </div>
                        @elseif ($approvalType === "hapus_denda")
                            <div class="alert alert-danger mt-4 mb-0">
                                <div class="fw-semibold mb-1">Hapus Denda</div>
                                <div>
                                    Denda keterlambatan sebesar {{ $currency($summary["denda_sebelumnya"] ?? 0) }} pada transaksi ini akan dihapus untuk keringanan nasabah.
                                    Total pelunasan pinjaman berkurang dari {{ $currency($summary["total_pelunasan_sebelumnya"] ?? 0) }} menjadi {{ $currency($summary["total_pelunasan_sesudah"] ?? 0) }}.
                                </div>
                                @if ($approval->notes)
                                    <div class="mt-2">
                                        <strong>Alasan:</strong> {{ $approval->notes }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Right Column -->
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="sticky-sidebar">
                        <div class="detail-section financial-panel">
                            <h5 class="section-title">
                                <i class="ri-money-dollar-circle-line align-middle me-2"></i>
                                Rincian Perhitungan Finansial
                            </h5>

                            @if ($approval->transaction->loan)
                                <div class="financial-hero">
                                    <div class="financial-hero-label">Estimasi Total Pelunasan</div>
                                    <div class="financial-hero-value">
                                        {{ $currency($summary["settlement_estimate"] ?? 0) }}
                                    </div>
                                    <div class="financial-hero-note">
                                        Nilai kewajiban setelah approval transaksi ini disetujui.
                                    </div>
                                </div>

                                <div class="financial-kpis">
                                    @foreach ($financialHighlights as $highlight)
                                        <div class="financial-kpi">
                                            <div class="financial-kpi-label">{{ $highlight["label"] }}</div>
                                            <div class="financial-kpi-value">{{ $currency($highlight["value"] ?? 0) }}</div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mb-4">
                                    <div class="info-label d-block mb-2">Alur Hitung Transaksi</div>
                                    <div class="calculation-flow">
                                        @foreach ($principalFlowSteps as $step)
                                            <div class="flow-step {{ $step["variant"] }}">
                                                <div class="flow-step-icon">{{ $step["icon"] }}</div>
                                                <div class="flex-grow-1">
                                                    <div class="flow-step-title">{{ $step["title"] }}</div>
                                                    <div class="flow-step-note">{{ $step["note"] }}</div>
                                                    <div class="flow-step-value">
                                                        {{ in_array($step["variant"], ["plus", "minus"], true) ? $step["icon"] : "" }}{{ $currency($step["value"] ?? 0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <div class="info-label d-block mb-2">Komponen Perhitungan</div>
                                    <div class="financial-meta-list">
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">No. SBG</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->no_sbg ?? "-" }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Tanggal Pinjaman</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->tanggal_pinjaman ? \Carbon\Carbon::parse($approval->transaction->loan->tanggal_pinjaman)->format("d/m/Y") : "-" }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Jatuh Tempo</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->jatuh_tempo ? \Carbon\Carbon::parse($approval->transaction->loan->jatuh_tempo)->format("d/m/Y") : "-" }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Jangka Waktu</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->loan_period_days ? $approval->transaction->loan->loan_period_days . " hari" : "-" }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Nilai Taksiran</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->hps ? "Rp " . number_format($approval->transaction->loan->hps, 0, ",", ".") : "-" }}</span>
                                        </div>

                                        @if(!$approval->transaction->loan->isGoldCollateral())
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Patok Taksiran ({{ $approval->transaction->loan->patok_taksiran_percentage ? $approval->transaction->loan->patok_taksiran_percentage . "%" : "-" }})</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->nilai_taksiran ? "Rp " . number_format($approval->transaction->loan->nilai_taksiran, 0, ",", ".") : "-" }}</span>
                                        </div>
                                        @endif
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">
                                                Plafon Pinjaman ({{ $approval->transaction->loan->plafon_pinjaman_percentage ? $approval->transaction->loan->plafon_pinjaman_percentage . "%" : "-" }})
                                            </span>
                                            <span class="financial-meta-value">
                                                {{
                                                    $approval->transaction->loan->nilai_taksiran && $approval->transaction->loan->plafon_pinjaman_percentage
                                                        ? "Rp " . number_format(
                                                            floor(
                                                                (
                                                                    $approval->transaction->loan->nilai_taksiran *
                                                                    ($approval->transaction->loan->plafon_pinjaman_percentage / 100)
                                                                ) / 10000
                                                            ) * 10000,
                                                            0,
                                                            ",",
                                                            "."
                                                        )
                                                        : "-"
                                                }}
                                            </span>
                                        </div>
                                        @if ($approvalType === "topup")
                                            <div class="financial-meta-item">
                                                <span class="financial-meta-label">Tambahan Pinjaman</span>
                                                <span class="financial-meta-value">{{ $currency($summary["topup_base_amount"] ?? 0) }}</span>
                                            </div>
                                        @endif
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Suku Bunga</span>
                                            <span class="financial-meta-value">{{ $interestRate ? rtrim(rtrim(number_format($interestRate, 2, ",", "."), "0"), ",") . "%" : "-" }}</span>
                                        </div>
                                        @if ($approvalType !== "perpanjangan" || ($summary["admin_amount"] ?? 0) > 0)
                                            <div class="financial-meta-item">
                                                <span class="financial-meta-label">{{ $approvalType === "topup" ? "Biaya Admin Top Up" : "Biaya Admin Awal" }}</span>
                                                <span class="financial-meta-value">{{ $currency($summary["admin_amount"] ?? 0) }}</span>
                                            </div>
                                            @if ($approvalType === "pinjaman")
                                                <div class="financial-meta-item">
                                                    <span class="financial-meta-label">Cara Bayar Admin</span>
                                                    <span class="financial-meta-value">{{ $summary["admin_payment_type_label"] ?? "-" }}</span>
                                                </div>
                                                <div class="financial-meta-item">
                                                    <span class="financial-meta-label">Metode Pencairan</span>
                                                    <span class="financial-meta-value">{{ $summary["disbursement_method_label"] ?? "-" }}</span>
                                                </div>
                                                @if (($summary["disbursement_method"] ?? "") === "transfer")
                                                    <div class="financial-meta-item">
                                                        <span class="financial-meta-label">Rekening Transfer</span>
                                                        <span class="financial-meta-value">
                                                            {{ $summary["transfer_account_name"] ?? "-" }}
                                                            -
                                                            {{ $summary["transfer_account_number"] ?? "-" }}
                                                            ({{ $summary["transfer_bank_name"] ?? "-" }})
                                                        </span>
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                        @if (($summary["interest_amount"] ?? 0) > 0)
                                            <div class="financial-meta-item">
                                                <span class="financial-meta-label">Nominal Bunga</span>
                                                <span class="financial-meta-value">{{ $currency($summary["interest_amount"] ?? 0) }}</span>
                                            </div>
                                        @endif
                                        @if ($showLateFine)
                                            <div class="financial-meta-item">
                                                <span class="financial-meta-label">Denda Keterlambatan</span>
                                                <span class="financial-meta-value">{{ $currency($summary["late_fine_amount"] ?? 0) }}</span>
                                            </div>
                                        @endif
                                        @if ($previousTransaction)
                                            <div class="financial-meta-item">
                                                <span class="financial-meta-label">Pelunasan Sebelumnya</span>
                                                <span class="financial-meta-value">{{ $currency($previousSettlementAmount) }}</span>
                                            </div>
                                        @endif
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Pelunasan Sesudah Approval</span>
                                            <span class="financial-meta-value">{{ $currency($currentSettlementAmount) }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Tipe Perhitungan Bunga</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->tipe_perhitungan_bunga ?? "-" }}</span>
                                        </div>
                                        <div class="financial-meta-item">
                                            <span class="financial-meta-label">Nego</span>
                                            <span class="financial-meta-value">{{ $approval->transaction->loan->is_nego ? "Ya" : "Tidak" }}</span>
                                        </div>
                                    </div>
                                </div>

                                @if (in_array($approvalType, ["perpanjangan", "topup"], true) && $transaction?->transfer_book)
                                    <div class="mt-4">
                                        <div class="info-label d-block mb-2">Bukti Transfer</div>
                                        <div class="border rounded p-2 bg-light">
                                            <a href="{{ asset("storage/" . $transaction->transfer_book) }}" target="_blank" class="d-block">
                                                <img
                                                    src="{{ asset("storage/" . $transaction->transfer_book) }}"
                                                    alt="Bukti Transfer"
                                                    class="img-fluid rounded"
                                                    style="max-height: 320px; width: 100%; object-fit: contain;"
                                                >
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <p class="text-muted mb-0">
                                    Data pinjaman tidak tersedia
                                </p>
                            @endif
                        </div>

                    <!-- Approval History Section -->
                    <div class="detail-section">
                        <h5 class="section-title">
                            <i
                                class="ri-check-double-line align-middle me-2"
                            ></i>
                            Riwayat Approval
                        </h5>

                        <div class="timeline">
                            @foreach ($approval->actions as $action)
                                <div class="timeline-item">
                                    @if ($action->action === "approved")
                                        <div
                                            class="timeline-dot approved"
                                        ></div>
                                    @elseif ($action->action === "rejected")
                                        <div
                                            class="timeline-dot rejected"
                                        ></div>
                                    @else
                                        <div class="timeline-dot"></div>
                                    @endif
                                    <div class="timeline-content">
                                        @php
                                            $actionActorName = $action->actor->name
                                                ?? (($action->action === "requested") ? ($approval->requestedBy->name ?? "-") : "-");
                                        @endphp
                                        <strong>
                                            {{ ucfirst($action->action) }}
                                        </strong>
                                        <p class="mb-0 text-muted">
                                            {{ $actionActorName }}
                                        </p>
                                        <small class="text-muted">
                                            {{ $action->created_at ? $action->created_at->format("d/m/Y H:i") : "-" }}
                                        </small>
                                        @if ($action->notes)
                                            <div
                                                class="mt-2 bg-light rounded p-2"
                                            >
                                                <small>
                                                    {{ $action->notes }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Approval Actions Section -->
                    @if ($approval->status === "pending" && $isHasAction)
                        <div class="detail-section">
                            <h5 class="section-title">
                                <i class="ri-edit-line align-middle me-2"></i>
                                Tindakan Approval
                            </h5>

                            <form id="approvalForm">
                                @csrf
                                <div class="mb-3">
                                    <label for="notes" class="form-label">
                                        Catatan (Opsional)
                                    </label>
                                    <textarea
                                        name="notes"
                                        id="notes"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Tambahkan catatan untuk approval ini..."
                                    ></textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        onclick="submitApproval('approve')"
                                    >
                                        <i
                                            class="ri-check-line align-bottom me-1"
                                        ></i>
                                        Setujui
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-danger"
                                        onclick="submitApproval('reject')"
                                    >
                                        <i
                                            class="ri-close-line align-bottom me-1"
                                        ></i>
                                        Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- Additional Info -->
                    <div class="detail-section">
                        <h5 class="section-title">
                            <i
                                class="ri-information-line align-middle me-2"
                            ></i>
                            Informasi Tambahan
                        </h5>

                        <div class="mb-3">
                            <label class="info-label d-block mb-1">
                                Cabang
                            </label>
                            <span class="read-only-field">
                                {{ $approval->branch->name ?? "-" }}
                            </span>
                        </div>

                        @if ($approval->notes)
                            <div class="mb-3">
                                <label class="info-label d-block mb-1">
                                    Catatan Approval
                                </label>
                                <div class="read-only-field">
                                    {{ $approval->notes }}
                                </div>
                            </div>
                        @endif

                        @if ($approvalType === "hapus_denda")
                            <div class="mb-3">
                                <label class="info-label d-block mb-1">
                                    Jumlah Denda Dihapus
                                </label>
                                <span class="read-only-field text-danger">
                                    {{ $currency($approval->amount_denda_sebelumnya ?? data_get($approval->snapshot, 'loan.total_denda', 0)) }}
                                </span>
                            </div>
                            @if ($approval->status === "approved")
                                <div class="mb-3">
                                    <label class="info-label d-block mb-1">
                                        Tanggal Penghapusan Denda
                                    </label>
                                    <span class="read-only-field">
                                        {{ $approval->approved_at ? $approval->approved_at->format("d/m/Y H:i:s") : "-" }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <label class="info-label d-block mb-1">
                                        Status Denda
                                    </label>
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="ri-checkbox-circle-line me-1"></i> Denda Dihapus
                                    </span>
                                </div>
                            @endif
                        @endif

                        <div class="mb-3">
                            <label class="info-label d-block mb-1">
                                Dibuat Pada
                            </label>
                            <span class="read-only-field">
                                {{ $approval->created_at ? $approval->created_at->format("d/m/Y H:i:s") : "-" }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <label class="info-label d-block mb-1">
                                Diperbarui Pada
                            </label>
                            <span class="read-only-field">
                                {{ $approval->updated_at ? $approval->updated_at->format("d/m/Y H:i:s") : "-" }}
                            </span>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function submitApproval(action) {
            const notes = document.getElementById('notes').value;
            const approvalId = {{ $approval->id }};
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content');

            let confirmMessage = '';
            let route = '';

            if (action === 'approve') {
                confirmMessage =
                    'Apakah Anda yakin ingin menyetujui transaksi ini?';
                route = '{{ route("approval-gadai.approve", $approval->id) }}';
            } else if (action === 'reject') {
                if (!notes.trim()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Mohon isi alasan penolakan sebelum melanjutkan.',
                        confirmButtonColor: '#0d6efd',
                    });
                    return;
                }
                confirmMessage =
                    'Apakah Anda yakin ingin menolak transaksi ini?';
                route = '{{ route("approval-gadai.reject", $approval->id) }}';
            }

            Swal.fire({
                title: 'Konfirmasi',
                text: confirmMessage,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(route, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({
                            notes: notes,
                        }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text:
                                        data.message ||
                                        'Tindakan approval berhasil dilakukan.',
                                    timer: 1500,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                }).then(() => {
                                    window.location.href =
                                        '{{ route("approval-gadai.index") }}';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text:
                                        data.message ||
                                        'Terjadi kesalahan saat memproses approval.',
                                });
                            }
                        })
                        .catch((error) => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Terjadi kesalahan koneksi. Silakan coba lagi.',
                            });
                        });
                }
            });
        }
    </script>
@endpush
