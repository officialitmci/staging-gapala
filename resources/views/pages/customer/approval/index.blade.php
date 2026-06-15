@extends("template.index")

@section("title")
    Gapala | Approval Edit Customer
@endsection

@push("css")
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"
    />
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
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Approval Edit Customer</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Customer
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Approval Edit Customer
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Filter Form -->
                            <div class="row mb-4">
                                <div class="row col-12">
                                    <form
                                        action="{{ route('customer-approval.index') }}"
                                        method="GET"
                                        class="row g-3"
                                    >
                                        <div class="col-md-3">
                                            <label for="status" class="form-label">
                                                Status
                                            </label>
                                            <select
                                                class="form-select"
                                                name="status"
                                            >
                                                <option
                                                    value="all"
                                                    {{ $filters['status'] === 'all' ? 'selected' : '' }}
                                                >
                                                    Semua Status
                                                </option>
                                                <option
                                                    value="pending"
                                                    {{ $filters['status'] === 'pending' ? 'selected' : '' }}
                                                >
                                                    Pending
                                                </option>
                                                <option
                                                    value="approved"
                                                    {{ $filters['status'] === 'approved' ? 'selected' : '' }}
                                                >
                                                    Disetujui
                                                </option>
                                                <option
                                                    value="rejected"
                                                    {{ $filters['status'] === 'rejected' ? 'selected' : '' }}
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
                                                placeholder="Nama / CIF / NIK / No. HP"
                                                value="{{ $filters['q'] }}"
                                            />
                                        </div>

                                        <div class="col-md-2">
                                            <label for="date_from" class="form-label">
                                                Dari Tanggal
                                            </label>
                                            <input
                                                type="date"
                                                name="date_from"
                                                id="date_from"
                                                class="form-control"
                                                value="{{ $filters['date_from'] }}"
                                            />
                                        </div>

                                        <div class="col-md-2">
                                            <label for="date_to" class="form-label">
                                                Sampai Tanggal
                                            </label>
                                            <input
                                                type="date"
                                                name="date_to"
                                                id="date_to"
                                                class="form-control"
                                                value="{{ $filters['date_to'] }}"
                                            />
                                        </div>

                                        <div class="col-md-2 d-flex align-items-end">
                                            <button
                                                type="submit"
                                                class="btn btn-primary w-100"
                                            >
                                                <i class="ri-search-line align-bottom me-1"></i>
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
                                            <th>Nama Customer</th>
                                            <th>CIF</th>
                                            <th>Tanggal Pengajuan</th>
                                            <th>NIK</th>
                                            <th>No. HP</th>
                                            <th>Diajukan Oleh</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($approvals as $approval)
                                            <tr>
                                                <td>
                                                    <a
                                                        href="{{ route('customer-approval.detail', $approval->id) }}"
                                                        class="transaction-number"
                                                    >
                                                        {{ data_get($approval->pending_data, 'customer.name', $approval->name) }}
                                                    </a>
                                                </td>
                                                <td>
                                                    {{ $approval->cif ?? '-' }}
                                                </td>
                                                <td>
                                                    {{ $approval->updated_at ? $approval->updated_at->format('d/m/Y H:i') : '-' }}
                                                </td>
                                                <td>{{ data_get($approval->pending_data, 'customer.nik', $approval->nik) }}</td>
                                                <td>{{ data_get($approval->pending_data, 'customer.phone', $approval->phone) }}</td>
                                                <td>{{ $approval->updater->name ?? $approval->creator->name ?? '-' }}</td>
                                                <td>
                                                    <span class="status-badge status-{{ $approval->approval_status }}">
                                                        @switch($approval->approval_status)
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
                                                                {{ ucfirst($approval->approval_status) }}
                                                        @endswitch
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($approval->approval_status === 'pending')
                                                        <form
                                                            action="{{ route('customer-approval.approve', $approval->id) }}"
                                                            method="POST"
                                                            class="d-inline approve-form"
                                                        >
                                                            @csrf
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-success btn-approve"
                                                                title="Approve"
                                                                data-name="{{ data_get($approval->pending_data, 'customer.name', $approval->name) }}"
                                                            >
                                                                <i class="ri-check-line me-1"></i>
                                                            </button>
                                                        </form>

                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-danger"
                                                            title="Reject"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#rejectModal"
                                                            data-id="{{ $approval->id }}"
                                                            data-name="{{ data_get($approval->pending_data, 'customer.name', $approval->name) }}"
                                                        >
                                                            <i class="ri-close-line me-1"></i>
                                                        </button>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                                                        Tidak ada data approval edit customer
                                                        {{ $filters['status'] !== 'all' ? 'dengan status ' . $filters['status'] : '' }}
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
        </div>
    </div>
    <!-- Reject Modal -->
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
                        <h5 class="modal-title" id="rejectModalLabel">
                            Tolak Approval Edit Customer
                        </h5>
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
                            >{{ old('rejection_reason') }}</textarea>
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
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#approvalTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json',
                },
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100],
                ],
                order: [[2, 'desc']],
                responsive: true,
                dom:
                    '<"row"<"col-sm-6 col-md-6"l><"col-sm-6 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-6 col-md-6"i><"col-sm-6 col-md-6"p>>',
                columnDefs: [{ orderable: false, targets: [7] }],
            });

            // approve confirmation
            $(document).on('click', '.btn-approve', function () {
                const form = $(this).closest('form');
                const customerName = $(this).data('name');

                Swal.fire({
                    title: 'Setujui perubahan?',
                    text: 'Perubahan data customer ' + customerName + ' akan diterapkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, setujui',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // set reject modal action
            const rejectModal = document.getElementById('rejectModal');
            if (rejectModal) {
                rejectModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const id = button.getAttribute('data-id');
                    const name = button.getAttribute('data-name');

                    const form = document.getElementById('rejectForm');
                    const customerNameInput = document.getElementById('rejectCustomerName');
                    const rejectionReason = document.getElementById('rejection_reason');

                    form.action = '/customer-approval/' + id + '/reject';
                    customerNameInput.value = name ?? '-';
                    rejectionReason.value = '';
                });
            }

            // reject validation + confirmation
            const rejectForm = document.getElementById('rejectForm');
            if (rejectForm) {
                rejectForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const reason = document.getElementById('rejection_reason').value.trim();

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

            // flash message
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
