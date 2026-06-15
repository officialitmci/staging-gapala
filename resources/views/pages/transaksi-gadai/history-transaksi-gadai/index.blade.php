@extends("template.index")

@section("title")
    Gapala | Riwayat Transaksi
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
                                    Riwayat Transaksi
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
                            <h5 class="card-title mb-0">Riwayat Transaksi</h5>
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
                                        <th>No. CIF</th>
                                        <th>Nama Nasabah</th>
                                        <th>Alamat</th>
                                        <th>Total Pinjaman</th>
                                        <th>Cabang</th>
                                        <th>Tenor</th>
                                        <th>Status</th>
                                        <th>Persetujuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $transaction)
                                        <tr>
                                            <td>
                                                {{ $transaction->loan->no_sbg ?? "-" }}
                                            </td>
                                            <td>
                                                {{ $transaction->customer->cif ?? "-" }}
                                            </td>
                                            <td>
                                                {{ $transaction->customer->name ?? "-" }}
                                            </td>
                                            <td>
                                                @php
                                                    $address = $transaction->customer->addressDomisili ?? null;
                                                @endphp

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
                                            </td>
                                            <td>
                                                Rp
                                                {{ number_format($transaction->loan->total_pelunasan ?? 0, 0, ",", ".") }}
                                            </td>
                                            <td>
                                                {{ $transaction->branch->name ?? "-" }}
                                            </td>
                                            <td>
                                                {{ $transaction->loan->loan_period_days ?? "-" }}
                                                Hari
                                            </td>
                                            <td>
                                                {{ $transaction->status_pinjaman ?? "-" }}
                                            </td>
                                            <td>
                                                {{ $transaction->pinjamanApproval->status ?? "Belum Ada" }}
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
