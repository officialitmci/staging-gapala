@extends("template.index")

@section("title")
    Gapala | Manajemen Pengguna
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
                                        Manajemen Pengguna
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
                            <h5 class="card-title mb-0">Daftar Pengguna</h5>
                            <button
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#addUser"
                            >
                                <i class="ri-add-line"></i>
                                Tambah Pengguna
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
                                        <th>Nama Karyawan</th>
                                        <th>NIK</th>
                                        <th>Jabatan</th>
                                        <th>No. Telepon</th>
                                        <th>Email</th>
                                        <th>Cabang</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $user)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->nik ?? "-" }}</td>
                                            <td>
                                                @if ($user->roles->isNotEmpty())
                                                    @foreach ($user->roles as $role)
                                                        <span
                                                            class="badge bg-primary"
                                                        >
                                                            {{ $role->name }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                        No role
                                                @endif
                                            </td>
                                            <td>{{ $user->phone ?? "-" }}</td>
                                            <td>
                                                <a
                                                    href="mailto:{{ $user->email }}"
                                                >
                                                    {{ $user->email }}
                                                </a>
                                            </td>
                                            <td>
                                                {{ $user->branch->name ?? "N/A" }}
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
                                                            <button
                                                                class="dropdown-item reset-password-btn"
                                                                data-id="{{ $user->id }}"
                                                                data-name="{{ $user->name }}"
                                                            >
                                                                <i class="ri-key-2-fill align-bottom me-2 text-muted"></i>
                                                                Reset Password
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button
                                                                class="dropdown-item edit-item-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editUser"
                                                                data-id="{{ $user->id }}"
                                                                data-name="{{ $user->name }}"
                                                                data-nik="{{ $user->nik }}"
                                                                data-phone="{{ $user->phone }}"
                                                                data-email="{{ $user->email }}"
                                                                data-branch_id="{{ $user->branch_id }}"
                                                                data-roles="{{ json_encode($user->roles->pluck("name")) }}"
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
                                                                data-id="{{ $user->id }}"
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
                        id="addUser"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                        style="display: none"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Tambah Data Pengguna
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form id="formAddUser">
                                        @csrf
                                        <div class="row">
                                            <div class="mb-3 col-6">
                                                <label
                                                    for="name"
                                                    class="form-label"
                                                >
                                                    Nama Karyawan
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="name"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label
                                                    for="nik"
                                                    class="form-label"
                                                >
                                                    NIK
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="nik"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label
                                                    for="phone"
                                                    class="form-label"
                                                >
                                                    No. Telepon
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="phone"
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label
                                                    for="email"
                                                    class="form-label"
                                                >
                                                    Email
                                                </label>
                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="email"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-12">
                                                <label
                                                    for="roles"
                                                    class="form-label"
                                                >
                                                    Jabatan (Bisa pilih lebih
                                                    dari 1)
                                                </label>
                                                <select
                                                    class="form-control"
                                                    id="choices-multiple-roles"
                                                    name="roles[]"
                                                    data-choices
                                                    multiple
                                                >
                                                    @foreach ($roles as $role)
                                                        <option
                                                            value="{{ $role->name }}"
                                                        >
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label
                                                    for="branch_id"
                                                    class="form-label"
                                                >
                                                    Cabang
                                                </label>
                                                <select
                                                    class="form-select"
                                                    name="branch_id"
                                                    id="branch_id"
                                                    required
                                                >
                                                    <option
                                                        value=""
                                                        disabled
                                                        selected
                                                    >
                                                        Pilih Cabang
                                                    </option>
                                                    @foreach ($branches as $branch)
                                                        <option
                                                            value="{{ $branch->id }}"
                                                        >
                                                            {{ $branch->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                            >
                                                Tambah Pengguna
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
                        id="editUser"
                        class="modal fade"
                        tabindex="-1"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0">
                                <div class="modal-header p-3">
                                    <h4 class="card-title mb-0">
                                        Edit Data Pengguna
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>
                                <div class="modal-body">
                                    <form id="formEditUser">
                                        @csrf
                                        @method("PUT")
                                        <input
                                            type="hidden"
                                            id="edit_id"
                                            name="id"
                                        />
                                        <div class="row">
                                            <div class="mb-3 col-6">
                                                <label class="form-label">
                                                    Nama Karyawan
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="name"
                                                    id="edit_name"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">
                                                    NIK
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="nik"
                                                    id="edit_nik"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">
                                                    No. Telepon
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="phone"
                                                    id="edit_phone"
                                                />
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">
                                                    Email
                                                </label>
                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="email"
                                                    id="edit_email"
                                                    required
                                                />
                                            </div>
                                            <div class="mb-3 col-12">
                                                <label class="form-label">
                                                    Jabatan
                                                </label>
                                                <select
                                                    class="form-control"
                                                    id="edit_roles"
                                                    name="roles[]"
                                                    multiple
                                                >
                                                    @foreach ($roles as $role)
                                                        <option
                                                            value="{{ $role->name }}"
                                                        >
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Cabang
                                                </label>
                                                <select
                                                    class="form-select"
                                                    name="branch_id"
                                                    id="edit_branch_id"
                                                    required
                                                >
                                                    @foreach ($branches as $branch)
                                                        <option
                                                            value="{{ $branch->id }}"
                                                        >
                                                            {{ $branch->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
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
        $(document).on('submit', '#formAddUser', function (e) {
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
                        url: '{{ route("users.store") }}',
                        type: 'POST',
                        data: form.serialize(),
                        timeout: 30000,
                        beforeSend: function () {
                            console.log('Mengirim data...', form.serialize());
                            Swal.fire({
                                title: 'Menyimpan...',
                                allowOutsideClick: false,
                                didOpen: () => Swal.showLoading(),
                            });
                        },
                        success: function (res) {
                            console.log('Respon Sukses:', res);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false,
                            }).then(() => location.reload());
                        },
                        error: function (xhr, status, error) {
                            console.error('Status Error:', status);
                            console.error('Pesan Error:', error);
                            console.error('Response Server:', xhr.responseText);

                            let errorMsg =
                                'Terjadi kesalahan pada server (Timeout/500).';

                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                errorMsg = Object.values(errors)
                                    .flat()
                                    .join('<br>');
                            } else if (status === 'timeout') {
                                errorMsg =
                                    'Request memakan waktu terlalu lama (Timeout). Periksa koneksi database atau server.';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                html: errorMsg,
                            });
                        },
                    });
                }
            });
        });

        $(document).ready(function () {
            const editRoleEl = document.getElementById('edit_roles');
            let editChoicesRole;

            if (editRoleEl) {
                editChoicesRole = new Choices(editRoleEl, {
                    removeItemButton: true,
                    placeholderValue: 'Pilih Jabatan',
                });
            }

            $('.edit-item-btn').on('click', function () {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const nik = $(this).data('nik');
                const phone = $(this).data('phone');
                const email = $(this).data('email');
                const branch = $(this).data('branch_id');

                let rolesData = $(this).attr('data-roles');
                let rolesArray = [];

                try {
                    rolesArray = JSON.parse(rolesData);
                } catch (e) {
                    console.error('Gagal parse JSON roles:', e);
                }

                $('#edit_id').val(id);
                $('#edit_name').val(name);
                $('#edit_nik').val(nik);
                $('#edit_phone').val(phone);
                $('#edit_email').val(email);
                $('#edit_branch_id').val(branch);

                if (editChoicesRole) {
                    editChoicesRole.removeActiveItems();
                    editChoicesRole.setChoiceByValue(rolesArray);
                }
            });

            $(document).on('submit', '#formEditUser', function (e) {
                e.preventDefault();
                const id = $('#edit_id').val();
                const form = $(this);
                let url = '{{ route("users.update", ":id") }}'.replace(
                    ':id',
                    id,
                );

                Swal.fire({
                    title: 'Simpan perubahan?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Update',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: form.serialize(),
                            beforeSend: function () {
                                Swal.fire({
                                    title: 'Sedang memproses...',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                });
                            },
                            success: function (res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: res.message,
                                    timer: 1200,
                                    showConfirmButton: false,
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                let errorMsg =
                                    xhr.responseJSON?.message ||
                                    'Terjadi kesalahan.';
                                if (xhr.status === 422) {
                                    errorMsg = Object.values(
                                        xhr.responseJSON.errors,
                                    )
                                        .flat()
                                        .join('<br>');
                                }
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    html: errorMsg,
                                });
                            },
                        });
                    }
                });
            });
            $(document).on('click', '.remove-item-btn', function (e) {
                e.preventDefault();

                let id = $(this).data('id');
                let url = '{{ route("users.destroy", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#adb5bd',
                    confirmButtonText: 'Ya, Hapus!',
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
                                    title: 'Sedang Menghapus...',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                });
                            },
                            success: function (res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: res.message,
                                    timer: 1200,
                                    showConfirmButton: false,
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function (xhr) {
                                let errorMsg =
                                    xhr.responseJSON?.message ||
                                    'Terjadi kesalahan.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: errorMsg,
                                    confirmButtonColor: '#3085d6',
                                });
                            },
                        });
                    }
                });
            });
            $(document).on('click', '.reset-password-btn', function (e) {
                e.preventDefault();

                let id = $(this).data('id');
                let name = $(this).data('name');

                let url = '{{ route("users.reset-password", ":id") }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: 'Password user ' + name + ' akan direset',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#adb5bd',
                    confirmButtonText: 'Ya, Reset Password',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'PATCH',
                            data: {
                                _token: '{{ csrf_token() }}',
                            },
                            beforeSend: function () {
                                Swal.fire({
                                    title: 'Sedang mereset password...',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    },
                                });
                            },
                            success: function (res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: res.message,
                                    timer: 1500,
                                    showConfirmButton: false,
                                });
                            },
                            error: function (xhr) {
                                let errorMsg =
                                    xhr.responseJSON?.message ||
                                    'Terjadi kesalahan saat reset password.';

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: errorMsg,
                                    confirmButtonColor: '#3085d6',
                                });
                            },
                        });
                    }
                });
            });
        });
    </script>
@endpush
