@extends("template.index")

@section("title")
    Gapala | Cek Nilai Taksiran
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
                        <h4 class="mb-sm-0">Cek Nilai Taksiran</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Cek Nilai Taksiran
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
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-error-warning-line"></i>
                                Form Nilai Taksiran
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-lg-6">
                                        <div class="col-lg-12">
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Kategori Barang
                                            </label>
                                            <select
                                                class="form-select mb-3"
                                                aria-label="Default select example"
                                            >
                                                <option selected disabled>
                                                    Pilih Kategori
                                                </option>
                                                <option value="1">
                                                    Kendaraan
                                                </option>
                                                <option value="2">
                                                    Elektronik
                                                </option>
                                                <option value="3">
                                                    Perhiasan
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Nama Barang
                                            </label>
                                            <select
                                                class="form-select mb-3"
                                                aria-label="Default select example"
                                            >
                                                <option selected disabled>
                                                    Pilih Barang
                                                </option>
                                                <option value="1">
                                                    Laptop
                                                </option>
                                                <option value="2">
                                                    Handphone
                                                </option>
                                                <option value="3">Mobil</option>
                                                <option value="4">Motor</option>
                                                <option value="5">Emas</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Merk Barang
                                            </label>
                                            <select
                                                class="form-select mb-3"
                                                aria-label="Default select example"
                                            >
                                                <option selected disabled>
                                                    Pilih Merk
                                                </option>
                                                <option value="1">
                                                    Laptop
                                                </option>
                                                <option value="2">
                                                    Handphone
                                                </option>
                                                <option value="3">Mobil</option>
                                                <option value="4">Motor</option>
                                                <option value="5">Emas</option>
                                            </select>
                                        </div>
                                        <div class="col-xxl-12 col-md-6">
                                            <div>
                                                <label
                                                    for="valueInput"
                                                    class="form-label"
                                                >
                                                    Nilai Taksiran
                                                </label>
                                                <div class="input-group">
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        disabled
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-12 col-md-6">
                                            <div>
                                                <label
                                                    for="valueInput"
                                                    class="form-label"
                                                >
                                                    Maksimal Pinjaman
                                                </label>
                                                <div class="input-group">
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        disabled
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="col-xxl-12 col-md-6">
                                            <div class="mb-4">
                                                <label
                                                    for="valueInput"
                                                    class="form-label"
                                                >
                                                    <strong>
                                                        Kondisi Barang
                                                    </strong>
                                                </label>
                                                <div class="form-check mb-2">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="formCheck1"
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="formCheck1"
                                                    >
                                                        Rusak
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="formCheck1"
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="formCheck1"
                                                    >
                                                        Lecet (10%)
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="formCheck1"
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="formCheck1"
                                                    >
                                                        Lecet Halus (5-10%)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="d-flex justify-content-start p-3 rounded-3"
                                    >
                                        <button class="btn btn-primary">
                                            <i class="ri-save-line"></i>
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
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
