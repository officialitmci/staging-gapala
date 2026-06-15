@extends("template.index")

@section("title")
    Gapala | Kantor Cabang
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
                        <h4 class="mb-sm-0">Pengaturan</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Kantor Cabang
                                    </a>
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
                            <h5 class="card-title mb-0">
                                Daftar Kantor Cabang
                            </h5>
                            <button
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#addCabang"
                            >
                                <i class="ri-add-line"></i>
                                Tambah Kantor Cabang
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
                                        <th>Nama Cabang</th>
                                        <th>Alamat</th>
                                        <th>Kota</th>
                                        <th>No Telepon</th>
                                        <th>Kepala Cabang</th>
                                        <th>Status</th>
                                        <th>Saldo</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($branches as $index => $branch)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a
                                                    class="fw-semibold"
                                                    href="{{ route("branches.show", $branch->id) }}"
                                                >
                                                    {{ $branch->name }}
                                                </a>
                                            </td>
                                            <td>{{ $branch->address }}</td>
                                            <td>
                                                {{ $branch->location->name ?? "N/A" }}
                                            </td>
                                            <td>
                                                {{ $branch->phone ?? "N/A" }}
                                            </td>
                                            <td>
                                                {{ $branch->headBranch->name ?? "Belum Ditentukan" }}
                                            </td>
                                            <td>
                                                @if ($branch->status === "open")
                                                    <span
                                                        class="badge bg-success"
                                                    >
                                                        Buka
                                                    </span>
                                                @elseif ($branch->status === "close")
                                                    <span
                                                        class="badge bg-danger"
                                                    >
                                                        Tutup
                                                    </span>
                                                @else
                                                    <span>
                                                        {{ $branch->status }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                Rp
                                                {{ number_format($branch->balance, 0, ",", ".") }}
                                            </td>
                                            <td>
                                                <div
                                                    class="dropdown d-inline-block"
                                                >
                                                    <button
                                                        class="btn btn-soft-secondary btn-sm dropdown"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false"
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
                                                                href="{{ route("branches.show", $branch->id) }}"
                                                                class="dropdown-item"
                                                            >
                                                                <i
                                                                    class="ri-eye-fill align-bottom me-2 text-muted"
                                                                ></i>
                                                                View
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <button
                                                                class="dropdown-item edit-item-btn"
                                                                data-id="{{ $branch->id }}"
                                                                data-name="{{ $branch->name }}"
                                                                data-address="{{ $branch->address }}"
                                                                data-location_id="{{ $branch->location_id }}"
                                                                data-latitude="{{ $branch->latitude }}"
                                                                data-longitude="{{ $branch->longitude }}"
                                                                data-phone="{{ $branch->phone }}"
                                                                data-head_branch_id="{{ $branch->head_branch_id }}"
                                                            >
                                                                <i
                                                                    class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                ></i>
                                                                Edit
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button
                                                                class="dropdown-item remove-item-btn"
                                                                data-id="{{ $branch->id }}"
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
                        id="addCabang"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                        style="display: none"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Tambah Kantor Cabang
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form id="addBranchForm" class="row">
                                        @csrf

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Nama Cabang
                                            </label>
                                            <input
                                                type="text"
                                                name="name"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Alamat
                                            </label>
                                            <input
                                                type="text"
                                                name="address"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Kota
                                            </label>
                                            <select
                                                name="location_id"
                                                class="form-select"
                                                required
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Kota
                                                </option>
                                                @foreach ($locations as $location)
                                                    <option
                                                        value="{{ $location->id }}"
                                                    >
                                                        {{ $location->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Latitude
                                            </label>
                                            <input
                                                type="text"
                                                name="latitude"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Longitude
                                            </label>
                                            <input
                                                type="text"
                                                name="longitude"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                No Telepon
                                            </label>
                                            <input
                                                type="text"
                                                name="phone"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Kepala Cabang
                                            </label>
                                            <select
                                                name="head_branch_id"
                                                class="form-select"
                                            >
                                                <option value="">
                                                    Pilih Kepala Cabang
                                                </option>
                                                @foreach ($headBranches as $user)
                                                    <option
                                                        value="{{ $user->id }}"
                                                    >
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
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
                        id="editCabang"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                        style="display: none"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Edit Kantor Cabang
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form id="editBranchForm" class="row">
                                        @csrf
                                        @method("PUT")
                                        {{-- spoofing method untuk Laravel --}}

                                        {{-- hidden id --}}
                                        <input
                                            type="hidden"
                                            name="id"
                                            id="edit_id"
                                        />

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Nama Cabang
                                            </label>
                                            <input
                                                type="text"
                                                name="name"
                                                id="edit_name"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Alamat
                                            </label>
                                            <input
                                                type="text"
                                                name="address"
                                                id="edit_address"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Kota
                                            </label>
                                            <select
                                                name="location_id"
                                                id="edit_location_id"
                                                class="form-select"
                                                required
                                            >
                                                <option value="" disabled>
                                                    Pilih Kota
                                                </option>
                                                @foreach ($locations as $location)
                                                    <option
                                                        value="{{ $location->id }}"
                                                    >
                                                        {{ $location->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Latitude
                                            </label>
                                            <input
                                                type="text"
                                                name="latitude"
                                                id="edit_latitude"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label class="form-label">
                                                Longitude
                                            </label>
                                            <input
                                                type="text"
                                                name="longitude"
                                                id="edit_longitude"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                No Telepon
                                            </label>
                                            <input
                                                type="text"
                                                name="phone"
                                                id="edit_phone"
                                                class="form-control"
                                                required
                                            />
                                        </div>

                                        <div class="mb-3 col-12">
                                            <label class="form-label">
                                                Kepala Cabang
                                            </label>
                                            <select
                                                name="head_branch_id"
                                                id="edit_head_branch_id"
                                                class="form-select"
                                            >
                                                <option value="">
                                                    Pilih Kepala Cabang
                                                </option>
                                                @foreach ($headBranches as $user)
                                                    <option
                                                        value="{{ $user->id }}"
                                                    >
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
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
            </div>
        </div>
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
            $('#addBranchForm').on('submit', function (e) {
                e.preventDefault();

                let form = $(this);

                Swal.fire({
                    title: 'Apakah data sudah benar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, simpan',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("branches.store") }}',
                            type: 'POST',
                            data: form.serialize(),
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
                                    }).then(() => location.reload());
                                } else {
                                    Swal.fire('Gagal', res.message, 'error');
                                }
                            },
                            error: function (xhr) {
                                console.error('XHR ERROR FULL:', xhr);

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error ' + xhr.status,
                                    html: `
                                    <pre style="text-align:left; font-size:12px">
                        ${xhr.responseText}
                                    </pre>
                                `,
                                });
                            },
                        });
                    }
                });
            });

            $('.edit-item-btn').on('click', function (e) {
                e.preventDefault();

                const btn = $(this);

                $('#edit_id').val(btn.data('id'));
                $('#edit_name').val(btn.data('name'));
                $('#edit_address').val(btn.data('address'));
                $('#edit_location_id').val(btn.data('location_id'));
                $('#edit_latitude').val(btn.data('latitude'));
                $('#edit_longitude').val(btn.data('longitude'));
                $('#edit_phone').val(btn.data('phone'));
                $('#edit_head_branch_id').val(btn.data('head_branch_id'));

                $('#editCabang').modal('show');
            });

            $('#editBranchForm').on('submit', function (e) {
                e.preventDefault();

                let form = $(this);
                let id = $('#edit_id').val();

                let url = '{{ route("branches.update", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin ingin merubah data?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, simpan',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: form.serialize(),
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
                                console.error('XHR ERROR FULL:', xhr);

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error ' + xhr.status,
                                    html: `
                                    <pre style="text-align:left; font-size:12px">
                            ${xhr.responseText}
                                    </pre>
                                `,
                                });
                            },
                        });
                    }
                });
            });

            $(document).on('click', '.remove-item-btn', function (e) {
                e.preventDefault();

                let id = $(this)
                    .closest('tr')
                    .find('.edit-item-btn')
                    .data('id');
                let url = '{{ route("branches.destroy", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#74788d',
                    confirmButtonText: 'Ya, hapus!',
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
                                    title: 'Menghapus...',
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
        });
    </script>
@endpush
