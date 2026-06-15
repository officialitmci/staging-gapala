@extends("template.index")

@section("title")
    Persetujuan Keuangan
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                Persetujuan Keuangan
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table
                                    class="table table-bordered table-hover align-middle table-nowrap mb-0"
                                >
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Jenis</th>
                                            <th>Dari Cabang</th>
                                            <th>Ke Cabang</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Catatan</th>
                                            <th>Diajukan Oleh</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($approvals as $index => $approval)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    {{ $approval->created_at->format("d M Y H:i") }}
                                                </td>
                                                <td>
                                                    @if ($approval->type === "topup")
                                                        <span class="badge bg-success">
                                                            Topup
                                                        </span>
                                                    @elseif ($approval->type === "auction")
                                                        <span class="badge bg-secondary">
                                                            Lelang
                                                        </span>
                                                    @elseif ($approval->type === "penarikan_uang_kelebihan")
                                                        <span class="badge bg-success">
                                                            Pencairan Kelebihan
                                                        </span>
                                                    @elseif ($approval->type === "alokasi_uang_kelebihan")
                                                        <span class="badge bg-primary">
                                                            Alokasi Kelebihan
                                                        </span>
                                                    @else
                                                        <span class="badge bg-info">
                                                            Setor
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $approval->fromBranch->name ?? "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->toBranch->name ?? "-" }}
                                                </td>
                                                <td>
                                                    Rp.
                                                    {{ number_format($approval->amount, 0, ",", ".") }}
                                                </td>
                                                <td>
                                                    @if ($approval->status === "pending")
                                                        <span
                                                            class="badge bg-warning text-dark"
                                                        >
                                                            Menunggu
                                                        </span>
                                                    @elseif ($approval->status === "approved")
                                                        <span
                                                            class="badge bg-success"
                                                        >
                                                            Disetujui
                                                        </span>
                                                    @else
                                                        <span
                                                            class="badge bg-danger"
                                                        >
                                                            Ditolak
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $approval->notes ?: "-" }}
                                                </td>
                                                <td>
                                                    {{ $approval->creator->name ?? "-" }}
                                                </td>
                                                <td>
                                                    @if ($approval->status === "pending")
                                                        <div class="btn-group">
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-success"
                                                                onclick="
                                                                    approveApproval(
                                                                        {{ $approval->id }},
                                                                    )
                                                                "
                                                            >
                                                                <i
                                                                    class="ri-check-line"
                                                                ></i>
                                                                Setujui
                                                            </button>
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-danger"
                                                                onclick="
                                                                    showRejectModal(
                                                                        {{ $approval->id }},
                                                                    )
                                                                "
                                                            >
                                                                <i
                                                                    class="ri-close-line"
                                                                ></i>
                                                                Tolak
                                                            </button>
                                                        </div>
                                                    @else
                                                        <span
                                                            class="text-muted"
                                                        >
                                                            @if ($approval->approvedBy)
                                                                    Disetujui
                                                                    oleh
                                                                    {{ $approval->approvedBy->name }}
                                                            @endif
                                                        </span>
                                                    @endif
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
                                                        Belum ada permintaan
                                                        persetujuan keuangan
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
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">
                        Tolak Permintaan
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" action="" method="POST">
                        @csrf
                        <input
                            type="hidden"
                            id="rejectApprovalId"
                            name="approval_id"
                        />
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">
                                Alasan Penolakan (Opsional)
                            </label>
                            <textarea
                                class="form-control"
                                id="rejection_reason"
                                name="rejection_reason"
                                rows="3"
                                maxlength="500"
                            ></textarea>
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
                        type="submit"
                        form="rejectForm"
                        class="btn btn-danger"
                    >
                        Tolak
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    @if (session('success_reject'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success_reject') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    @endif
</script>
    <script>
        function approveApproval(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Anda akan menyetujui permintaan ini',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action =
                        '{{ route("financial-approval.approve", ":id") }}'.replace(
                            ':id',
                            id,
                        );

                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content');
                    if (csrfToken) {
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        form.appendChild(csrfInput);
                    }

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function showRejectModal(id) {
            document.getElementById('rejectApprovalId').value = id;
            document.getElementById('rejectForm').action =
                '{{ route("financial-approval.reject", ":id") }}'.replace(
                    ':id',
                    id,
                );
            const rejectModal = new bootstrap.Modal(
                document.getElementById('rejectModal'),
            );
            rejectModal.show();
        }
    </script>
@endpush
