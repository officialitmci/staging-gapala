@extends("template.index")

@section("title")
    Gapala | Detail Pendapatan Cabang Rungkut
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
                        <h4 class="mb-sm-0">Detail Pendapatan Cabang {{ $branch->name }}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Lelang</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Pendapatan Cabang Rungkut
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->



            <!-- Pendapatan Rungkut -->
            <div class="row g-2">
                <div class="col-md-6 alert alert-secondary alert-dismissible alert-additional fade show">
                    <div class="">
                        <div class="alert-content">
                            <h5 class="card-title mb-0">Pendapatan Cabang {{ $branch->name }}</h5>
                        </div>
                        <div class="alert-body">
                            <p class="text-center fs-36 fw-semibold">Rp {{ number_format($branch->balance_auction_branch, 0, ",", ".") }},-</p>
                            <p class="text-center">Pendapatan lelang yang sudah dikirim ke cabang {{ $branch->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 alert alert-primary alert-dismissible alert-additional fade show">
                    <div class="">
                        <div class="alert-content">
                            <h5 class="card-title mb-0">Pendapatan di Kantor Pusat</h5>
                        </div>
                        <div class="alert-body">
                            <p class="text-center fs-36 fw-semibold">Rp {{ number_format($totalPendapatanLelangUnrealized, 0, ",", ".") }},-</p>
                            <p class="text-center">Pendapatan lelang cabang Rungkut yang masih ada di kantor pusat</p>
                        </div>
                        @role('Superadmin|Supervisor')
                            <div class="row mb-3">
                                <div class="col-md-12 d-flex justify-content-center">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#setorModal">
                                        Setor Uang
                                    </button>
                                </div>
                            </div>
                        @endrole
                    </div>
                </div>
            </div>

            <!-- Modal Setor Uang -->
            <div class="modal fade" id="setorModal" tabindex="-1" aria-labelledby="setorModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="setorModalLabel">Masukkan Nominal Uang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ route('setor.pendapatan', $branch->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal Uang</label>
                                    <input type="number" class="form-control" id="nominal" name="amount" placeholder="Masukkan nominal uang" required>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Setor</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Barang Cabang Rungkut -->
            <div class="row mt-3">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Barang Lelang Cabang Rungkut</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Status Lelang</th>
                                        <th>Harga Terakhir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Mobil Toyota</td>
                                        <td><span class="badge bg-warning">Dalam Lelang</span></td>
                                        <td>Rp 150.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                    <tr>
                                        <td>Sepeda Motor Yamaha</td>
                                        <td><span class="badge bg-success">Terjual</span></td>
                                        <td>Rp 40.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                    <tr>
                                        <td>Smartphone Samsung</td>
                                        <td><span class="badge bg-primary">Ditebus</span></td>
                                        <td>Rp 5.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                    <tr>
                                        <td>Smartphone Samsung</td>
                                        <td><span class="badge bg-primary">Ditebus</span></td>
                                        <td>Rp 5.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                    <tr>
                                        <td>Smartphone Samsung</td>
                                        <td><span class="badge bg-primary">Ditebus</span></td>
                                        <td>Rp 5.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                    <tr>
                                        <td>Smartphone Samsung</td>
                                        <td><span class="badge bg-primary">Ditebus</span></td>
                                        <td>Rp 5.000.000,-</td>
                                        <td><button class="btn btn-info btn-sm">Lihat</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Riwayat Pengiriman Uang dari Pusat ke Cabang Rungkut</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nominal Pengiriman</th>
                                        <th>Status Pengiriman</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>01/01/2026</td>
                                        <td>Rp 50.000.000,-</td>
                                        <td><span class="badge bg-success">Diterima</span></td>
                                    </tr>
                                    <tr>
                                        <td>15/01/2026</td>
                                        <td>Rp 30.000.000,-</td>
                                        <td><span class="badge bg-warning">Proses</span></td>
                                    </tr>
                                    <tr>
                                        <td>28/02/2026</td>
                                        <td>Rp 70.000.000,-</td>
                                        <td><span class="badge bg-success">Diterima</span></td>
                                    </tr>
                                    <tr>
                                        <td>28/02/2026</td>
                                        <td>Rp 70.000.000,-</td>
                                        <td><span class="badge bg-success">Diterima</span></td>
                                    </tr>
                                    <tr>
                                        <td>28/02/2026</td>
                                        <td>Rp 70.000.000,-</td>
                                        <td><span class="badge bg-success">Diterima</span></td>
                                    </tr>
                                    <tr>
                                        <td>28/02/2026</td>
                                        <td>Rp 70.000.000,-</td>
                                        <td><span class="badge bg-danger">Ditolak</span></td>
                                    </tr>
                                    <tr>
                                        <td>28/02/2026</td>
                                        <td>Rp 70.000.000,-</td>
                                        <td><span class="badge bg-success">Diterima</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- end container-fluid -->
    </div>
@endsection

@push("script")
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>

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
