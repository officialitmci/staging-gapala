@extends("template.index")

@section("title")
    Gapala | Transaksi Jatuh Tempo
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
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Transaksi Jatuh Tempo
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
                            <h5 class="card-title mb-0">Transaksi Jatuh Tempo</h5>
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
                                        <th>Nama Nasabah</th>
                                        {{-- <th>Alamat</th> --}}
                                        <th>Barang Gadai</th>
                                        <th>Total Pinjaman</th>
                                        <th>Cabang</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($dataJatuhTempo as $items)
                                        @php
                                            $status = strtolower($items->status ?? '');

                                            $isMendekatiJatuhTempo = $status === 'aktif'
                                                && $items->jatuh_tempo
                                                && \Carbon\Carbon::parse($items->jatuh_tempo)->between(
                                                    \Carbon\Carbon::today(),
                                                    \Carbon\Carbon::today()->addDays(3)
                                                );

                                            $isJatuhTempo = in_array($status, ['jatuh tempo', 'jatuh_tempo']);
                                            $isTenggang = $status === 'tenggang';

                                            $address = $items->customer->addressDomisili ?? null;

                                            $pawnItem = $items->pawnItem;
                                            $namaBarang = '-';

                                            if ($pawnItem?->gold_item_id) {
                                                $namaBarang = $pawnItem->goldItem?->name ?? '-';
                                            } elseif ($pawnItem?->item_id) {
                                                $namaBarang = $pawnItem->item?->name ?? '-';
                                            } elseif ($pawnItem?->vehicle_item_id) {
                                                $namaBarang = $pawnItem->vehicleItem?->name ?? '-';
                                            }

                                            $tanggalJatuhTempo = $items->jatuh_tempo
                                                ? \Carbon\Carbon::parse($items->jatuh_tempo)->locale('id')->translatedFormat('j F Y')
                                                : '-';
                                        @endphp

                                        <tr>
                                            <td>
                                                <a href="{{ route('transaction.show', [
                                                    'sbg' => str_replace('/', '-', $items->no_sbg),
                                                    'customer_id' => $items->customer_id
                                                ]) }}" class="text-decoration-none fw-bold">
                                                    {{ $items->no_sbg ?? "-" }}
                                                </a>
                                            </td>

                                            <td>
                                                {{ $items->customer->name ?? "-" }}
                                                <div class="fs-12 text-muted">
                                                    CIF: {{ $items->customer->cif ?? "-" }}
                                                </div>
                                            </td>

                                            {{-- <td>
                                                @if ($address)
                                                    {{ $address->nomer_rumah ?? "" }},
                                                    {{ optional($address->village)->name ?? "" }},
                                                    {{ optional($address->subdistrict)->name ?? "" }},
                                                    {{ optional($address->city)->name ?? "" }},
                                                    {{ optional($address->province)->name ?? "" }}
                                                    {{ $address->postal_code ?? "" }}
                                                @else
                                                    -
                                                @endif
                                            </td> --}}

                                            <td>
                                                {{ $namaBarang }}
                                                <div class="fs-12 text-muted">
                                                    SN: {{ $items->pawnItem->serial_number ?? '-' }}
                                                </div>
                                            </td>

                                            <td>
                                                Rp {{ number_format($items->total_pinjaman ?? 0, 0, ",", ".") }}
                                                <div class="fs-12 text-muted">
                                                    Bunga: Rp {{ number_format($items->total_bunga ?? 0, 0, ",", ".") }}
                                                </div>
                                                <div class="fs-12 text-muted">
                                                    Denda: Rp {{ number_format($items->total_denda ?? 0, 0, ",", ".") }}
                                                </div>

                                            </td>

                                            <td>
                                                {{ $items->branch->name ?? "-" }}
                                            </td>

                                            <td>
                                                <span class="{{ $isTenggang ? 'text-danger fw-semibold' : '' }}">
                                                    {{ $tanggalJatuhTempo }}
                                                </span>

                                                <div class="fs-12 text-muted">
                                                    Tgl Penjualan:
                                                    {{ $items->tanggal_lelang ? \Carbon\Carbon::parse($items->tanggal_lelang)->locale('id')->translatedFormat('j F Y') : '-' }}
                                                </div>
                                            </td>

                                            <td>
                                                @if ($isMendekatiJatuhTempo)
                                                    <span class="badge bg-warning text-dark">
                                                        Mendekati Jatuh Tempo
                                                    </span>
                                                @elseif ($isJatuhTempo)
                                                    <span class="badge bg-danger">
                                                        Jatuh Tempo
                                                    </span>
                                                @elseif ($isTenggang)
                                                    <span class="badge bg-danger">
                                                        Masa Tenggang
                                                    </span>
                                                @else
                                                    <span class="badge bg-success">
                                                        {{ ucfirst($items->status ?? "-") }}
                                                    </span>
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
        integrity="sha256-/xUj+3OJU+3mJ4m0B3z1r6W7tPXikynS7ogEvDej/m4="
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
