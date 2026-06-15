@extends("template.index")

@section("title")
    Gapala | Detail Lelang
@endsection

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Detail Lelang</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('item-auctions.index') }}">Lelang</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('item-auctions.index') }}">Daftar Lelang</a>
                                </li>
                                <li class="breadcrumb-item active">Detail</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-checkbox-circle-line align-bottom me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Detail Barang Lelang</h5>
                                <div>
                                    @if($itemAuction->status === 'terjual')
                                        <a href="{{ route('lelang.daftar-lelang.print-receipt', $itemAuction->id) }}" target="_blank" class="btn btn-success">
                                            <i class="ri-printer-line align-bottom me-1"></i> Cetak bukti lelang
                                        </a>
                                    @endif

                                    @if($itemAuction->status === 'siap_lelang' || $itemAuction->status === 'dilelang')
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#prosesLelangModal">
                                            <i class="ri-hand-coin-line align-bottom me-1"></i> Proses Lelang
                                        </button>
                                    @endif

                                    <a href="{{ route('item-auctions.index') }}" class="btn btn-secondary">
                                        <i class="ri-arrow-left-line align-bottom me-1"></i> Kembali
                                    </a>

                                    @php
                                        $isHapusBuku = $itemAuction->loan?->status === 'hapus buku';
                                        $amountKerugian = $itemAuction->auctionProfit?->amount_kerugian ?? 0;

                                        $hideButtonPenghapusan = $isHapusBuku || $amountKerugian == 0;
                                    @endphp

                                    @if(!$hideButtonPenghapusan)
                                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal">
                                            <i class="ri-delete-bin-line align-bottom me-1"></i> Ajukan Penghapusan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Informasi Barang -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">Informasi Barang</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <th width="40%">No. SBG</th>
                                                            <td>{{ $itemAuction->loan->no_sbg ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Nama Barang</th>
                                                            <td>
                                                                @if($itemAuction->pawnItem)
                                                                    @if($itemAuction->pawnItem->item)
                                                                        {{ $itemAuction->pawnItem->item->name }}
                                                                    @elseif($itemAuction->pawnItem->goldItem)
                                                                        {{ $itemAuction->pawnItem->goldItem->name }}
                                                                    @elseif($itemAuction->pawnItem->vehicleItem)
                                                                        {{ $itemAuction->pawnItem->vehicleItem->name }}
                                                                    @else
                                                                        -
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Kategori</th>
                                                            <td>
                                                                @if($itemAuction->pawnItem)
                                                                    @if($itemAuction->pawnItem->item && $itemAuction->pawnItem->item->brand && $itemAuction->pawnItem->item->brand->category)
                                                                        {{ $itemAuction->pawnItem->item->brand->category->name }}
                                                                    @elseif($itemAuction->pawnItem->goldItem && $itemAuction->pawnItem->goldItem->category)
                                                                        {{ $itemAuction->pawnItem->goldItem->category->name }}
                                                                    @elseif($itemAuction->pawnItem->vehicleItem && $itemAuction->pawnItem->vehicleItem->category)
                                                                        {{ $itemAuction->pawnItem->vehicleItem->category->name }}
                                                                    @else
                                                                        -
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>
                                                                @if($itemAuction->pawnItem && $itemAuction->pawnItem->goldItem)
                                                                    Berat
                                                                @else
                                                                    Merek
                                                                @endif
                                                            </th>
                                                            <td>
                                                                @if($itemAuction->pawnItem)
                                                                    @if($itemAuction->pawnItem->goldItem)
                                                                        {{ $itemAuction->pawnItem && $itemAuction->pawnItem->weight
                                                                        ? number_format($itemAuction->pawnItem->weight / 100, 2, ',', '.')
                                                                        : '-' }} Gram
                                                                    @elseif($itemAuction->pawnItem->item && $itemAuction->pawnItem->item->brand)
                                                                        {{ $itemAuction->pawnItem->item->brand->name }}
                                                                    @elseif($itemAuction->pawnItem->vehicleItem && $itemAuction->pawnItem->vehicleItem->brand)
                                                                        {{ $itemAuction->pawnItem->vehicleItem->brand }} {{ $itemAuction->pawnItem->vehicleItem->name }}
                                                                    @else
                                                                        -
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Kondisi Barang</th>
                                                            <td>
                                                                @if($itemAuction->pawnItem)
                                                                    @if($itemAuction->pawnItem->goldItem)
                                                                        <span class="badge bg-info">
                                                                            Carat: {{ $itemAuction->pawnItem->carat_type ?? '-' }}
                                                                        </span>
                                                                    @elseif($itemAuction->pawnItem->grade)
                                                                        <span class="badge bg-info">
                                                                            {{ $itemAuction->pawnItem->grade->title }}
                                                                        </span>
                                                                    @elseif($itemAuction->pawnItem->vehicleItem)
                                                                            {{ $itemAuction->pawnItem->description ?? '-' }}
                                                                    @else
                                                                        -
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status Barang</th>
                                                            <td>
                                                                @if($itemAuction->pawnItem)
                                                                    @if($itemAuction->status === 'terjual')
                                                                        <span class="badge bg-success">Dijual</span>
                                                                    @elseif($itemAuction->status === 'ditebus')
                                                                        <span class="badge bg-primary">Dikembalikan</span>
                                                                    @elseif($itemAuction->status === 'dilelang')
                                                                        <span class="badge bg-warning">Dilelang</span>
                                                                    @else
                                                                        <span class="badge bg-secondary">{{ ucfirst($itemAuction->pawnItem->status) }}</span>
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informasi Lelang -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">Informasi Lelang</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <th width="40%">Nilai Taksiran</th>
                                                            <td class="text-primary fw-bold">
                                                                Rp {{ number_format($itemAuction->nilai_taksiran ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>HPS</th>
                                                            <td class="text-success fw-bold">
                                                                Rp {{ number_format($itemAuction->hps ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Harga Terjual</th>
                                                            <td>
                                                                @if($itemAuction->harga_terjual)
                                                                    <span class="badge bg-success">Rp {{ number_format($itemAuction->harga_terjual, 0, ',', '.') }}</span>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Tanggal Lelang</th>
                                                            <td>
                                                                {{ $itemAuction->tanggal_lelang ? $itemAuction->tanggal_lelang->format('d/m/Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status Lelang</th>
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
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <!-- Informasi Pinjaman -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">Informasi Pinjaman</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <th width="40%">Total Pelunasan</th>
                                                            <td class="text-danger fw-bold">
                                                                Rp {{ number_format($itemAuction->loan->total_pelunasan ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Pinjaman</th>
                                                            <td>
                                                                Rp {{ number_format($itemAuction->loan->total_pinjaman ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Bunga</th>
                                                            <td>
                                                                Rp {{ number_format($itemAuction->loan->total_bunga ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Denda Lelang</th>
                                                            <td>
                                                                Rp {{ number_format($itemAuction->loan->biaya_lelang ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Tanggal Pinjaman</th>
                                                            <td>
                                                                {{ $itemAuction->loan->tanggal_pinjaman ? $itemAuction->loan->tanggal_pinjaman->format('d/m/Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Jatuh Tempo</th>
                                                            <td>
                                                                {{ $itemAuction->loan->jatuh_tempo ? $itemAuction->loan->jatuh_tempo->format('d/m/Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status Pinjaman</th>
                                                            <td>
                                                                @php
                                                                    $loanStatus = $itemAuction->loan?->status;
                                                                    $loanStatusClass = $loanStatus === 'hapus buku' ? 'bg-danger' : 'bg-secondary';
                                                                @endphp

                                                                <span class="badge {{ $loanStatusClass }}">
                                                                    {{ ucfirst($loanStatus ?? '-') }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informasi Nasabah -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">Informasi Nasabah</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        @if($itemAuction->loan->customer)
                                                            <tr>
                                                                <th width="40%">Nama</th>
                                                                <td>{{ $itemAuction->loan->customer->name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>NIK</th>
                                                                <td>{{ $itemAuction->loan->customer->nik ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>No. Telepon</th>
                                                                <td>{{ $itemAuction->loan->customer->phone ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Alamat</th>
                                                                <td>{{ $itemAuction->loan->customer->address ?? '-' }}</td>
                                                            </tr>
                                                        @else
                                                            <tr>
                                                                <td colspan="2" class="text-center text-muted">
                                                                    Data nasabah tidak tersedia
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Penjualan (Hanya jika terjual) -->
                            @if($itemAuction->status === 'terjual')
                                <div class="row mt-3">
                                    <div class="col-lg-12">
                                        <div class="card border-success">
                                            <div class="card-header bg-success text-white">
                                                <h6 class="card-title mb-0">
                                                    <i class="ri-shopping-cart-2-line align-bottom me-2"></i>
                                                    Informasi Penjualan
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-4">
                                                        <div class="text-center p-3 bg-light rounded">
                                                            <h6 class="text-muted mb-2">Harga Terjual</h6>
                                                            <h4 class="text-success mb-0">
                                                                Rp {{ number_format($itemAuction->harga_terjual, 0, ',', '.') }}
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="text-center p-3 bg-light rounded">
                                                            <h6 class="text-muted mb-2">Keuntungan/Kerugian</h6>
                                                            @php
                                                                $profit = $itemAuction->harga_terjual - $itemAuction->loan->total_pinjaman;
                                                                $profitClass = $profit >= 0 ? 'text-success' : 'text-danger';
                                                            @endphp
                                                            <h4 class="{{ $profitClass }} mb-0">
                                                                Rp {{ number_format($profit, 0, ',', '.') }}
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="text-center p-3 bg-light rounded">
                                                            <h6 class="text-muted mb-2">Tanggal Terjual</h6>
                                                            <h5 class="mb-0">
                                                                {{ $itemAuction->sold_at ? $itemAuction->sold_at->format('d/m/Y H:i') : '-' }}
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted">Nama Pembeli/Pemenang Lelang</label>
                                                            <h5 class="mb-0">{{ $itemAuction->nama_pembeli ?? '-' }}</h5>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted">Metode Pembayaran</label>
                                                            <div>
                                                                @if($itemAuction->metode_pembayaran === 'cash')
                                                                    <span class="badge bg-info fs-6">
                                                                        <i class="ri-money-dollar-circle-line align-bottom me-1"></i> Cash
                                                                    </span>
                                                                @elseif($itemAuction->metode_pembayaran === 'transfer')
                                                                    <span class="badge bg-primary fs-6">
                                                                        <i class="ri-bank-card-line align-bottom me-1"></i> Transfer
                                                                    </span>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted">Status Barang</label>
                                                            <span class="badge bg-success fs-6">Dijual</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Informasi Penebusan (Hanya jika ditebus) -->
                            @if($itemAuction->status === 'ditebus')
                                <div class="row mt-3">
                                    <div class="col-lg-12">
                                        <div class="card border-primary">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="card-title mb-0">
                                                    <i class="ri-hand-coin-line align-bottom me-2"></i>
                                                    Informasi Penebusan
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="text-center p-3 bg-light rounded">
                                                            <h6 class="text-muted mb-2">Tanggal Ditebus</h6>
                                                            <h4 class="text-primary mb-0">
                                                                {{ $itemAuction->redeemed_at ? $itemAuction->redeemed_at->format('d/m/Y H:i') : '-' }}
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="text-center p-3 bg-light rounded">
                                                            <h6 class="text-muted mb-2">Total Pelunasan</h6>
                                                            <h4 class="text-danger mb-0">
                                                                Rp {{ number_format($itemAuction->loan->total_pelunasan ?? 0, 0, ',', '.') }}
                                                            </h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="alert alert-info">
                                                    <i class="ri-information-line align-bottom me-2"></i>
                                                    <strong>Informasi:</strong> Barang telah berhasil ditebus oleh pemilik asli dan telah dikembalikan.
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted">Status Barang</label>
                                                            <span class="badge bg-primary fs-6">Dikembalikan</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Informasi Cabang -->
                            <div class="row mt-3">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">Informasi Cabang</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <th width="20%">Nama Cabang</th>
                                                            <td>{{ $itemAuction->branch->name ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Kode Cabang</th>
                                                            <td>{{ $itemAuction->branch->code ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Alamat Cabang</th>
                                                            <td>{{ $itemAuction->branch->address ?? '-' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>

    <!-- Proses Lelang Modal -->
    <div class="modal fade" id="prosesLelangModal" tabindex="-1" aria-labelledby="prosesLelangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="prosesLelangModalLabel">Proses Lelang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('item-auctions.process', $itemAuction->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="alert alert-info">
                                    <i class="ri-information-line align-bottom me-2"></i>
                                    <strong>Informasi Barang:</strong>
                                    @if($itemAuction->pawnItem)
                                        @if($itemAuction->pawnItem->item)
                                            {{ $itemAuction->pawnItem->item->name }}
                                        @elseif($itemAuction->pawnItem->goldItem)
                                            {{ $itemAuction->pawnItem->goldItem->name }}
                                        @endif
                                    @endif
                                    <br>
                                    <strong>Total Pinjaman:</strong> Rp {{ number_format($itemAuction->total_pelunasan ?? 0, 0, ',', '.') }}
                                    <br>
                                    <strong>HPS:</strong> Rp {{ number_format($itemAuction->hps ?? 0, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-12">
                                <label class="form-label">Tipe Proses <span class="text-danger">*</span></label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipe_proses" id="tipeTerjual" value="terjual" required>
                                    <label class="form-check-label" for="tipeTerjual">
                                        Terjual
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipe_proses" id="tipeDitebus" value="ditebus">
                                    <label class="form-check-label" for="tipeDitebus">
                                        Ditebus oleh Pemilik
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-6">
                                <label for="tanggal_proses" class="form-label">Tanggal Proses <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_proses" name="tanggal_proses" required>
                            </div>
                        </div>

                        <!-- Form fields for Terjual -->
                        <div id="terjualFields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <label for="harga_terjual" class="form-label">Harga Terjual <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="harga_terjual" name="harga_terjual" placeholder="Masukkan harga terjual">
                                    <small class="text-muted">Minimal: Rp {{ number_format($itemAuction->total_pelunasan ?? 0, 0, ',', '.') }}</small>
                                </div>
                                <div class="col-lg-6">
                                    <label for="nama_pembeli" class="form-label">Nama Pembeli/Pemenang Lelang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_pembeli" name="nama_pembeli" placeholder="Masukkan nama pembeli">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metodeCash" value="cash">
                                        <label class="form-check-label" for="metodeCash">
                                            <i class="ri-money-dollar-circle-line align-bottom me-1"></i> Cash
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metodeTransfer" value="transfer">
                                        <label class="form-check-label" for="metodeTransfer">
                                            <i class="ri-bank-card-line align-bottom me-1"></i> Transfer
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Info for Ditebus -->
                        <div id="ditebusInfo" style="display: none;">
                            <div class="alert alert-warning">
                                <i class="ri-alert-line align-bottom me-2"></i>
                                Barang akan ditandai sebagai <strong>Ditebus</strong> dan dikembalikan kepada pemilik asli.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-check-line align-bottom me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $profit = ($itemAuction->harga_terjual ?? 0) - ($itemAuction->loan->total_pinjaman ?? 0);

        $biayaHapusBuku = abs($profit);

        $profitClass = $profit >= 0 ? 'text-success' : 'text-danger';
    @endphp

    <!-- Ajukan Penghapusan Modal -->
    <div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('item-auctions.request-delete-book', $itemAuction->id) }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="hapusModalLabel">
                            Ajukan Penghapusan Buku
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-warning mb-3">
                            <i class="ri-alert-line align-bottom me-2"></i>
                            Anda akan mengajukan penghapusan buku untuk barang lelang ini.
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Biaya Penghapusan</label>
                            <div class="p-3 bg-light rounded border">
                                <h4 class="{{ $profitClass }} mb-0">
                                    Rp {{ number_format($biayaHapusBuku, 0, ',', '.') }}
                                </h4>
                            </div>
                            <small class="text-muted">
                                Biaya diambil dari keuntungan/kerugian lelang.
                            </small>
                        </div>

                        <input type="hidden" name="biaya_hapus_buku" value="{{ $biayaHapusBuku }}">

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Keterangan <span class="text-danger">*</span>
                            </label>
                            <textarea
                                class="form-control"
                                id="description"
                                name="description"
                                rows="4"
                                required
                                placeholder="Masukkan alasan pengajuan penghapusan buku"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="ri-information-line align-bottom me-2"></i>
                            Pengajuan ini akan masuk ke proses approval sebelum penghapusan buku diproses.
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="ri-send-plane-line align-bottom me-1"></i>
                            Ajukan Penghapusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tipeTerjual = document.getElementById('tipeTerjual');
            const tipeDitebus = document.getElementById('tipeDitebus');
            const terjualFields = document.getElementById('terjualFields');
            const ditebusInfo = document.getElementById('ditebusInfo');
            const hargaTerjual = document.getElementById('harga_terjual');
            const namaPembeli = document.getElementById('nama_pembeli');
            const metodeCash = document.getElementById('metodeCash');
            const metodeTransfer = document.getElementById('metodeTransfer');

            function toggleFields() {
                if (tipeTerjual.checked) {
                    terjualFields.style.display = 'block';
                    ditebusInfo.style.display = 'none';
                    hargaTerjual.required = true;
                    namaPembeli.required = true;
                    metodeCash.required = true;
                    metodeTransfer.required = true;
                } else if (tipeDitebus.checked) {
                    terjualFields.style.display = 'none';
                    ditebusInfo.style.display = 'block';
                    hargaTerjual.required = false;
                    namaPembeli.required = false;
                    metodeCash.required = false;
                    metodeTransfer.required = false;
                }
            }

            tipeTerjual.addEventListener('change', toggleFields);
            tipeDitebus.addEventListener('change', toggleFields);

            // Set default date to today
            document.getElementById('tanggal_proses').valueAsDate = new Date();
        });
    </script>
@endsection
