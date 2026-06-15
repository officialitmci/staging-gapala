@extends("template.index")

@section("title")
    Gapala | Transaksi Gadai Berhasil
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Transaksi Gadai</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Sukses</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <h5 class="mb-2">
                                    Transaksi berhasil disimpan
                                </h5>
                                <p class="text-muted mb-4">Nomor transaksi:</p>
                                <h3 class="mb-4">{{ $number }}</h3>
                                <div
                                    class="d-flex justify-content-center gap-2 flex-wrap"
                                >
                                    <a
                                        href="{{ route("transaksi.create") }}"
                                        class="btn btn-primary"
                                    >
                                        Buat Transaksi Baru
                                    </a>
                                    <a
                                        href="{{ route("transaction.show", ["transactionNumber" => str_replace("/", "-", $number)]) }}"
                                        class="btn btn-outline-secondary"
                                    >
                                        Lihat Detail Transaksi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
