@extends("template.index")

@section("title")
    Gapala | Kategori Barang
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
                        <h4 class="mb-sm-0">Program Utama</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Barang</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Kategori Barang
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
                        <div
                            class="card-header d-flex justify-content-between align-items-center"
                        >
                            <h5 class="card-title mb-0">Kategori Barang</h5>
                            <button
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#addCategory"
                            >
                                <i class="ri-add-line"></i>
                                Tambah Kategori
                            </button>
                        </div>
                        <div class="card-body">
                            <table
                                id="scroll-horizontal"
                                class="table nowrap align-middle"
                                style="width: 100%"
                            >
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10px">
                                            No
                                        </th>
                                        <th>Gambar</th>
                                        <th>Nama Kategori</th>
                                        <th>Syarat Khusus</th>
                                        <th>Patok Taksiran Max (%)</th>
                                        <th>Plafon Pinjaman Max (%)</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $index => $category)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if ($category->image)
                                                    <img
                                                        class="img-fluid"
                                                        width="100"
                                                        src="{{ asset($category->image) }}"
                                                    />
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $category->name }}</td>
                                            <td>
                                                {{ $category->description ?? "-" }}
                                            </td>
                                            <td>
                                                {{ rtrim(rtrim($category->patok_taksiran_max, "0"), ".") }}%
                                            </td>
                                            <td>
                                                {{ rtrim(rtrim($category->plafon_pinjaman_max, "0"), ".") }}%
                                            </td>
                                            <td>
                                                <div
                                                    class="dropdown d-inline-block"
                                                >
                                                    <button
                                                        class="btn btn-soft-secondary btn-sm dropdown"
                                                        data-bs-toggle="dropdown"
                                                    >
                                                        <i
                                                            class="ri-more-fill align-middle"
                                                        ></i>
                                                    </button>
                                                    <ul
                                                        class="dropdown-menu dropdown-menu-end"
                                                    >
                                                        <li>
                                                            <a
                                                                href="{{ route("categories.edit", $category->id) }}"
                                                                class="dropdown-item"
                                                            >
                                                                <i
                                                                    class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                ></i>
                                                                Edit
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <button
                                                                class="dropdown-item remove-item-btn"
                                                                data-id="{{ $category->id }}"
                                                            >
                                                                <i
                                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                ></i>
                                                                Delete
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Start Modal Add --}}
                    <div
                        id="addCategory"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                        style="display: none"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Tambah Kategori Barang
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form
                                        id="addCategoryForm"
                                        class="row"
                                        enctype="multipart/form-data"
                                    >
                                        @csrf

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Nama Kategori
                                            </label>
                                            <input
                                                type="text"
                                                name="name"
                                                class="form-control"
                                                placeholder="Masukkan Nama Kategori"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Patok Taksiran Max (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    name="patok_taksiran"
                                                    class="form-control"
                                                    placeholder="Patok Taksiran Max"
                                                    required
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Plafon Pinjaman Max (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    name="plafon_pinjaman"
                                                    class="form-control"
                                                    placeholder="Plafon Pinjaman Max"
                                                    required
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Gambar (Optional)
                                            </label>
                                            <input
                                                type="file"
                                                name="image"
                                                class="form-control"
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Syarat Khusus
                                            </label>
                                            <textarea
                                                name="syarat_khusus"
                                                class="form-control"
                                                placeholder="Masukkan Syarat Khusus"
                                                rows="3"
                                            ></textarea>
                                        </div>

                                        <div class="text-end">
                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                            >
                                                Tambah Cabang
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Modal Add --}}
                    {{-- Start Modal Edit --}}
                    <div
                        id="editCategory"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Edit Kategori Barang
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form
                                        id="editCategoryForm"
                                        class="row"
                                        enctype="multipart/form-data"
                                    >
                                        @csrf
                                        @method("PUT")

                                        <input
                                            type="hidden"
                                            name="id"
                                            id="edit_id"
                                        />

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Nama Kategori
                                            </label>
                                            <input
                                                type="text"
                                                name="name"
                                                id="edit_name"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Patok Taksiran Max (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    name="patok_taksiran"
                                                    id="edit_patok_taksiran"
                                                    class="form-control"
                                                    oninput="
                                                        this.value =
                                                            this.value.replace(
                                                                /[^0-9.]/g,
                                                                '',
                                                            )
                                                    "
                                                    required
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Plafon Pinjaman Max (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    name="plafon_pinjaman"
                                                    id="edit_plafon_pinjaman"
                                                    class="form-control"
                                                    oninput="
                                                        this.value =
                                                            this.value.replace(
                                                                /[^0-9.]/g,
                                                                '',
                                                            )
                                                    "
                                                    required
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Gambar (Optional)
                                            </label>
                                            <input
                                                type="file"
                                                name="image"
                                                class="form-control"
                                            />
                                            <small class="text-muted">
                                                Kosongkan jika tidak ingin
                                                mengganti gambar
                                            </small>
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Syarat Khusus
                                            </label>
                                            <textarea
                                                name="syarat_khusus"
                                                id="edit_description"
                                                class="form-control"
                                                rows="3"
                                            ></textarea>
                                        </div>

                                        <div class="text-end">
                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Modal Edit --}}
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
@endsection

