@extends('template.index')

@section('title')
    Gapala | Cetak Surat Bukti Gadai
@endsection

@push('css')
    <style>
        .sbg-preview-frame {
            width: 100%;
            height: 820px;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            background: #fff;
        }

        .sbg-kv dt {
            color: #6c757d;
            font-weight: 600;
        }

        .sbg-kv dd {
            margin-bottom: 0.75rem;
        }
    </style>
@endpush

@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Cetak Surat Bukti Gadai</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Transaksi Gadai</a>
                                </li>
                                <li class="breadcrumb-item active">Cetak SBG</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <h5 class="mb-1">Ringkasan Transaksi</h5>
<a href="{{ route('transaction.show', ['sbg' => $loan->no_sbg]) }}" class="text-decoration-none text-primary">No. SBG: <span class="fw-semibold">{{ $loan->no_sbg }}</span></a>
                                </div>
                                <div class="text-end">
                                    <div class="badge bg-primary-subtle text-primary px-3 py-2">
                                        Sisa Kuota: {{ (int) $loan->quota_print_sbg }}
                                    </div>
                                </div>
                            </div>

                            @if ((int) $loan->quota_print_sbg <= 0)
                                <div class="alert alert-warning mt-3 mb-0">
                                    Kuota cetak SBG sudah habis. Silakan hubungi admin untuk penambahan kuota.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ((int) $loan->quota_print_sbg <= 0)
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-3">Top-Up Kuota Cetak</h5>
                                <div class="text-muted mb-3">
                                    Nominal top-up: <span class="fw-semibold">Rp 10.000</span> untuk menambah <span class="fw-semibold">1 kuota</span>.
                                </div>

                                <ul class="nav nav-pills nav-justified mb-3" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#topup-cash" type="button" role="tab">
                                            Cash
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#topup-transfer" type="button" role="tab">
                                            Transfer
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="topup-cash" role="tabpanel">
                                        <form method="POST" action="{{ route('transaksi.sbg.topup', ['no_sbg' => $loan->no_sbg]) }}">
                                            @csrf
                                            <input type="hidden" name="payment_method" value="cash" />

                                            <div class="alert alert-info mb-3">
                                                Cash akan langsung menambah kuota dan menambah saldo balance cabang.
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100">
                                                Bayar Cash Rp 10.000
                                            </button>
                                        </form>
                                    </div>

                                    <div class="tab-pane fade" id="topup-transfer" role="tabpanel">
                                        <form method="POST" action="{{ route('transaksi.sbg.topup', ['no_sbg' => $loan->no_sbg]) }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="payment_method" value="transfer" />

                                            <div class="mb-3">
                                                <label class="form-label">Bukti Transfer</label>
                                                <input class="form-control" type="file" name="transfer_book" accept="image/*" required />
                                                <div class="form-text">Format gambar, maksimal 5MB.</div>
                                            </div>

                                            <div class="alert alert-warning mb-3">
                                                Anda wajib mengunggah bukti transfer untuk dapat menambah kuota cetak SBG.
                                            </div>

                                            <button type="submit" class="btn btn-outline-primary w-100">
                                                Kirim Bukti Transfer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Detail Nasabah</h5>
                            <dl class="row sbg-kv mb-0">
                                <dt class="col-4">Nama</dt>
                                <dd class="col-8">{{ $loan->customer?->name }}</dd>

                                <dt class="col-4">NIK</dt>
                                <dd class="col-8">{{ $loan->customer?->nik }}</dd>

                                <dt class="col-4">No. HP</dt>
                                <dd class="col-8">{{ $loan->customer?->phone }}</dd>

                                <dt class="col-4">Alamat</dt>
                                <dd class="col-8">{{ $loan->customer?->addressKtp?->detail() }}</dd>
                            </dl>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Detail Pinjaman</h5>
                            <dl class="row sbg-kv mb-0">
                                <dt class="col-5">Petugas</dt>
                                <dd class="col-7">{{ auth()->user()?->name ?? '-' }}</dd>

                                <dt class="col-5">Cabang</dt>
                                <dd class="col-7">{{ $loan->branch?->code }} - {{ $loan->branch?->name }}</dd>

                                <dt class="col-5">Tanggal Kredit</dt>
                                <dd class="col-7">{{ \Carbon\Carbon::parse($loan->tanggal_pinjaman)->format('d/m/Y') }}</dd>

                                <dt class="col-5">Jatuh Tempo</dt>
                                <dd class="col-7">{{ \Carbon\Carbon::parse($loan->jatuh_tempo)->format('d/m/Y') }}</dd>

                                <dt class="col-5">Nominal Pinjaman</dt>
                                <dd class="col-7">Rp {{ number_format((int) $loan->total_pinjaman) }}</dd>

                                <dt class="col-5">Biaya Admin</dt>
                                <dd class="col-7">Rp {{ number_format((int) round((float) $loan->biaya_admin)) }}</dd>
                            </dl>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Barang Jaminan</h5>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Barang</th>
                                            <th class="text-end">Taksiran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $loan->pawnItem?->item?->brand?->category?->name ?? '-' }}
                                                </div>
                                                <div class="text-muted">
                                                    {{ $loan->pawnItem?->item?->brand?->name ?? '-' }}
                                                    {{ $loan->pawnItem?->item?->name ?? '' }}
                                                </div>
                                                @if ($loan->pawnItem?->description)
                                                    <div class="text-muted small">{{ $loan->pawnItem->description }}</div>
                                                @endif
                                            </td>
                                            <td class="text-end">Rp {{ number_format((int) $loan->nilai_taksiran) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Aksi</h5>
                            <div class="d-grid gap-2">
                                <a
                                    class="btn btn-primary @if ((int) $loan->quota_print_sbg <= 0) disabled @endif"
                                    href="{{ (int) $loan->quota_print_sbg <= 0 ? '#' : route('transaksi.sbg.print', ['no_sbg' => $loan->no_sbg]) }}"
                                    target="_blank"
                                    @if ((int) $loan->quota_print_sbg <= 0) aria-disabled="true" tabindex="-1" @endif
                                >
                                    Cetak (PDF)
                                </a>
                                <a
                                    class="btn btn-outline-primary @if ((int) $loan->quota_print_sbg <= 0) disabled @endif"
                                    href="{{ (int) $loan->quota_print_sbg <= 0 ? '#' : route('transaksi.sbg.download', ['no_sbg' => $loan->no_sbg]) }}"
                                    target="_blank"
                                    @if ((int) $loan->quota_print_sbg <= 0) aria-disabled="true" tabindex="-1" @endif
                                >
                                    Download PDF
                                </a>
                            </div>
                            <div class="text-muted small mt-2">
                                Cetak/Download akan mengurangi kuota cetak SBG.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="mb-0">Preview SBG</h5>
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('transaksi.sbg.preview', ['no_sbg' => $loan->no_sbg]) }}" target="_blank">
                                    Buka Preview
                                </a>
                            </div>
                            <iframe class="sbg-preview-frame" src="{{ route('transaksi.sbg.preview', ['no_sbg' => $loan->no_sbg]) }}#toolbar=0"></iframe>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Riwayat Cetak</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Petugas</th>
                                            <th>Nomer Cetak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sbgAudits as $idx => $audit)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($audit->printed_at)->format('d/m/Y H:i') }}</td>
                                                <td>{{ $audit->printerBy?->name ?? '-' }}</td>
                                                <td>{{ $audit->number }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Belum ada riwayat cetak.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Riwayat Top-Up Kuota</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Metode</th>
                                            <th>Petugas</th>
                                            <th class="text-end">Nominal</th>
                                            <th>Bukti</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse (($quotaTopups ?? collect()) as $topup)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($topup->created_at)->format('d/m/Y H:i') }}</td>
                                                <td class="text-capitalize">{{ $topup->payment_method }}</td>
                                                <td>{{ $topup->creator?->name ?? '-' }}</td>
                                                <td class="text-end">Rp {{ number_format((int) $topup->amount) }}</td>
                                                <td>
                                                    @php
                                                        $transferBook = $topup->transfer_book ?: $topup->proof_path;
                                                    @endphp
                                                    @if ($transferBook)
                                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transferBook) }}" target="_blank">Lihat</a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">Belum ada riwayat top-up.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
