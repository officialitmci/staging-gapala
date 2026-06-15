@extends("template.index")

@section("title")
    Gapala | Role Permission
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
                                        Pengaturan
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Izin Akses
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
                        <div class="card-header">
                            <h5 class="card-title mb-0">Role: Super Admin</h5>
                        </div>
                        <div class="card-body">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Menu</th>
                                        <th scope="col">View</th>
                                        <th scope="col">Create</th>
                                        <th scope="col">Edit</th>
                                        <th scope="col">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-bottom">
                                        <th scope="row">Dashboard</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Transaksi Gadai</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Input Data Transaksi
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Cek Nilai Taksiran
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Approval Gadai
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            History Transaksi Gadai
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Customer</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Barang</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Barang Jaminan
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Kategori Barang
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Kondisi Barang
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Daftar Barang
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Lelang</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Daftar Lelang
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pendapatan Lelang
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Kantor Cabang</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Line Approval</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Manajemen Pengguna</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th scope="row">Pengaturan</th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan Tarif
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan Pengaturan Surat Bukti Gadai
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan Bunga Adm
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan HPS
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan Patok Taksiran
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <th>
                                            <span class="ms-4">-</span>
                                            Pengaturan Izin
                                        </th>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-switch form-switch-md"
                                                dir="ltr"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customSwitchsizelg"
                                                    checked=""
                                                />
                                            </div>
                                        </td>
                                    </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>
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
@endpush
