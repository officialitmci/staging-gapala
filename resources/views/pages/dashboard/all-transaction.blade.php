<div class="col-xl-8">
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Transaksi Aktif</h4>
            <div class="flex-shrink-0">
                @if(Auth::user()->hasAnyRole(['Admin', 'Supervisor', 'Superadmin']))
                    <form method="GET" action="{{ route('dashboard') }}" class="mb-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-auto">
                                <select name="branch_id" class="form-select">
                                    <option value="all">Semua Cabang</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Terapkan</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
        <!-- end card header -->

        <div class="card-body">
            <div>
                <table
                    id="scroll-horizontal"
                    class="table nowrap align-middle"
                    style="width: 100%"
                >
                    <thead class="text-muted table-light">
                        <tr>
                            <th scope="col">No. SBG</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Cabang</th>
                            <th scope="col">Barang Jaminan</th>
                            <th scope="col">Pinjaman</th>
                            <th scope="col">Tanggal Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataAktif as $items)
                            <tr>
                                <td class="fw-semibold">
                                    <a
                                        class="js-show-loading text-decoration-none"
                                        href="{{ route('transaction.show', [
                                            'sbg' => str_replace('/', '-', $items->no_sbg),
                                            'customer_id' => $items->customer_id
                                        ]) }}"
                                    >
                                        {{ $items->no_sbg }}
                                    </a>
                                </td>
                                <td>
                                    {{ $items->customer->name }}
                                    <div class="fs-12 text-muted">
                                        CIF: {{ $items->customer->cif }}
                                    </div>
                                </td>
                                <td>
                                    {{ $items->branch->name ?? '-' }}
                                    <div class="fs-12 text-muted">
                                        by: {{ $items->creator->name ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $pawnItem = $items->pawnItem;

                                        $namaBarang = '-';

                                        if ($pawnItem?->gold_item_id) {
                                            $namaBarang = $pawnItem->goldItem?->name ?? '-';
                                        } elseif ($pawnItem?->item_id) {
                                            $namaBarang = $pawnItem->item?->name ?? '-';
                                        } elseif ($pawnItem?->vehicle_item_id) {
                                            $namaBarang = $pawnItem->vehicleItem?->name ?? '-';
                                        }
                                    @endphp
                                    {{ $namaBarang }}
                                    <div class="fs-12 text-muted">
                                        SN: {{ $items->pawnItem->serial_number ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    {{ number_format($items->total_pinjaman, 2) }}
                                    <div class="fs-12 text-muted">
                                        Bunga: {{ number_format($items->total_bunga, 2) }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $status = strtolower($items->status ?? '');

                                        $tanggalJatuhTempo = $items->jatuh_tempo
                                            ? \Carbon\Carbon::parse($items->jatuh_tempo)->locale('id')->translatedFormat('j F Y')
                                            : '-';

                                        $isMendekatiJatuhTempo = false;
                                        $labelMendekatiJatuhTempo = '';

                                        if ($status === 'aktif' && $items->jatuh_tempo) {
                                            $jatuhTempo = \Carbon\Carbon::parse($items->jatuh_tempo)->startOfDay();
                                            $hariIni = \Carbon\Carbon::today();

                                            if ($jatuhTempo->gte($hariIni)) {
                                                $sisaHari = $hariIni->diffInDays($jatuhTempo);

                                                if ($sisaHari <= 3) {
                                                    $isMendekatiJatuhTempo = true;
                                                    $labelMendekatiJatuhTempo = $sisaHari === 0
                                                        ? 'Hari Ini Jatuh Tempo'
                                                        : 'H-' . $sisaHari . ' Jatuh Tempo';
                                                }
                                            }
                                        }
                                    @endphp

                                    <span class="{{ $status === 'tenggang' ? 'text-danger fw-bold' : '' }}">
                                        {{ $tanggalJatuhTempo }}
                                    </span>

                                    @if ($status === 'jatuh tempo')
                                        <span class="badge bg-danger ms-2">Jatuh Tempo</span>
                                    @elseif ($status === 'tenggang')
                                        <span class="badge bg-warning text-dark ms-2">Masa Tenggang</span>
                                    @elseif ($isMendekatiJatuhTempo)
                                        <span class="badge bg-warning text-dark ms-2">
                                            {{ $labelMendekatiJatuhTempo }}
                                        </span>
                                    @endif

                                    <div class="fs-12 text-muted">
                                        Tgl Penjualan:
                                        {{ $items->tanggal_lelang ? \Carbon\Carbon::parse($items->tanggal_lelang)->locale('id')->translatedFormat('j F Y') : '-' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <!-- end tbody -->
                </table>
                <!-- end table -->

            </div>
        </div>
    </div>
    <!-- .card-->
</div>
<!-- .col-->
