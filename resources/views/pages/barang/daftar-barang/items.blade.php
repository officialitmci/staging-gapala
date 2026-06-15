@extends('template.index')

@section('title')
    Gapala | Items - {{ isset($isGold) && $isGold ? ucfirst($category->name) : ucfirst($brand->name) }}
@endsection

@push('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" />
@endpush

@section('main')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Items - {{ isset($isGold) && $isGold ? ucfirst($category->name) : ucfirst($brand->name) }}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('item.index') }}">Barang</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('items.categories') }}">Categories</a></li>
                                @if(isset($isGold) && $isGold)
                                    <li class="breadcrumb-item active">
                                        {{ ucfirst($category->name) }}
                                    </li>
                                @else
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('items.brands', ['category_name' => $brand->category->name]) }}">
                                            {{ ucfirst($brand->category->name) }}
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active">{{ ucfirst($brand->name) }}</li>
                                @endif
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
                                <h5 class="card-title mb-0 flex-grow-1">Items List for {{ isset($isGold) && $isGold ? ucfirst($category->name) : ucfirst($brand->name) }}</h5>
                                <div class="d-flex gap-2">
                                    @if(isset($isGold) && $isGold)
                                        <a href="{{ route('items.categories') }}" class="btn btn-secondary">
                                            <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                                        </a>
                                    @else
                                        <a href="{{ route('items.brands', ['category_name' => $brand->category->name]) }}" class="btn btn-secondary">
                                            <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                                        </a>
                                    @endif

                                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                                        <i class="ri-add-line align-bottom me-1"></i>
                                        {{ isset($isGold) && $isGold ? 'Add Gold Item' : 'Add Item' }}
                                    </a>

                                </div>
                            </div>
                            <p class="card-title-desc mb-0 mt-2">
                                Category: {{ isset($isGold) && $isGold ? ucfirst($category->name) : ucfirst($brand->name) }} | Total Items: {{ $items->count() }}
                            </p>
                        </div>
                        <div class="card-body">
                            <table id="itemsTable" class="table nowrap align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Item Name</th>
                                        <th>Brand</th>
                                        <th>Category</th>
                                        <th>Specification</th>
                                        <th>Price</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>{{ $item->name }}</td>

                                            @if(isset($isGold) && $isGold)
                                                <td>-</td>
                                                <td>{{ ucfirst($category->name) }}</td>
                                                <td>-</td>
                                                <td>-</td>
                                            @else
                                                <td>{{ ucfirst($item->brand->name) }}</td>
                                                <td>{{ ucfirst($item->brand->category->name) }}</td>
                                                <td>{{ $item->specification ?? '-' }}</td>
                                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            @endif

                                            <td>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary edit-item-btn"
                                                    data-item-id="{{ $item->id }}"
                                                    data-item-name="{{ $item->name }}"
                                                    data-item-price="{{ $item->price }}"
                                                    data-item-specification="{{ $item->specification ?? '' }}">
                                                    <i class="ri-edit-2-line"></i> Edit
                                                </button>

                                                <button type="button"
                                                    class="btn btn-sm btn-danger remove-item-btn"
                                                    data-item-id="{{ $item->id }}">
                                                    <i class="ri-delete-bin-line"></i> Hapus
                                                </button>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                                                    <h5>No Items Found</h5>
                                                    <p>There are no items available for this brand at the moment.</p>
                                                    <a href="{{ route('items.brands', ['category_name' => $brand->category->name]) }}" class="btn btn-primary">
                                                        <i class="ri-arrow-left-line me-1"></i> Back to Brands
                                                    </a>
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

        <!-- Add Item Modal -->
        <div class="modal fade" id="addItemModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ isset($isGold) && $isGold ? 'Tambah Gold Item' : 'Tambah Item Baru' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form id="addItemForm" method="POST" action="{{ route('items.store') }}">
                            @csrf

                            {{-- =========================
                                NORMAL ITEM
                            ========================== --}}
                            @if(!isset($isGold) || !$isGold)

                                <div class="mb-3">
                                    <label class="form-label">Brand</label>
                                    <input type="text" class="form-control"
                                        value="{{ ucfirst($brand->name) }}" readonly>
                                    <input type="hidden" name="brand_id" value="{{ $brand->id }}">
                                </div>

                            {{-- =========================
                                GOLD ITEM
                            ========================== --}}
                            @else

                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control"
                                        value="{{ ucfirst($category->name) }}" readonly>
                                </div>

                                <input type="hidden" name="is_gold" value="1">
                                <input type="hidden" name="category_id" value="{{ $category->id }}">

                            @endif


                            {{-- =========================
                                FIELD YANG SAMA
                            ========================== --}}
                            <div class="mb-3">
                                <label class="form-label">Nama Item</label>
                                <input type="text" class="form-control"
                                    name="name"
                                    placeholder="Masukkan nama item"
                                    required autocomplete="off">
                            </div>


                            {{-- =========================
                                KHUSUS NORMAL ITEM SAJA
                            ========================== --}}
                            @if(!isset($isGold) || !$isGold)

                                <div class="mb-3">
                                    <label class="form-label">Spesifikasi</label>
                                    <textarea class="form-control"
                                            name="specification"
                                            rows="3"
                                            placeholder="Masukkan spesifikasi item"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga</label>
                                    <input type="number"
                                        class="form-control"
                                        name="price"
                                        placeholder="Masukkan harga item"
                                        required min="0" step="0.01">
                                </div>

                            @endif


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" id="submitItemBtn" class="btn btn-primary">
                                    Simpan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div class="modal fade" id="editItemModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form id="editItemForm">
                            @csrf
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="item_id" id="editItemId">

                            <div class="mb-3">
                                <label class="form-label">Nama Item</label>
                                <input type="text" class="form-control" name="name" id="editItemName" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" class="form-control" name="price" id="editItemPrice" min="0" step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Spesifikasi</label>
                                <textarea name="specification" class="form-control" id="editItemSpecification" rows="3"></textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary" id="submitEditItemBtn">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery (must be loaded before DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="assets/js/pages/datatables.init.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session("success") }}',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session("error") }}',
                confirmButtonColor: '#f06548'
            });
        @endif
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {

        /* =========================
        DATATABLE
        ========================== */
        if ($('#itemsTable').length) {
            $('#itemsTable').DataTable({
                scrollX: true,
                dom: 'lfrtip',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
            });
        }

        /* =========================
        DELETE BUTTON
        ========================== */
        document.addEventListener('click', function (e) {
            if (e.target.closest('.remove-item-btn')) {
                e.preventDefault();

                const btn = e.target.closest('.remove-item-btn');
                const itemId = btn.dataset.itemId;

                Swal.fire({
                    title: 'Hapus Item',
                    text: 'Apakah Anda yakin ingin menghapus item ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#74788d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const originalText = btn.innerHTML;
                        btn.disabled = true;
                        btn.innerHTML = '<i class="ri-loader-4-line"></i> Menghapus...';

                        fetch('/barang/' + itemId, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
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
                                text: 'Terjadi kesalahan saat menghapus item',
                                confirmButtonColor: '#f06548',
                            });
                        })
                        .finally(() => {
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                        });
                    }
                });
            }
        });

        /* =========================
        FORM SUBMIT AJAX (FIXED)
        ========================== */

        const form = document.getElementById('addItemForm');

        if (!form) {
            console.error('Form addItemForm tidak ditemukan');
            return;
        }

        const submitBtn = document.getElementById('submitItemBtn');

        form.addEventListener('submit', function (e) {

            e.preventDefault();   // STOP normal submit
            e.stopImmediatePropagation(); // STOP semua event lain

            console.log("Form intercepted. Submit via AJAX.");

            const formData = new FormData(form);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Menyimpan...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest', // 🔥 penting
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Terjadi kesalahan');
                    }

                    return data;
                } else {
                    const text = await response.text();
                    throw new Error('Response bukan JSON: ' + text.substring(0, 200));
                }
            })
            .then(data => {

                console.log("Server response:", data);

                if (data.status === 'success') {

                    const modalEl = document.getElementById('addItemModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 2000,              // ⏱ hilang otomatis 2 detik
                        showConfirmButton: false, // ❌ tanpa tombol OK
                        timerProgressBar: true
                    });

                    // reload tabel atau halaman setelah 2 detik
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Terjadi kesalahan',
                        confirmButtonColor: '#f06548'
                    });
                }
            })

            .catch(error => {
                console.error("AJAX Error:", error);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menyimpan data',
                    confirmButtonColor: '#f06548'
                });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });

        });

        /* =========================
        RESET FORM SAAT MODAL TUTUP
        ========================== */
        const modalElement = document.getElementById('addItemModal');

        if (modalElement) {
            modalElement.addEventListener('hidden.bs.modal', function () {
                form.reset();
            });
        }

        /* =========================
        EDIT ITEM MODAL & AJAX
        ========================= */
        document.addEventListener('click', function (e) {
            if (e.target.closest('.edit-item-btn')) {
                const btn = e.target.closest('.edit-item-btn');
                const itemId = btn.dataset.itemId;
                const itemName = btn.dataset.itemName;
                const itemPrice = btn.dataset.itemPrice;
                const itemSpec = btn.dataset.itemSpecification; // ubah dari description

                document.getElementById('editItemId').value = itemId;
                document.getElementById('editItemName').value = itemName;
                document.getElementById('editItemPrice').value = itemPrice;
                document.getElementById('editItemSpecification').value = itemSpec;

                const modalEl = document.getElementById('editItemModal');
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });

        const editForm = document.getElementById('editItemForm');
        const submitEditBtn = document.getElementById('submitEditItemBtn');

        editForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const itemId = document.getElementById('editItemId').value;
            const formData = new FormData(editForm);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const originalText = submitEditBtn.innerHTML;

            submitEditBtn.disabled = true;
            submitEditBtn.innerHTML = 'Menyimpan...';

            fetch('/daftar-barang/items/' + itemId, {
                method: 'POST', // Laravel PUT via _method
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const modalEl = document.getElementById('editItemModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });

                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message,
                        confirmButtonColor: '#f06548'
                    });
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memperbarui data',
                    confirmButtonColor: '#f06548'
                });
            })
            .finally(() => {
                submitEditBtn.disabled = false;
                submitEditBtn.innerHTML = originalText;
            });
        });

    });
</script>

@endpush
