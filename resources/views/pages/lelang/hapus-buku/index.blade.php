@extends("template.index")

@section("title")
    Gapala | Approval Hapus Buku
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Approval Hapus Buku</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0);">Lelang</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Approval Hapus Buku
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @if(session("success"))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-checkbox-circle-line align-bottom me-2"></i>
                    {{ session("success") }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session("error"))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ri-error-warning-line align-bottom me-2"></i>
                    {{ session("error") }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                Daftar Pengajuan Hapus Buku
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Pengajuan</th>
                                            <th>Nama Barang</th>
                                            <th>Cabang</th>
                                            <th>Biaya Hapus Buku</th>
                                            <th>Keterangan</th>
                                            <th>Status</th>
                                            <th>Diajukan Oleh</th>
                                            <th>Disetujui Oleh</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($bookDeletions as $index => $bookDeletion)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>

                                                <td>
                                                    {{ $bookDeletion->created_at ? $bookDeletion->created_at->format("d M Y H:i") : "-" }}
                                                </td>

                                                <td>
                                                    @php
                                                        $pawnItem = $bookDeletion->loan?->pawnItem ?? null;
                                                    @endphp

                                                    @if($pawnItem)
                                                        @if($pawnItem->item)
                                                            {{ $pawnItem->item->name }}
                                                        @elseif($pawnItem->goldItem)
                                                            {{ $pawnItem->goldItem->name }}
                                                        @elseif($pawnItem->vehicleItem)
                                                            {{ $pawnItem->vehicleItem->name }}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $bookDeletion->branch->name ?? "-" }}
                                                </td>

                                                <td class="fw-bold text-danger">
                                                    Rp {{ number_format($bookDeletion->biaya_hapus_buku ?? 0, 0, ",", ".") }}
                                                </td>

                                                <td>
                                                    {{ $bookDeletion->description ?: "-" }}
                                                </td>

                                                <td>
                                                    @if($bookDeletion->status === "waiting")
                                                        <span class="badge bg-warning text-dark">
                                                            Menunggu
                                                        </span>
                                                    @elseif($bookDeletion->status === "approve")
                                                        <span class="badge bg-success">
                                                            Disetujui
                                                        </span>
                                                    @elseif($bookDeletion->status === "reject")
                                                        <span class="badge bg-danger">
                                                            Ditolak
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            {{ ucfirst($bookDeletion->status) }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $bookDeletion->creator->name ?? "-" }}
                                                </td>

                                                <td>
                                                    {{ $bookDeletion->approver->name ?? "-" }}
                                                </td>

                                                <td>
                                                    @if($bookDeletion->status === "waiting")
                                                        <div class="btn-group">
                                                            <form
                                                                action="{{ route('book-deletions.approve', $bookDeletion->id) }}"
                                                                method="POST"
                                                                class="d-inline approve-form"
                                                            >
                                                                @csrf

                                                                <button type="submit" class="btn btn-sm btn-success">
                                                                    <i class="ri-check-line"></i>
                                                                    Setujui
                                                                </button>
                                                            </form>

                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-danger"
                                                                onclick="showRejectModal({{ $bookDeletion->id }})"
                                                            >
                                                                <i class="ri-close-line"></i>
                                                                Tolak
                                                            </button>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">
                                                            Tidak ada aksi
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                                                        Belum ada pengajuan hapus buku.
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if(method_exists($bookDeletions, "links"))
                                <div class="mt-3">
                                    {{ $bookDeletions->links() }}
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="rejectForm" action="" method="POST" class="reject-form">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectModalLabel">
                            Tolak Pengajuan Hapus Buku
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
                            <label for="rejection_reason" class="form-label">
                                Alasan Penolakan
                            </label>
                            <textarea
                                class="form-control"
                                id="rejection_reason"
                                name="rejection_reason"
                                rows="3"
                                maxlength="500"
                                placeholder="Masukkan alasan penolakan"
                            ></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const approveForms = document.querySelectorAll('.approve-form');

            approveForms.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: 'Anda akan menyetujui pengajuan hapus buku ini.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Setujui',
                        cancelButtonText: 'Batal',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            const rejectForm = document.querySelector('.reject-form');

            if (rejectForm) {
                rejectForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Tolak pengajuan?',
                        text: 'Pengajuan hapus buku ini akan ditolak.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            rejectForm.submit();
                        }
                    });
                });
            }

            @if(session("success"))
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session("success") }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif

            @if(session("error"))
                Swal.fire({
                    title: 'Gagal!',
                    text: '{{ session("error") }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif
        });

        function showRejectModal(id) {
            document.getElementById('rejectForm').action =
                '{{ route("book-deletions.reject", ":id") }}'.replace(':id', id);

            const rejectModal = new bootstrap.Modal(
                document.getElementById('rejectModal')
            );

            rejectModal.show();
        }
    </script>
@endpush
