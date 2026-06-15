@extends("template.index")

@section("title")
    Gapala | Pengaturan Bunga & Admin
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
                                        Pengaturan Bunga Admin
                                    </a>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">
                                Biaya Admin
                            </h4>
                            <div class="">
                                <button class="btn btn-primary">
                                    <i class="ri-add-line"></i>
                                    Tambah Biaya Admin
                                </button>
                            </div>
                        </div>
                        <!-- end card header -->

                        <div class="card-body">
                            <div class="live-preview">
                                <div class="table-responsive">
                                    <table
                                        class="table align-middle table-nowrap mb-0"
                                    >
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Nilai</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        01
                                                    </a>
                                                </th>
                                                <td>Free</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        02
                                                    </a>
                                                </th>
                                                <td>10%</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        03
                                                    </a>
                                                </th>
                                                <td>15%</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>20%</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- end card-body -->
                    </div>
                    <!-- end card -->
                </div>
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Bunga</h4>
                            <div class="flex-shrink-0">
                                <button class="btn btn-primary">
                                    <i class="ri-add-line"></i>
                                    Tambah Bunga
                                </button>
                            </div>
                        </div>
                        <!-- end card header -->

                        <div class="card-body">
                            <div class="live-preview">
                                <div class="table-responsive">
                                    <table
                                        class="table align-middle table-nowrap mb-0"
                                    >
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Nilai</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        01
                                                    </a>
                                                </th>
                                                <td>$2,300</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        02
                                                    </a>
                                                </th>
                                                <td>$5,500</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        03
                                                    </a>
                                                </th>
                                                <td>$2,420</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>$7,452</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- end card-body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">
                                Pengaturan Tarif Bunga Perpanjangan
                            </h4>
                            <div class="flex-shrink-0">
                                <button class="btn btn-primary">
                                    <i class="ri-add-line"></i>
                                    Tambah Tarif Bunga
                                </button>
                            </div>
                        </div>
                        <!-- end card header -->

                        <div class="card-body">
                            <div class="live-preview">
                                <div class="table-responsive">
                                    <table
                                        class="table align-middle table-nowrap mb-0"
                                    >
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Kategori</th>
                                                <th scope="col">
                                                    Bunga Perpanjangan (%) - 7
                                                    hari
                                                </th>
                                                <th scope="col">
                                                    Bunga Perpanjangan (%) - 14
                                                    hari
                                                </th>
                                                <th scope="col">
                                                    Bunga Perpanjangan (%) - 30
                                                    hari
                                                </th>
                                                <th scope="col">
                                                    Bunga Perpanjangan (%) - 120
                                                    hari
                                                </th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        01
                                                    </a>
                                                </th>
                                                <td>Emas</td>
                                                <td>0,8%</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>???</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        02
                                                    </a>
                                                </th>
                                                <td>Handphone</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        03
                                                    </a>
                                                </th>
                                                <td>Laptop</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>Elektronik</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>Motor</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>Mobil</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    <a
                                                        href="#"
                                                        class="fw-medium"
                                                    >
                                                        04
                                                    </a>
                                                </th>
                                                <td>Sepeda</td>
                                                <td>1,5%</td>
                                                <td>3%</td>
                                                <td>6%</td>
                                                <td>NULL</td>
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
                                                                    class="dropdown-item edit-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item remove-item-btn"
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- end card-body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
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
