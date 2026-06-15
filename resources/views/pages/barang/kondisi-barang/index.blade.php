@extends("template.index")

@section("title")
    Gapala | Kondisi Barang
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
                                    Kondisi Barang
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
                            <h5 class="card-title mb-0">Kondisi Barang</h5>
                            <a href="#" class="btn btn-primary">
                                <i class="ri-add-line"></i>
                                Tambah Kondisi
                            </a>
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
                                        <th>Kategori Barang</th>
                                        <th>Kondisi Barang</th>
                                        <th>pengurangan Nilai Pinjaman (%)</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>01</td>
                                        <td>Joseph Parker</td>
                                        <td>Alexis Clarke</td>
                                        <td>Joseph Parker</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>02</td>
                                        <td>Diana Kohler</td>
                                        <td>Admin</td>
                                        <td>Mary Rucker</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>03</td>
                                        <td>Tonya Noble</td>
                                        <td>Admin</td>
                                        <td>Tonya Noble</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>04</td>
                                        <td>Joseph Parker</td>
                                        <td>Alexis Clarke</td>
                                        <td>Joseph Parker</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>05</td>
                                        <td>Donald Palmer</td>
                                        <td>Admin</td>
                                        <td>Donald Palmer</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>06</td>
                                        <td>Mary Rucker</td>
                                        <td>Jennifer Carter</td>
                                        <td>Mary Rucker</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>07</td>
                                        <td>James Morris</td>
                                        <td>Admin</td>
                                        <td>James Morris</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
                                        <td>08</td>
                                        <td>Nathan Cole</td>
                                        <td>Nancy Martino</td>
                                        <td>Nathan Cole</td>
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
                                                            href="#!"
                                                            class="dropdown-item"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-2 text-muted"
                                                            ></i>
                                                            View
                                                        </a>
                                                    </li>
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
