@extends('template.index')

@section('title')
    Gapala | Item Approval
@endsection

@push('css')
<style>
.approval-card {
    border-radius: 14px;
    transition: all 0.2s ease;
}

.approval-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.badge.bg-warning-subtle {
    background: rgba(255,193,7,0.15);
}
</style>
@endpush


@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Item Approval</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('item.index') }}">Barang</a></li>
                                <li class="breadcrumb-item active">Item Approval</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">Pending Items for Approval</h5>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        id="approve-all-btn"
                                        class="btn btn-success">
                                        <i class="ri-check-double-line align-bottom me-1"></i> Approve All
                                    </button>
                                    <a href="{{ route('item.index') }}" class="btn btn-secondary">
                                        <i class="ri-arrow-left-line align-bottom me-1"></i> Back to Items
                                    </a>
                                </div>
                            </div>
                            <p class="card-title-desc mb-0 mt-2">
                                Total Pending Items: {{ $pendingItems->count() }} | Total Pending Deletions: {{ $pendingDeletions->count() }} | Total Pending Brand Deletions: {{ $pendingBrandDeletions->count() }} | Total Pending Category Deletions: {{ $pendingCategoryDeletions->count() ?? 0 }}
                            </p>
                        </div>
                        <div class="card-body">
                            {{-- SECTION: Pending Approval Items --}}
