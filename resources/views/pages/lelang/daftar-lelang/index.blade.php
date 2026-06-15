@extends("template.index")

@section("title")
    Gapala | Daftar Lelang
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
                                    <a href="javascript: void(0);">Lelang</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Daftar Lelang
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
                            <h5 class="card-title mb-0">Daftar Lelang</h5>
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
                                            No. SBG
                                        </th>
                                        <th>Barang Jaminan</th>
                                        <th>Keterangan</th>
                                        <th>Harga Taksiran</th>
                                        <th>Pinjaman</th>
                                        <th>Tanggal Lelang</th>
                                        <th>Status</th>
                                        {{-- <th>Aksi</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($itemAuctions as $itemAuction)
                                        <tr>
                                            <td><a class="fw-bold" href="{{ route('item-auctions.show', $itemAuction->id) }}">{{ $itemAuction->loan->no_sbg ?? '-' }}</a></td>
                                            <td>
                                                @if($itemAuction->pawnItem)
                                                    @if($itemAuction->pawnItem->item)
                                                        {{ $itemAuction->pawnItem->item->name }}
                                                    @elseif($itemAuction->pawnItem->goldItem)
                                                        {{ $itemAuction->pawnItem->goldItem->name }}
                                                    @elseif ($itemAuction->pawnItem->vehicleItem)
                                                        {{ $itemAuction->pawnItem->vehicleItem->brand }} {{ $itemAuction->pawnItem->vehicleItem->name }}
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($itemAuction->pawnItem)
                                                    @if($itemAuction->pawnItem->goldItem)
                                                        <small class="text-muted">
                                                            Carat : {{ $itemAuction->pawnItem->carat_type ?? '-' }}
                                                        </small>
                                                    @elseif($itemAuction->pawnItem->grade)
                                                        <small class="text-muted">
                                                            {{ $itemAuction->pawnItem->grade->title }}
                                                        </small>
                                                    @elseif($itemAuction->pawnItem->vehicleItem)
                                                        <small class="text-muted">
                                                            {{ $itemAuction->pawnItem->description ?? '-' }}
                                                        </small>
                                                    @else
                                                        -
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                {{ number_format($itemAuction->nilai_taksiran ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                {{ number_format($itemAuction->loan->total_pinjaman ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                {{ $itemAuction->tanggal_lelang ? $itemAuction->tanggal_lelang->format('d/m/Y') : '-' }}
                                            </td>
                                            <td>
                                                @if($itemAuction->status === 'siap_lelang')
                                                    <span class="badge bg-info">Siap Lelang</span>
                                                @elseif($itemAuction->status === 'terjual')
                                                    <span class="badge bg-success">Terjual</span>
                                                @elseif($itemAuction->status === 'ditebus')
                                                    <span class="badge bg-primary">Ditebus</span>
                                                @elseif($itemAuction->status === 'dilelang')
                                                    <span class="badge bg-warning">Dilelang</span>
                                                @elseif($itemAuction->status === 'batal')
                                                    <span class="badge bg-danger">Batal</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($itemAuction->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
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
