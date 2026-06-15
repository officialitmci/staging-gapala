@extends("template.index")

@section("title")
    Gapala | Pendapatan Lelang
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
                        <h4 class="mb-sm-0">Pendapatan Lelang</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Lelang</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Pendapatan Lelang
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-cash-stack fs-24"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 text-white">Total Pendapatan</h6>
                                    <h4 class="mb-0 text-white">Rp {{ number_format($itemAuctionTotal, 0, ",", ".") }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-shop fs-24"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 text-white">Jumlah Cabang</h6>
                                    <h4 class="mb-0 text-white">{{ $branches->count() }} Cabang</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-box-seam fs-24"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 text-white">Total Barang Lelang</h6>
                                    <h4 class="mb-0 text-white">{{ $itemAuctions->count() }} Item</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-graph-up-arrow fs-24"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 text-white">Total Uang Kelebihan</h6>
                                    <h4 class="mb-0 text-white">Rp {{ number_format($amountKelebihanTotal, 0, ",", ".") }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pendapatan per Cabang -->
            <div class="row my-4">
                <div class="col-12">
                    <h5 class="mb-3">Pendapatan per Cabang</h5>
                </div>

                @forelse ($branches as $branch)
                    @php
                        $branchRevenue = $branch->itemAuctions->sum('total_pelunasan');
                        $percentage = $itemAuctionTotal > 0 ? ($branchRevenue / $itemAuctionTotal) * 100 : 0;
                    @endphp

                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <a href="/lelang/pendapatan-lelang/detail/{{ $branch->id }}" class="text-decoration-none">
                            <div class="card card-hover-effect h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="card-title mb-1">{{ $branch->name }}</h6>
                                            <p class="text-muted mb-0 small">{{ $branch->itemAuctions->count() }} barang terjual</p>
                                        </div>
                                        <div class="avatar-xs bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="ri-building-4-line text-white"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <h4 class="mb-0">Rp {{ number_format($branchRevenue, 0, ",", ".") }}</h4>
                                        <div class="progress mt-2" style="height: 6px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <p class="text-muted small mt-1">{{ number_format($percentage, 1) }}% dari total pendapatan</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Belum ada data cabang.
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Daftar Barang -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Barang Lelang</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Status Lelang</th>
                                        <th>Harga Terjual</th>
                                        <th>Pendapatan</th>
                                        {{-- <th>Aksi</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($itemAuctions as $itemAuction)
                                    @php
                                        $amountKelebihan = $itemAuction->auctionProfit->amount_kelebihan ?? 0;
                                        $amountKerugian = $itemAuction->auctionProfit->amount_kerugian ?? 0;
                                    @endphp
                                        <tr>
                                            <td>{{ $itemAuction->item_name }}</td>
                                            <td>
                                                @php
                                                    $status = $itemAuction->status;

                                                    $badgeClass = match($status) {
                                                        'draft', 'siap_lelang' => 'bg-secondary',
                                                        'ditebus', 'terjual' => 'bg-success',
                                                        'batal' => 'bg-danger',
                                                        default => 'bg-secondary'
                                                    };

                                                    $statusText = match($status) {
                                                        'siap_lelang' => 'Siap Lelang',
                                                        default => ucfirst($status)
                                                    };
                                                @endphp

                                                <span class="badge {{ $badgeClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                            <td>Rp {{ number_format($itemAuction->harga_terjual, 0, ",", ".") }},-</td>
                                            <td>
                                                @if ($amountKelebihan != 0)
                                                    <span class="text-success fw-bold">
                                                        Rp {{ number_format($amountKelebihan, 0, ",", ".") }}
                                                    </span>
                                                @elseif ($amountKerugian != 0)
                                                    <span class="text-danger fw-bold">
                                                        Rp {{ number_format($amountKerugian, 0, ",", ".") }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            {{-- <td><a href="/lelang/pendapatan-lelang/detail" class="btn btn-info btn-sm">Lihat</a></td> --}}
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end container-fluid -->
        </div>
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
