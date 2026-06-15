@extends("template.index")

@section("title")
    Gapala | Pengaturan Tarif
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
                        <h4 class="mb-sm-0">Pengaturan Tarif</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Pengaturan Tarif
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
                            class="card-header align-items-center d-flex bg-success-subtle"
                        >
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-error-warning-line"></i>
                                Pengaturan Denda & Perpanjangan
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Denda Keterlambatan Pelunasan
                                                (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="5"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase denda yang dikenakan
                                                ketika pembayaran terlambat dari
                                                tanggal jatuh tempo.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Denda Keterlambatan Perpanjangan
                                                (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="3"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase denda yang dikenakan
                                                ketika perpanjangan terlambat
                                                dari tanggal jatuh tempo (selama
                                                masih masa tenggang)
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Pembayaran Pinjaman Minimum
                                                Perpanjangan (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="10"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase minimum dari total
                                                pinjaman + bunga yang harus
                                                dibayar untuk melakukan
                                                perpanjangan
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Masa Tenggang Perpanjangan Max
                                                (Hari)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="14"
                                                />
                                                <span class="input-group-text">
                                                    Hari
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Jumlah hari setelah jatuh tempo
                                                dimana customer masih bisa
                                                melakukan perpanjangan atau
                                                pelunasan dengan denda tambahan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
                {{--
                    <div class="col-lg-6">
                    <div class="card">
                    <div class="card-header align-items-center d-flex bg-success-subtle">
                    <h4 class="card-title mb-0 flex-grow-1"><i class="ri-loop-right-line"></i> Pengaturan Perpanjangan</h4>
                    <div class="flex-shrink-0">
                    </div>
                    </div><!-- end card header -->
                    <div class="card-body">
                    <div class="live-preview">
                    <div class="row gy-4">
                    
                    <div class="col-xxl-12 col-md-6">
                    <div>
                    <label for="valueInput" class="form-label">Pembayaran Minimum Perpanjangan (%)</label>
                    <div class="input-group">
                    <input type="text" class="form-control" value="10">
                    <span class="input-group-text">%</span>
                    </div>
                    <div id="passwordHelpBlock" class="form-text">
                    Persentase minimum dari total pinjaman + bunga yang harus dibayar untuk melakukan perpanjangan
                    </div>
                    </div>
                    </div>
                    </div>
                    <!--end row-->
                    </div>
                    </div>
                    </div>
                    </div>
                --}}
                {{--
                    <div class="col-lg-6">
                    <div class="card">
                    <div class="card-header align-items-center d-flex bg-warning-subtle">
                    <h4 class="card-title mb-0 flex-grow-1"><i class="ri-hand-coin-line"></i> Pengaturan Batas Pinjaman</h4>
                    <div class="flex-shrink-0">
                    </div>
                    </div><!-- end card header -->
                    <div class="card-body">
                    <div class="live-preview">
                    <div class="row gy-4">
                    
                    <div class="col-xxl-12 col-md-6">
                    <div>
                    <label for="valueInput" class="form-label">Persentase Maksimal Pinjaman (%)</label>
                    <div class="input-group">
                    <input type="text" class="form-control" value="95">
                    <span class="input-group-text">%</span>
                    </div>
                    <div id="passwordHelpBlock" class="form-text">
                    Persentase maksimal dari nilai aktual barang yang dapat dipinjamkan
                    </div>
                    </div>
                    </div>
                    </div>
                    <!--end row-->
                    </div>
                    </div>
                    </div>
                    </div>
                --}}
                <div class="col-lg-12">
                    <div class="card">
                        <div
                            class="card-header align-items-center d-flex bg-secondary-subtle"
                        >
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-user-follow-line"></i>
                                Pengaturan Batas Approval
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-xxl-3 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Batas Auto Approval (Rp)
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    Rp
                                                </span>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="95"
                                                />
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Nominal maksimal yang dapat
                                                disetujui otomatis tanpa perlu
                                                approval manual
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Batas Approval Supervisor (Rp)
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    Rp
                                                </span>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="10.000.000"
                                                />
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Nominal maksimal yang dapat
                                                disetujui oleh supervisor
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Batas Approval Admin (Rp)
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    Rp
                                                </span>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="100.000.000"
                                                />
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Nominal maksimal yang dapat
                                                disetujui oleh admin
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div
                                            class="alert alert-info alert-dismissible alert-additional fade show"
                                            role="alert"
                                        >
                                            <div class="alert-content">
                                                <div class="d-flex">
                                                    <div
                                                        class="flex-shrink-0 me-3"
                                                    >
                                                        <i
                                                            class="ri-error-warning-line fs-16 align-middle"
                                                        ></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5
                                                            class="alert-heading"
                                                        >
                                                            Informasi Pengaturan
                                                            Approval:
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="alert-body">
                                                <ul>
                                                    <li class="fs-16">
                                                        Transaksi di bawah batas
                                                        auto approval akan
                                                        disetujui otomatis
                                                    </li>
                                                    <li class="fs-16">
                                                        Transaksi antara auto
                                                        approval dan supervisor
                                                        limit memerlukan
                                                        approval supervisor
                                                    </li>
                                                    <li class="fs-16">
                                                        Transaksi antara
                                                        supervisor dan admin
                                                        limit memerlukan
                                                        approval admin
                                                    </li>
                                                    <li class="fs-16">
                                                        Transaksi di atas admin
                                                        limit memerlukan
                                                        approval director
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div
                            class="card-header align-items-center d-flex bg-warning-subtle"
                        >
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-hand-coin-line"></i>
                                Pengaturan Tarif Bunga Emas & Perhiasan
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 7 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="0.8"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 15 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="1.5"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 30 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="3"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 120
                                                hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="5"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div
                            class="card-header align-items-center d-flex bg-info-subtle"
                        >
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-hand-coin-line"></i>
                                Pengaturan Tarif Bunga Elektronik
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 7 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="1.5"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 15 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="3"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Bunga Perpanjangan (%) - 30 hari
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="6"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    {{--
                                        <div class="col-xxl-6 col-md-6">
                                        <div>
                                        <label for="valueInput" class="form-label">Bunga Perpanjangan (%) - 120 hari</label>
                                        <div class="input-group">
                                        <input type="text" class="form-control" value="5">
                                        <span class="input-group-text">%</span>
                                        </div>
                                        </div>
                                        </div>
                                    --}}
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div
                            class="card-header align-items-center d-flex bg-success-subtle"
                        >
                            <h4 class="card-title mb-0 flex-grow-1">
                                <i class="ri-hand-coin-line"></i>
                                Pengaturan Biaya
                            </h4>
                            <div class="flex-shrink-0"></div>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Biaya Lelang (%)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="20"
                                                />
                                                <span class="input-group-text">
                                                    %
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase biaya lelang dari
                                                harga taksiran barang jaminan
                                                yang hendak dilelang
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Biaya Cetak Ulang SBG (Rp)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="0"
                                                />
                                                <span class="input-group-text">
                                                    Rp
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase biaya administrasi
                                                dari jumlah pinjaman yang
                                                dikenakan pada setiap transaksi
                                                gadai
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div>
                                            <label
                                                for="valueInput"
                                                class="form-label"
                                            >
                                                Biaya Jasa Titipan Barang (Rp)
                                            </label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="0"
                                                />
                                                <span class="input-group-text">
                                                    Rp
                                                </span>
                                            </div>
                                            <div
                                                id="passwordHelpBlock"
                                                class="form-text"
                                            >
                                                Persentase biaya administrasi
                                                dari jumlah pinjaman yang
                                                dikenakan pada setiap transaksi
                                                gadai
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center p-3 rounded-3">
                    <button class="btn btn-primary">
                        <i class="ri-save-line"></i>
                        Simpan Perubahan
                    </button>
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
