@extends("template.index")

@section("title")
    Gapala | Detail Kantor Cabang
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Detail Kantor Cabang</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route("branches.index") }}">
                                        Kantor Cabang
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Detail</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <!-- Branch Information Card -->
                    <div class="card">
                        <div
                            class="card-header d-flex justify-content-between align-items-center"
                        >
                            <h5 class="card-title mb-0">Informasi Cabang</h5>
                            <div>
                                @if (($branch->status ?? null) !== "open")
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#openCashierModal"
                                    >
                                        Buka Kasir
                                    </button>
                                @endif

                                <a
                                    href="{{ route("branches.index") }}"
                                    class="btn btn-secondary"
                                >
                                    <i class="ri-arrow-left-line"></i>
                                    Kembali
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Kode Cabang
                                        </label>
                                        <div class="fw-semibold">
                                            {{ $branch->code ?? "-" }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Nama Cabang
                                        </label>
                                        <div class="fw-semibold">
                                            {{ $branch->name }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Alamat
                                        </label>
                                        <div>{{ $branch->address }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Kota
                                        </label>
                                        <div>
                                            {{ $branch->location->name ?? "-" }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            No Telepon
                                        </label>
                                        <div>{{ $branch->phone ?? "-" }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Saldo
                                        </label>
                                        <div class="fw-semibold text-success">
                                            Rp
                                            {{ number_format($branch->balance, 0, ",", ".") }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Status
                                        </label>
                                        <div>
                                            @if ($branch->status === "open")
                                                <span class="badge bg-success">
                                                    Buka
                                                </span>
                                            @elseif ($branch->status === "close")
                                                <span class="badge bg-danger">
                                                    Tutup
                                                </span>
                                            @else
                                                <span
                                                    class="badge bg-secondary"
                                                >
                                                    {{ $branch->status ?? "-" }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Koordinat
                                        </label>
                                        <div>
                                            Lat:
                                            {{ $branch->latitude ?? "-" }},
                                            Long:
                                            {{ $branch->longitude ?? "-" }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Dibuat Oleh
                                        </label>
                                        <div>
                                            {{ $branch->creator->name ?? "-" }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $branch->created_at ? $branch->created_at->format("d M Y H:i") : "-" }}
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">
                                            Terakhir Diupdate Oleh
                                        </label>
                                        <div>
                                            {{ $branch->updater->name ?? "-" }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $branch->updated_at ? $branch->updated_at->format("d M Y H:i") : "-" }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch Logs -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                Riwayat Buka & Tutup Cabang
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($branchLogs->count() > 0)
                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-nowrap align-middle"
                                    >
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Saldo Awal</th>
                                                <th>Saldo Akhir</th>
                                                <th>Waktu Buka</th>
                                                <th>Waktu Tutup</th>
                                                <th>Status Buka</th>
                                                <th>Status Tutup</th>
                                                <th>Info Pembuka</th>
                                                <th>Info Penutup</th>
                                                <th>Approval Buka</th>
                                                <th>Approval Tutup</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($branchLogs as $log)
                                                <tr>
                                                    <td>
                                                        {{ $log->log_date ? $log->log_date : "-" }}
                                                    </td>
                                                    <td>
                                                        Rp
                                                        {{ number_format($log->opening_balance, 0, ",", ".") }}
                                                    </td>
                                                    <td>
                                                        Rp
                                                        {{ number_format($log->closing_balance, 0, ",", ".") }}
                                                    </td>
                                                    <td>
                                                        {{ $log->opening_at ? $log->opening_at : "-" }}
                                                    </td>
                                                    <td>
                                                        {{ $log->closing_at ? $log->closing_at : "-" }}
                                                    </td>
                                                    <td>
                                                        @if ($log->status_opening === "approved")
                                                            <span
                                                                class="badge bg-success"
                                                            >
                                                                Disetujui
                                                            </span>
                                                        @elseif ($log->status_opening === "rejected")
                                                            <span
                                                                class="badge bg-danger"
                                                            >
                                                                Ditolak
                                                            </span>
                                                        @elseif ($log->status_opening === "waiting")
                                                            <span
                                                                class="badge bg-warning"
                                                            >
                                                                Menunggu
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary"
                                                            >
                                                                -
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($log->status_closing === "approved")
                                                            <span
                                                                class="badge bg-success"
                                                            >
                                                                Disetujui
                                                            </span>
                                                        @elseif ($log->status_closing === "rejected")
                                                            <span
                                                                class="badge bg-danger"
                                                            >
                                                                Ditolak
                                                            </span>
                                                        @elseif ($log->status_closing === "waiting")
                                                            <span
                                                                class="badge bg-warning"
                                                            >
                                                                Menunggu
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary"
                                                            >
                                                                -
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <small>
                                                            <strong>
                                                                Oleh:
                                                            </strong>
                                                            {{ $log->creator->name ?? "-" }}
                                                            <br />
                                                            <small
                                                                class="text-muted"
                                                            >
                                                                {{ $log->opening_at ? $log->opening_at : "-" }}
                                                            </small>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small>
                                                            <strong>
                                                                Oleh:
                                                            </strong>
                                                            {{ $log->updater->name ?? "-" }}
                                                            <br />
                                                            <small
                                                                class="text-muted"
                                                            >
                                                                {{ $log->closing_at ? $log->closing_at : "-" }}
                                                            </small>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        @if ($log->openingApprovedBy)
                                                            <small>
                                                                <strong>
                                                                    {{ $log->openingApprovedBy->name }}
                                                                </strong>
                                                                <br />
                                                                <small
                                                                    class="text-muted"
                                                                >
                                                                    {{ $log->updated_at ? $log->updated_at : "-" }}
                                                                </small>
                                                            </small>
                                                        @else
                                                            <span
                                                                class="text-muted"
                                                            >
                                                                -
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($log->closingApprovedBy)
                                                            <small>
                                                                <strong>
                                                                    {{ $log->closingApprovedBy->name }}
                                                                </strong>
                                                                <br />
                                                                <small
                                                                    class="text-muted"
                                                                >
                                                                    {{ $log->updated_at ? $log->updated_at : "-" }}
                                                                </small>
                                                            </small>
                                                        @else
                                                            <span
                                                                class="text-muted"
                                                            >
                                                                -
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i
                                        class="ri-file-list-3-line fs-1 text-muted"
                                    ></i>
                                    <p class="text-muted mt-2">
                                        Belum ada riwayat buka & tutup cabang
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Notes Details -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Detail Uang Tunai</h5>
                        </div>
                        <div class="card-body">
                            @if ($branchLogs->count() > 0)
                                @foreach ($branchLogs as $log)
                                    @if ($log->bankNotes->count() > 0)
                                        <div class="mb-4">
                                            <h6 class="fw-semibold mb-3">
                                                Tanggal:
                                                {{ $log->log_date ? $log->log_date : "-" }}
                                            </h6>
                                            <div class="table-responsive">
                                                <table
                                                    class="table table-bordered table-sm"
                                                >
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Nominal</th>
                                                            <th>
                                                                Jumlah Lembar
                                                            </th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($log->bankNotes as $bankNote)
                                                            <tr>
                                                                <td>
                                                                    Rp
                                                                    {{ number_format($bankNote->denomination, 0, ",", ".") }}
                                                                </td>
                                                                <td>
                                                                    {{ $bankNote->pivot->amount }}
                                                                </td>
                                                                <td>
                                                                    Rp
                                                                    {{ number_format($bankNote->pivot->total, 0, ",", ".") }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="text-center py-4">
                                    <i
                                        class="ri-money-dollar-circle-line fs-1 text-muted"
                                    ></i>
                                    <p class="text-muted mt-2">
                                        Belum ada data uang tunai
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buka Kasir -->
    <div
        class="modal fade"
        id="openCashierModal"
        tabindex="-1"
        aria-labelledby="openCashierModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="openCashierModalLabel">
                        Buka Kasir
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="modal-body">
                    <form id="openCashierForm">
                        @csrf
                        <input
                            type="hidden"
                            name="branch_id"
                            value="{{ $branch->id }}"
                        />
                        <div class="mb-3">
                            <label for="opening_balance" class="form-label">
                                Saldo Awal Kasir
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="opening_balance"
                                    name="opening_balance"
                                    placeholder="0"
                                    required
                                />
                            </div>
                            <small class="text-muted">
                                Masukkan saldo kasir untuk membuka cabang
                            </small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        class="btn btn-success"
                        id="submitOpenCashier"
                    >
                        Buka Kasir
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push("script")
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const openingBalanceInput =
                    document.getElementById('opening_balance');
                const submitButton =
                    document.getElementById('submitOpenCashier');
                const modalElement =
                    document.getElementById('openCashierModal');
                let modal = null;

                // Initialize modal when Bootstrap is available
                if (typeof bootstrap !== 'undefined') {
                    modal = new bootstrap.Modal(modalElement);
                }

                // Format input as currency
                openingBalanceInput.addEventListener('input', function (e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value) {
                        value = parseInt(value).toLocaleString('id-ID');
                    }
                    e.target.value = value;
                });

                // Handle form submission
                submitButton.addEventListener('click', function () {
                    const formData = new FormData(
                        document.getElementById('openCashierForm'),
                    );
                    const balanceValue = openingBalanceInput.value
                        .replace(/\./g, '')
                        .replace(/,/g, '');

                    if (!balanceValue || parseInt(balanceValue) < 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Silakan masukkan saldo kasir yang valid',
                        });
                        return;
                    }

                    formData.set('opening_balance', balanceValue);

                    // Disable button during submission
                    submitButton.disabled = true;
                    submitButton.innerHTML =
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';

                    fetch('{{ route("branch.open.manual") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            Accept: 'application/json',
                        },
                        body: formData,
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === 'success') {
                                if (modal) {
                                    modal.hide();
                                } else {
                                    modalElement.classList.remove('show');
                                    document.body.classList.remove(
                                        'modal-open',
                                    );
                                    const backdrop =
                                        document.querySelector(
                                            '.modal-backdrop',
                                        );
                                    if (backdrop) backdrop.remove();
                                }
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: data.message || 'Permintaan buka cabang berhasil diajukan',
                                    confirmButtonColor: '#198754',
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'Terjadi kesalahan',
                                });
                            }
                        })
                        .catch((error) => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan sistem',
                            });
                        })
                        .finally(() => {
                            submitButton.disabled = false;
                            submitButton.innerHTML = 'Buka Kasir';
                        });
                });
            });
        </script>
    @endpush
@endsection