@push("script")
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>
    <script src="{{ asset("assets/js/pages/datatables.init.js") }}"></script>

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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            $('#addCategoryForm').on('submit', function (e) {
                e.preventDefault();

                let form = this;
                let formData = new FormData(form);

                Swal.fire({
                    title: 'Apakah data yang di inputkan sudah sesuai?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, simpan',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("categories.store") }}',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            beforeSend: function () {
                                Swal.fire({
                                    title: 'Menyimpan...',
                                    allowOutsideClick: false,
                                    didOpen: () => Swal.showLoading(),
                                });
                            },
                            success: function (res) {
                                if (res.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: res.message,
                                        timer: 1500,
                                        showConfirmButton: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Gagal', res.message, 'error');
                                }
                            },
                            error: function (xhr) {
                                let message = 'Terjadi kesalahan';

                                if (
                                    xhr.responseJSON &&
                                    xhr.responseJSON.message
                                ) {
                                    message = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message,
                                });
                            },
                        });
                    }
                });
            });

            function formatDecimal(value) {
                if (value === null || value === undefined || value === '') {
                    return '';
                }
                return parseFloat(value).toString();
            }

            $(document).on('click', '.edit-item-btn', function () {
                $('#edit_id').val($(this).data('id'));
                $('#edit_name').val($(this).data('name'));
                $('#edit_description').val($(this).data('description'));
                $('#edit_patok_taksiran').val(
                    formatDecimal($(this).data('patok')),
                );
                $('#edit_plafon_pinjaman').val(
                    formatDecimal($(this).data('plafon')),
                );
                $('#editCategory').modal('show');
            });

            $('#editCategoryForm').on('submit', function (e) {
                e.preventDefault();

                let id = $('#edit_id').val();
                let formData = new FormData(this);

                let url = '{{ route("categories.update", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin ingin melakukan perubahan?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, simpan',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            beforeSend: function () {
                                Swal.fire({
                                    title: 'Menyimpan perubahan...',
                                    allowOutsideClick: false,
                                    didOpen: () => Swal.showLoading(),
                                });
                            },
                            success: function (res) {
                                if (res.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: res.message,
                                        timer: 1500,
                                        showConfirmButton: false,
                                    }).then(() => location.reload());
                                } else {
                                    Swal.fire('Gagal', res.message, 'error');
                                }
                            },
                            error: function (xhr) {
                                Swal.fire(
                                    'Error',
                                    'Terjadi kesalahan pada server',
                                    'error',
                                );
                            },
                        });
                    }
                });
            });

            $(document).on('click', '.remove-item-btn', function () {
                let id = $(this).data('id');

                let url = '{{ route("categories.destroy", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                            },
                            beforeSend: function () {
                                Swal.fire({
                                    title: 'Menghapus data...',
                                    allowOutsideClick: false,
                                    didOpen: () => Swal.showLoading(),
                                });
                            },
                            success: function (res) {
                                if (res.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: res.message,
                                        timer: 1500,
                                        showConfirmButton: false,
                                    }).then(() => location.reload());
                                } else {
                                    Swal.fire('Gagal', res.message, 'error');
                                }
                            },
                            error: function () {
                                Swal.fire(
                                    'Error',
                                    'Terjadi kesalahan pada server',
                                    'error',
                                );
                            },
                        });
                    }
                });
            });
        });
    </script>
@endpush
