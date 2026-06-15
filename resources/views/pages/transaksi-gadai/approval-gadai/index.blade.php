@extends("template.index")

@section("title")
    Gapala | Approval Gadai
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

    <style>
        .status-badge {
            padding: 4px 12px;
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
        .status-revision_requested {
            background-color: #cce5ff;
            color: #004085;
        }
        .status-canceled {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .transaction-number {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        .transaction-number:hover {
            color: #0a58ca;
            text-decoration: underline;
        }
    </style>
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
                        <h4 class="mb-sm-0">Approval Gadai</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Approval Gadai
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Filter Form -->
                            <div class="row mb-4">
                                <div class="row col-12">
                                    <form
                                        action="{{ route("approval-gadai.index") }}"
                                        method="GET"
                                        class="row g-3"
                                    >
                                        <div class="col-md-3">
                                            <label
                                                for="status"
                                                class="form-label"
                                            >
                                                Status
                                            </label>
                                            <select class="form-select" aria-label="Default select example" name="status">
                                              <option
                                            value="all"
                                            {{ $filters["status"] === "all" ? "selected" : "" }}
                                            >
                                                Semua Status
                                            </option>
                                            <option
                                                value="pending"
                                                {{ $filters["status"] === "pending" ? "selected" : "" }}
                                            >
                                                Pending
                                            </option>
                                            <option
                                                value="approved"
                                                {{ $filters["status"] === "approved" ? "selected" : "" }}
                                            >
                                                Disetujui
                                            </option>
                                            <option
                                                value="rejected"
                                                {{ $filters["status"] === "rejected" ? "selected" : "" }}
                                            >
                                                Ditolak
                                            </option>
                                            </select>
                                        
                                        </div>
                                        <div class="col-md-3">
                                            <label for="q" class="form-label">
                                                Cari
                                            </label>
                                            <input
                                                type="text"
                                                name="q"
                                                id="q"
                                                class="form-control"
                                                placeholder="No. Transaksi / Nama Nasabah"
                                                value="{{ $filters["q"] }}"
                                            />
                                        </div>
                                        <div class="col-md-2">
                                            <label
                                                for="date_from"
                                                class="form-label"
                                            >
                                                Dari Tanggal
                                            </label>
                                            <input
                                                type="date"
                                                name="date_from"
                                                id="date_from"
                                                class="form-control"
                                                value="{{ $filters["date_from"] }}"
                                            />
                                        </div>
                                        <div class="col-md-2">
                                            <label
                                                for="date_to"
                                                class="form-label"
                                            >
                                                Sampai Tanggal
                                            </label>
                                            <input
                                                type="date"
                                                name="date_to"
                                                id="date_to"
                                                class="form-control"
                                                value="{{ $filters["date_to"] }}"
                                            />
                                        </div>
                                        <div
                                            class="col-md-2 d-flex align-items-end"
                                        >
                                            <button
                                                type="submit"
                                                class="btn btn-primary w-100"
                                            >
                                                <i
                                                    class="ri-search-line align-bottom me-1"
                                                ></i>
                                                Filter
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table
                                    class="table table-bordered table-striped table-hover align-middle"
                                    id="approvalTable"
                                >
                                    <thead class="table-light">
                                        <tr>
                                            <th>No. Transaksi</th>
                                            <th>Tipe</th>
                                            <th>Tanggal</th>
                                            <th>Nasabah</th>
                                            <th>No. SBG</th>
                                            <th>Jumlah Pinjaman</th>
                                            <th>Cabang</th>
                                            <th>Status</th>
                                            <th>Dibutuhkan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($approvals as $approval)
                                            <tr>
                                                <td>
                                                    <a
                                                        href="{{ route("approval-gadai.detail", $approval->id) }}"
                                                        class="transaction-number"
                                                    >
                                                        {{ $approval->transaction->number ?? "-" }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @php
                                                        $approvalTypeBadge = match ($approval->type) {
                                                            'hapus_denda' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Hapus Denda'],
                                                            'topup' => ['class' => 'bg-success-subtle text-success', 'label' => 'Top Up'],
                                                            'perpanjang' => ['class' => 'bg-info-subtle text-info', 'label' => 'Perpanjangan'],
                                                            default => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Pinjaman'],
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $approvalTypeBadge['class'] }}">{{ $approvalTypeBadge['label'] }}</span>
                                                </td>
                                                <td>
                                                    {{ $approval->transaction->invoice_date ? $approval->transaction->invoice_date->format("d/m/Y") : "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->transaction->customer->name ?? "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->transaction->loan->no_sbg ?? "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->transaction->loan->total_pinjaman ? "Rp " . number_format($approval->transaction->loan->total_pinjaman, 0, ",", ".") : "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->branch->name ?? "-" }}
                                                </td>
                                                <td>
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
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $approval->required_role ?? "-" }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td
                                                    colspan="10"
                                                    class="text-center py-4"
                                                >
                                                    <div class="text-muted">
                                                        <i
                                                            class="ri-inbox-line fs-1 d-block mb-2"
                                                        ></i>
                                                        Tidak ada data approval
                                                        gadai {{  $filters['status'] !== "all" ? 'dengan status ' . $filters['status'] : '' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if ($approvals->hasPages())
                                <div class="row mt-3">
                                    <div class="col-12">
                                        {{ $approvals->appends($filters)->links() }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>
@endsection

@push("script")
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize DataTable
            $('#approvalTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json',
                },
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100],
                ],
                order: [[1, 'desc']],
                responsive: true,
                dom:
                    '<"row"<"col-sm-6 col-md-6"l><"col-sm-6 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-6 col-md-6"i><"col-sm-6 col-md-6"p>>',
                columnDefs: [{ orderable: false, targets: [8] }],
            });
        });
    </script>
@endpush
