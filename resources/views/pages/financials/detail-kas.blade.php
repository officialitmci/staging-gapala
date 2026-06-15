@extends("template.index")

@section("title")
    Detail Kas
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">
                            <a
                                href="{{ route("dashboard") }}"
                                class="text-decoration-none text-muted"
                            >
                                <i class="ri-arrow-left-line me-1"></i>
                            </a>
                            Detail Kas
                        </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route("dashboard") }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Detail Kas
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Summary Cards -->
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p
                                        class="text-uppercase fw-medium text-muted mb-0"
                                    >
                                        Menunggu Persetujuan
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-soft-warning rounded"
                                    >
                                        <div
                                            class="avatar-title bg-warning rounded"
                                        >
                                            <i class="ri-time-line fs-20"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h4 class="fs-22 fw-semibold text-warning">
                                    {{ $pendingApprovals->count() }} Transaksi
                                </h4>
                                <p class="text-muted mb-0">
                                    Rp.
                                    {{ number_format($pendingApprovals->sum("amount"), 0, ",", ".") }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p
                                        class="text-uppercase fw-medium text-muted mb-0"
                                    >
                                        Disetujui
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-soft-success rounded"
                                    >
                                        <div
                                            class="avatar-title bg-success rounded"
                                        >
                                            <i
                                                class="ri-check-double-line fs-20"
                                            ></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h4 class="fs-22 fw-semibold text-success">
                                    {{ $approvedApprovals->count() }} Transaksi
                                </h4>
                                <p class="text-muted mb-0">
                                    Rp.
                                    {{ number_format($approvedApprovals->sum("amount"), 0, ",", ".") }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p
                                        class="text-uppercase fw-medium text-muted mb-0"
                                    >
                                        Ditolak
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-soft-danger rounded"
                                    >
                                        <div
                                            class="avatar-title bg-danger rounded"
                                        >
                                            <i
                                                class="ri-close-circle-line fs-20"
                                            ></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h4 class="fs-22 fw-semibold text-danger">
                                    {{ $rejectedApprovals->count() }} Transaksi
                                </h4>
                                <p class="text-muted mb-0">
                                    Rp.
                                    {{ number_format($rejectedApprovals->sum("amount"), 0, ",", ".") }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @can('view_financial')
                @if(auth()->user()->hasanyrole('Superadmin|Supervisor'))
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card card-animate">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-uppercase fw-medium text-muted mb-1">Kas Kantor Pusat</p>
                                        <h4 class="fs-22 fw-semibold">
                                            Rp. {{ number_format($headOfficeCash, 0, ',', '.') }}
                                        </h4>
                                    </div>
                                    <div>
                                        @can('edit_financial')
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                                                Tambah Pemasukan
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan

            <!-- Transaction History -->
            <div class="row">
                <!-- Riwayat Transaksi -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="ri-history-line me-2"></i> Riwayat Topup dan Setor</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0" id="transactionTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Tipe</th>
                                            <th>Dari</th>
                                            <th>Ke</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($approvals as $approval)
                                            <tr data-status="{{ $approval->status }}">
                                                <td>
                                                    <div class="fw-medium">{{ $approval->created_at->format("d M Y") }}</div>
                                                    <div class="text-muted fs-12">{{ $approval->created_at->format("H:i") }}</div>
                                                </td>
                                                <td>
                                                    @if ($approval->type === "topup")
                                                        <span class="badge bg-success"><i class="ri-arrow-down-line me-1"></i> Topup</span>
                                                    @else
                                                        <span class="badge bg-info"><i class="ri-arrow-up-line me-1"></i> Setor</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $approval->fromBranch->is_head_office ? 'Kantor Pusat' : 'Cabang '.$approval->fromBranch->name }}
                                                </td>
                                                <td>Kas {{ $approval->toBranch->name }}</td>
                                                <td>Rp. {{ number_format($approval->amount, 0, ",", ".") }}</td>
                                                <td>
                                                    @if($approval->status === 'approved')
                                                        <span class="badge bg-success">Disetujui</span>
                                                    @elseif($approval->status === 'pending')
                                                        <span class="badge bg-warning">Menunggu</span>
                                                    @else
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td>{{ $approval->notes ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="text-muted"><i class="ri-inbox-line fs-40 d-block mb-2"></i> Belum ada transaksi</div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Log Pemasukan -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="ri-wallet-line me-2"></i>
                                Log Pemasukan
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Transaksi</th>
                                            <th>No SBG</th>
                                            <th>Cabang</th>
                                            <th>Nominal</th>
                                            <th>Metode Pembayaran</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($financialLogs as $log)
                                            @php
                                                $transaction = $log->transaction;
                                                $loan = $transaction?->loan;
                                                $pawnItem = $loan?->pawnItem;
                                                $payment = $transaction?->loanPayments?->first();
                                            @endphp

                                            <tr>
                                                <td>
                                                    {{ $log->created_at->format('d M Y H:i') }}
                                                </td>

                                                <td>
                                                    {{ $transaction?->status_pinjaman == 'diperpanjang' ? 'Perpanjangan' : ($transaction?->status_pinjaman == 'lunas' ? 'Pelunasan' : '-') }}
                                                </td>

                                                <td>
                                                    {{ $loan?->no_sbg ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $loan?->branch?->name ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $log->amount_total ? 'Rp. ' . number_format($log->amount_total, 0, ',', '.') : '-' }}
                                                </td>

                                                <td>
                                                    @if($payment?->payment_method == 'cash')
                                                        <span class="badge bg-primary">
                                                            Cash
                                                        </span>
                                                    @elseif($payment?->payment_method == 'transfer')
                                                        <span class="badge bg-info">
                                                            Transfer
                                                        </span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="ri-inbox-line fs-40 d-block mb-2"></i>
                                                        Belum ada log pemasukan
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- container-fluid -->
    </div>

    <!-- Modal Tambah Pemasukan -->
    <div class="modal fade" id="addIncomeModal" tabindex="-1" aria-labelledby="addIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('financial-log.store') }}" method="POST">
                @csrf
                <input type="hidden" name="branch_id" value="{{ $headOffice->id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addIncomeModalLabel">Tambah Pemasukan Kas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Nominal Pemasukan</label>
                            <input type="number" class="form-control" id="amount" name="amount" required min="1">
                        </div>
                        <div class="mb-3">
                            <label for="source" class="form-label">Sumber Pemasukan</label>
                            <input type="text" class="form-control" id="source" name="source" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Pemasukan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push("script")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function filterTransactions(status) {
            const rows = document.querySelectorAll(
                '#transactionTable tbody tr',
            );

            rows.forEach((row) => {
                const rowStatus = row.getAttribute('data-status');

                if (status === 'all' || rowStatus === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: "{{ session('error') }}",
                    timer: 4000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif
        });
    </script>
@endpush
