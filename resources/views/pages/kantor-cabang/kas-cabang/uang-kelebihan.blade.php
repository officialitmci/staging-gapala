@extends('template.index')

@section('title')
    Detail Uang Kelebihan Nasabah
@endsection

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.0/dist/sweetalert2.min.css" rel="stylesheet">
@endpush

@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">
                                <i class="ri-arrow-left-line me-1"></i>
                            </a>
                            Detail Uang Kelebihan Nasabah
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Total Uang Kelebihan -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase fw-medium text-muted mb-3">Total Uang Kelebihan</h5>
                            <h4 class="fs-22 fw-semibold text-dark">Rp. {{ number_format($dummyExcessCustomerFunds['total'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase fw-medium text-muted mb-3">Uang Kelebihan yang Bisa Digunakan</h5>
                            <h4 class="fs-22 fw-semibold text-success">Rp. {{ number_format($dummyExcessCustomerFunds['available'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase fw-medium text-muted mb-3">Uang Kelebihan yang Dibekukan</h5>
                            <h4 class="fs-22 fw-semibold text-danger">Rp. {{ number_format($dummyExcessCustomerFunds['frozen'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List Barang yang Terjual dari Lelang -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header -ml-px d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Daftar Barang yang Terjual dari Lelang</h5>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTarikUangKelebihan">
                                    <i class="ri-printer-line me-1"></i> Tarik Uang Kelebihan
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Nasabah</th>
                                            <th>No SBG</th>
                                            <th>Nama Barang</th>
                                            <th>Pinjaman</th>
                                            <th>Laku Terjual</th>
                                            <th>Uang Kelebihan</th>
                                            <th>Tanggal Terjual</th>
                                            <th>Sisa waktu</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($soldItems as $item)
                                            <tr>
                                                <td>{{ $item->itemAuction->loan->customer->name ?? '-' }}</td>
                                                <td>{{ $item->itemAuction->loan->no_sbg ?? '-' }}</td>
                                                <td>
                                                    {{
                                                        $item->itemAuction->pawnItem->item->name
                                                        ?? $item->itemAuction->pawnItem->goldItem->name
                                                        ?? $item->itemAuction->pawnItem->vehicleItem->name
                                                        ?? '-'
                                                    }}
                                                </td>
                                                <td>Rp. {{ number_format($item->itemAuction->total_pelunasan, 0, ',', '.') }}</td>
                                                <td>Rp. {{ number_format($item->itemAuction->harga_terjual, 0, ',', '.') }}</td>
                                                <td>Rp. {{ number_format($item->amount_kelebihan ?? 0, 0, ',', '.') }}</td>
                                                <td>{{ $item->itemAuction->sold_at->format('d M Y') }}</td>
                                                <td>{{ $item->sisa_waktu }} Hari</td>
                                                <td><span class="badge {{ $item->itemAuction->status === 'Bisa Digunakan' ? 'bg-success' : 'bg-danger' }}">{{ $item->itemAuction->status }}</span></td>
                                                <td>
                                                    @if ($item->itemAuction->auctionProfit->amount_kelebihan === 0)
                                                        <span class="text-muted">Tidak Ada Dana Lebih</span>
                                                    @elseif ($item->itemAuction->auctionProfit->status === 'frozen')
                                                        <button class="btn btn-success btn-sm"
                                                            onclick="showAlert(
                                                                {{ $item->itemAuction->auctionProfit->amount_kelebihan ?? 0 }},
                                                                {{ $item->itemAuction->auctionProfit->id }}
                                                            )">
                                                            Tarik Uang
                                                        </button>
                                                    @elseif ($item->itemAuction->auctionProfit->status === 'available')
                                                        <span class="text-muted">Dapat Digunakan</span>
                                                    @elseif ($item->itemAuction->auctionProfit->status === 'waiting')
                                                        <span class="text-muted">Menunggu Persetujuan</span>
                                                    @elseif ($item->itemAuction->auctionProfit->status === 'taken')
                                                        <span class="text-muted">Diberikan ke Nasabah</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div>

    {{-- Modal Tarik Uang Kelebihan --}}
    <div class="modal fade" id="modalTarikUangKelebihan" tabindex="-1" aria-labelledby="modalTarikUangKelebihanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('kas-cabang.alokasi-uang-kelebihan') }}" method="POST">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTarikUangKelebihanLabel">Tarik Uang Kelebihan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-warning alert-dismissible alert-additional">
                            <div class="alert-body">
                                Pastikan <strong>Uang kelebihan</strong> tidak digunakan untuk keperluan lain selain untuk <strong>kegiatan sosial</strong>.
                            </div>
                        </div>

                        <input type="hidden" name="branch_id" id="branchId" value="{{ $branch->id ?? '' }}">

                        <div>
                            <label for="amountKelebihan" class="form-label">Jumlah Uang Kelebihan</label>
                            <input
                                type="text"
                                class="form-control @error('amount') is-invalid @enderror"
                                id="amountKelebihan"
                                name="amount"
                                value="{{ old('amount') }}"
                                placeholder="Masukkan jumlah uang"
                                required
                            >

                            @error('amount')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mt-3">
                            <label for="notes" class="form-label">Alasan Penggunaan</label>
                            <textarea
                                class="form-control @error('notes') is-invalid @enderror"
                                id="notes"
                                name="notes"
                                rows="3"
                                placeholder="Masukkan alasan penggunaan uang kelebihan"
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Tarik Uang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK'
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    </script>
@endif
@endsection

@push('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.0/dist/sweetalert2.min.js"></script>
<script>
    function showAlert(amountKelebihan, auctionProfitId) {
        Swal.fire({
            title: 'Peringatan!',
            html: 'Pastikan nasabah membawa Surat Bukti Gadai <strong>SBG</strong> dan tanpa pengenal sebagai syarat penerimaan dana kelebihan.<br><strong>Apakah anda yakin ingin melanjutkan penarikan dana Rp. ' + amountKelebihan.toLocaleString() + '?</strong>',
            icon: 'warning',
            confirmButtonText: 'Ok',
            cancelButtonText: 'Batal',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/penarikan-kelebihan/' + auctionProfitId,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function (response) {
                        Swal.fire({
                            title: 'Success',
                            text: response.message,
                            icon: 'success',
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (error) {
                        Swal.fire('Error', error.responseJSON.message, 'error');
                    }
                });
            }
        });
    }
</script>

@endpush