@forelse($pendingItems as $item)
    <div class="card shadow-sm border-0 mb-4 approval-card">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <div class="d-flex align-items-center mb-2">
                        <h5 class="mb-0 fw-semibold me-2">{{ ucfirst($item->name) }}</h5>
                        <span class="badge bg-warning-subtle text-warning border border-warning">
                            Pending Approval
                        </span>
                    </div>

                    <div class="row small text-muted">
                        <div class="col-md-6 mb-2">
                            <strong>Category:</strong> {{ ucfirst($item->brand->category->name) }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Brand:</strong> {{ ucfirst($item->brand->name) }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Input By:</strong> {{ $item->creator->name ?? 'Unknown' }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Date:</strong> {{ $item->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    @if($item->specification)
                        <div class="mt-2">
                            <strong>Spesifikasi:</strong>
                            <div class="text-muted small">{{ $item->specification }}</div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="fs-4 fw-bold text-primary mb-3">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </div>

                    <div class="d-flex justify-content-lg-end gap-2">
                        <button type="button"
                            class="btn btn-success approve-btn px-4"
                            data-item-id="{{ $item->id }}">
                            <i class="ri-check-line me-1"></i> Approve
                        </button>

                        <button type="button"
                            class="btn btn-outline-danger reject-btn px-4"
                            data-item-id="{{ $item->id }}">
                            <i class="ri-close-line me-1"></i> Reject
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@empty
    {{-- Jangan tampilkan empty ini kalau masih ada pending deletions --}}
    @if($pendingDeletions->count() == 0)
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="ri-checkbox-circle-line fs-1 text-muted"></i>
            </div>
            <h5 class="text-muted">No Pending Items</h5>
            <p class="text-muted">There are no items waiting for approval at the moment.</p>
        </div>
    @endif
@endforelse


{{-- SECTION: Pending Deletion Requests --}}
<div class="mt-5">
    <h5 class="card-title mb-4">
        <i class="ri-delete-bin-line text-danger me-2"></i>
        Pending Item Deletion Requests
    </h5>

    @forelse($pendingDeletions as $item)
        <div class="card shadow-sm border-0 mb-4 approval-card border-start border-4 border-danger">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="mb-0 fw-semibold me-2">{{ ucfirst($item->name) }}</h5>
                            <span class="badge bg-danger-subtle text-danger border border-danger">
                                Pending Deletion
                            </span>
                        </div>

                        <div class="row small text-muted">
                            <div class="col-md-6 mb-2">
                                <strong>Category:</strong> {{ ucfirst($item->brand->category->name) }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Brand:</strong> {{ ucfirst($item->brand->name) }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Requested By:</strong> {{ $item->deletionRequester->name ?? 'Unknown' }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Request Date:</strong> {{ $item->deletion_requested_at }}
                            </div>
                        </div>

                        @if($item->specification)
                            <div class="mt-2">
                                <strong>Spesifikasi:</strong>
                                <div class="text-muted small">{{ $item->specification }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <div class="fs-4 fw-bold text-primary mb-3">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>

                        <div class="d-flex justify-content-lg-end gap-2">
                            <button type="button"
                                class="btn btn-danger approve-deletion-btn px-4"
                                data-item-id="{{ $item->id }}">
                                <i class="ri-delete-bin-line me-1"></i> Approve Deletion
                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary reject-deletion-btn px-4"
                                data-item-id="{{ $item->id }}">
                                <i class="ri-close-line me-1"></i> Reject
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        {{-- Empty untuk deletion request --}}
        @if($pendingItems->count() > 0)
            <div class="text-center py-4">
                <h6 class="text-muted mb-1">No Pending Deletion Requests</h6>
                <p class="text-muted mb-0">There are no deletion requests at the moment.</p>
            </div>
        @endif

        {{-- Empty global: kalau pendingItems juga kosong, tampilkan satu empty saja (yang utama di atas) --}}
    @endforelse
</div>

{{-- SECTION: Pending Brand Deletion Requests --}}
<div class="mt-5">
    <h5 class="card-title mb-4">
        <i class="ri-price-tag-3-line text-danger me-2"></i>
        Pending Brand Deletion Requests
    </h5>

    @forelse($pendingBrandDeletions as $brand)
        <div class="card shadow-sm border-0 mb-4 approval-card border-start border-4 border-danger">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="mb-0 fw-semibold me-2">{{ ucfirst($brand->name) }}</h5>
                            <span class="badge bg-danger-subtle text-danger border border-danger">
                                Pending Brand Deletion
                            </span>
                        </div>

                        <div class="row small text-muted">
                            <div class="col-md-6 mb-2">
                                <strong>Category:</strong> {{ ucfirst($brand->category->name) }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Items:</strong> {{ $brand->items()->count() }} (must be 0)
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Requested By:</strong> {{ $brand->deletionRequester->name ?? 'Unknown' }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Request Date:</strong> {{ $brand->deletion_requested_at }}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <div class="d-flex justify-content-lg-end gap-2">
                            <button type="button"
                                class="btn btn-danger approve-brand-deletion-btn px-4"
                                data-brand-id="{{ $brand->id }}">
                                <i class="ri-delete-bin-line me-1"></i> Approve Deletion
                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary reject-brand-deletion-btn px-4"
                                data-brand-id="{{ $brand->id }}">
                                <i class="ri-close-line me-1"></i> Reject
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-4">
            <h6 class="text-muted mb-1">No Pending Brand Deletion Requests</h6>
            <p class="text-muted mb-0">There are no brand deletion requests at the moment.</p>
        </div>
    @endforelse
</div>

{{-- SECTION: Pending Category Deletion Requests --}}
<div class="mt-5">
    <h5 class="card-title mb-4">
        <i class="ri-folder-line text-danger me-2"></i>
        Pending Category Deletion Requests
    </h5>

    @forelse($pendingCategoryDeletions ?? collect() as $category)
        <div class="card shadow-sm border-0 mb-4 approval-card border-start border-4 border-danger">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="mb-0 fw-semibold me-2">{{ ucfirst($category->name) }}</h5>
                            <span class="badge bg-danger-subtle text-danger border border-danger">
                                Pending Category Deletion
                            </span>
                        </div>

                        <div class="row small text-muted">
                            <div class="col-md-6 mb-2">
                                <strong>Brands:</strong> {{ $category->brands()->count() }} (must be 0)
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Requested By:</strong> {{ $category->deletionRequester->name ?? 'Unknown' }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Request Date:</strong> {{ $category->deletion_requested_at }}
                            </div>
                        </div>

                        @if($category->tipe_perhitungan_bunga)
                            <div class="mt-2">
                                <strong>Tipe Perhitungan Bunga:</strong>
                                <span class="badge bg-info">{{ ucfirst($category->tipe_perhitungan_bunga) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <div class="d-flex justify-content-lg-end gap-2">
                            <button type="button"
                                class="btn btn-danger approve-category-deletion-btn px-4"
                                data-category-id="{{ $category->id }}">
                                <i class="ri-delete-bin-line me-1"></i> Approve Deletion
                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary reject-category-deletion-btn px-4"
                                data-category-id="{{ $category->id }}">
                                <i class="ri-close-line me-1"></i> Reject
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-4">
            <h6 class="text-muted mb-1">No Pending Category Deletion Requests</h6>
            <p class="text-muted mb-0">There are no category deletion requests at the moment.</p>
        </div>
    @endforelse
</div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle Approve All button click
            const approveAllBtn = document.getElementById('approve-all-btn');
            if (approveAllBtn) {
                approveAllBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Setujui Semua Item',
                        text: 'Apakah Anda yakin ingin menyetujui semua item yang menunggu persetujuan?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0ab39c',
                        cancelButtonColor: '#f06548',
                        confirmButtonText: 'Ya, Setujui Semua',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menyetujui...';

                            fetch('{{ route("items.approve-all") }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menyetujui semua item',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            }

            // Handle Approve button click
            document.querySelectorAll('.approve-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var itemId = this.getAttribute('data-item-id');

                    Swal.fire({
                        title: 'Setujui Item',
                        text: 'Apakah Anda yakin ingin menyetujui item ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0ab39c',
                        cancelButtonColor: '#f06548',
                        confirmButtonText: 'Ya, Setujui',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menyetujui...';

                            fetch('{{ route("items.approve", ['id' => ':id']) }}'.replace(':id', itemId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menyetujui item',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Reject button click
            document.querySelectorAll('.reject-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var itemId = this.getAttribute('data-item-id');

                    Swal.fire({
                        title: 'Tolak Item',
                        input: 'textarea',
                        inputLabel: 'Alasan Penolakan',
                        inputPlaceholder: 'Masukkan alasan penolakan...',
                        inputAttributes: {
                            'aria-label': 'Alasan Penolakan',
                            'maxlength': 255,
                            'rows': 3
                        },
                        showCancelButton: true,
                        confirmButtonColor: '#f06548',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                        preConfirm: (reason) => {
                            if (!reason) {
                                Swal.showValidationMessage('Alasan penolakan harus diisi');
                                return false;
                            }
                            return reason;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menolak...';

                            const formData = new FormData();
                            formData.append('rejection_reason', result.value);
                            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                            fetch('{{ route("items.reject", ['id' => ':id']) }}'.replace(':id', itemId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menolak item',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Approve Deletion button click
            document.querySelectorAll('.approve-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var itemId = this.getAttribute('data-item-id');

                    Swal.fire({
                        title: 'Setujui Penghapusan Item',
                        text: 'Apakah Anda yakin ingin menyetujui penghapusan item ini? Item akan dihapus secara permanen.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Hapus Item',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menghapus...';

                            fetch('{{ route("items.approve-deletion", ['id' => ':id']) }}'.replace(':id', itemId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menyetujui penghapusan item',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Reject Deletion button click
            document.querySelectorAll('.reject-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var itemId = this.getAttribute('data-item-id');

                    Swal.fire({
                        title: 'Tolak Penghapusan Item',
                        input: 'textarea',
                        inputLabel: 'Alasan Penolakan',
                        inputPlaceholder: 'Masukkan alasan penolakan...',
                        inputAttributes: {
                            'aria-label': 'Alasan Penolakan',
                            'maxlength': 255,
                            'rows': 3
                        },
                        showCancelButton: true,
                        confirmButtonColor: '#f06548',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                        preConfirm: (reason) => {
                            if (!reason) {
                                Swal.showValidationMessage('Alasan penolakan harus diisi');
                                return false;
                            }
                            return reason;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menolak...';

                            const formData = new FormData();
                            formData.append('rejection_reason', result.value);
                            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                            fetch('{{ route("items.reject-deletion", ['id' => ':id']) }}'.replace(':id', itemId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menolak penghapusan item',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Approve Brand Deletion button click
            document.querySelectorAll('.approve-brand-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var brandId = this.getAttribute('data-brand-id');

                    Swal.fire({
                        title: 'Setujui Penghapusan Brand',
                        text: 'Apakah Anda yakin ingin menyetujui penghapusan brand ini? Brand akan dihapus secara permanen.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Hapus Brand',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menghapus...';

                            fetch('{{ route("brands.approve-deletion", ['id' => ':id']) }}'.replace(':id', brandId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menyetujui penghapusan brand',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Reject Brand Deletion button click
            document.querySelectorAll('.reject-brand-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var brandId = this.getAttribute('data-brand-id');

                    Swal.fire({
                        title: 'Tolak Penghapusan Brand',
                        input: 'textarea',
                        inputLabel: 'Alasan Penolakan',
                        inputPlaceholder: 'Masukkan alasan penolakan...',
                        inputAttributes: {
                            'aria-label': 'Alasan Penolakan',
                            'maxlength': 255,
                            'rows': 3
                        },
                        showCancelButton: true,
                        confirmButtonColor: '#f06548',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                        preConfirm: (reason) => {
                            if (!reason) {
                                Swal.showValidationMessage('Alasan penolakan harus diisi');
                                return false;
                            }
                            return reason;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menolak...';

                            const formData = new FormData();
                            formData.append('rejection_reason', result.value);
                            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                            fetch('{{ route("brands.reject-deletion", ['id' => ':id']) }}'.replace(':id', brandId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menolak penghapusan brand',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Approve Category Deletion button click
            document.querySelectorAll('.approve-category-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var categoryId = this.getAttribute('data-category-id');

                    Swal.fire({
                        title: 'Setujui Penghapusan Kategori',
                        text: 'Apakah Anda yakin ingin menyetujui penghapusan kategori ini?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Hapus Kategori',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menghapus...';

                            fetch('{{ route("categories.approve-deletion", ['id' => ':id']) }}'.replace(':id', categoryId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menyetujui penghapusan kategori',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });

            // Handle Reject Category Deletion button click
            document.querySelectorAll('.reject-category-deletion-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var categoryId = this.getAttribute('data-category-id');

                    Swal.fire({
                        title: 'Tolak Penghapusan Kategori',
                        input: 'textarea',
                        inputLabel: 'Alasan Penolakan',
                        inputPlaceholder: 'Masukkan alasan penolakan...',
                        inputAttributes: {
                            'aria-label': 'Alasan Penolakan',
                            'maxlength': 255,
                            'rows': 3
                        },
                        showCancelButton: true,
                        confirmButtonColor: '#f06548',
                        cancelButtonColor: '#74788d',
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                        preConfirm: (reason) => {
                            if (!reason) {
                                Swal.showValidationMessage('Alasan penolakan harus diisi');
                                return false;
                            }
                            return reason;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = this;
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menolak...';

                            const formData = new FormData();
                            formData.append('rejection_reason', result.value);
                            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                            fetch('{{ route("categories.reject-deletion", ['id' => ':id']) }}'.replace(':id', categoryId), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menolak penghapusan kategori',
                                    confirmButtonColor: '#f06548',
                                });
                            })
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                            });
                        }
                    });
                });
            });
        });
    </script>
@endpush
