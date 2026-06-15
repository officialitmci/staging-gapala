@extends('template.index')

@section('title')
    Gapala | Cek Nilai Taksiran
@endsection

@push('css')
<!--datatable css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
@endpush

@section('main')
<div class="page-content">
    <div class="container-fluid">

        {{-- PAGE TITLE --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Cek Nilai Taksiran</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Transaksi Gadai</li>
                            <li class="breadcrumb-item active">Cek Nilai Taksiran</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card">

                    {{-- HEADER --}}
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">
                            <i class="ri-error-warning-line"></i> Form Nilai Taksiran
                        </h4>
                        <div class="flex-shrink-0">
                            <div class="form-check form-switch form-switch-md">
                                <label class="form-label text-muted">Tampilkan Perhitungan</label>
                                <input type="checkbox" class="form-check-input" id="toggleCalculation">
                            </div>
                        </div>
                    </div>

                    {{-- BODY --}}
                    <div class="card-body">
                        <form class="row gy-4" method="POST" action="{{ route('taksiran.filter') }}">
                            @csrf

                            {{-- KIRI --}}
                            <div class="col-lg-6">

                                {{-- KATEGORI --}}
                                <div class="col-lg-12">
                                    <label class="form-label">Kategori Barang</label>
                                    <select name="category_id" class="form-select mb-3" onchange="this.form.submit()">
                                        <option disabled selected>Pilih Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ strtoupper($category->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- ================= NON EMAS ================= --}}
                                @if(!$isGold)

                                    {{-- BRAND --}}
                                    <div class="col-lg-12">
                                        <label class="form-label">Merk / Brand</label>
                                        <select name="brand_id" class="form-select mb-3"
                                            onchange="this.form.submit()"
                                            {{ $brands->isEmpty() ? 'disabled' : '' }}>
                                            <option disabled selected>Pilih Merk</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                                    {{ strtoupper($brand->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- ITEM --}}
                                    <div class="col-lg-12">
                                        <label class="form-label">Nama Barang (Tipe)</label>
                                        <select name="item_id" class="form-select mb-3"
                                            onchange="this.form.submit()"
                                            {{ $items->isEmpty() ? 'disabled' : '' }}>
                                            <option disabled selected>Pilih Barang</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- HPS --}}
                                    <div class="col-xxl-12 mb-3">
                                    <label class="form-label">Harga Pasaran Setempat (HPS)</label>

                                    <div class="form-control bg-light
                                        {{ !$hps ? 'text-muted fst-italic' : '' }}">

                                        @if ($hps)
                                            @if (round($hpsAfterGrade) != round($hps))
                                                <span class="text-muted text-decoration-line-through">
                                                    Rp {{ number_format($hps, 0, ',', '.') }}
                                                </span>
                                                <span class="mx-2">→</span>
                                                <span class="fw-bold">
                                                    Rp {{ number_format($hpsAfterGrade, 0, ',', '.') }}
                                                </span>
                                            @else
                                                Rp {{ number_format($hps, 0, ',', '.') }}
                                            @endif
                                        @else
                                            0
                                        @endif
                                    </div>
                                </div>
                                @endif
                                {{-- ================= END NON EMAS ================= --}}

                                {{-- ================= EMAS ================= --}}
                                @if($isGold)

                                    <div class="col-xxl-12 mb-3">
                                        <label class="form-label">Berat Emas (gram)</label>
                                        <input type="number" step="0.01" name="berat_emas"
                                            class="form-control"
                                            value="{{ request('berat_emas') }}"
                                            onchange="this.form.submit()">
                                    </div>

                                    <div class="col-xxl-12 mb-3">
                                        <label class="form-label">Kadar Karat</label>
                                        <select name="carat_type" class="form-select" onchange="this.form.submit()">
                                            <option disabled selected>Pilih Karat</option>
                                            @foreach($goldCarats as $gold)
                                                <option value="{{ $gold->carat_type }}"
                                                    {{ request('carat_type') == $gold->carat_type ? 'selected' : '' }}>
                                                    {{ $gold->carat_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xxl-12 mb-3">
                                        <label class="form-label">Harga Emas / Gram</label>
                                        <input type="text" class="form-control bg-light" disabled
                                            value="{{ $goldPrice ? 'Rp '.number_format($goldPrice,0,',','.') : '' }}">
                                    </div>

                                @endif
                                {{-- ================= END EMAS ================= --}}

                                {{-- NILAI TAKSIRAN --}}
                                <div class="col-xxl-12 mb-3">
                                    <label class="form-label">Nilai Taksiran</label>
                                    <input type="text" class="form-control" disabled
                                        value="{{ $nilaiTaksiran ? 'Rp '.number_format($nilaiTaksiran,0,',','.') : '' }}">
                                </div>

                                {{-- MAKS PINJAMAN --}}
                                <div class="col-xxl-12 mb-3">
                                    <label class="form-label">Maksimal Pinjaman</label>
                                    <input type="text" class="form-control" disabled
                                        value="{{ $maksimalPinjaman ? 'Rp '.number_format($maksimalPinjaman,0,',','.') : '' }}">
                                </div>

                                @if($isGold && $nilaiTaksiran)
                                    <div id="calculation-wrapper" class="col-xxl-12 mt-3 text-muted d-none">
                                        <h5 class="text-muted">Penjelasan Perhitungan :</h5>
                                        <ul class="mb-2">
                                            <li>
                                                Harga Emas / Gram:
                                                <strong>Rp {{ number_format($goldPrice,0,',','.') }}</strong>
                                            </li>
                                            <li>
                                                Kadar Karat:
                                                <strong>{{ $selectedCarat }}</strong>
                                            </li>
                                            <li>
                                                Formula Nilai Taksiran:
                                                <strong>
                                                    Harga emas sesuai karat × Berat emas
                                                </strong>
                                            </li>
                                            <li>
                                                Nilai Taksiran:
                                                <strong>
                                                    Rp {{ number_format($goldPrice,0,',','.') }}
                                                    × {{ $beratEmas }} gram
                                                    = Rp {{ number_format($nilaiTaksiran,0,',','.') }}
                                                </strong>
                                            </li>
                                            <li>
                                                Maksimal Pinjaman:
                                                <strong>
                                                    Rp {{ number_format($nilaiTaksiran,0,',','.') }}
                                                    × {{ rtrim(rtrim($selectedCategory->plafon_pinjaman_max_percentage,'0'),'.') }}%
                                                    = Rp {{ number_format($maksimalPinjaman,0,',','.') }}
                                                </strong>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                                @if(!$isGold && $nilaiTaksiran)
                                    <div id="calculation-wrapper" class="col-xxl-12 mt-3 text-muted d-none">
                                        <h5>Penjelasan Perhitungan</h5>
                                        <ul>
                                            <li>
                                                Harga Pasaran Setempat (HPS):
                                                <strong>Rp {{ number_format($hps,0,',','.') }}</strong>
                                            </li>

                                            @if(isset($grade))
                                            <li>
                                                Penyesuaian Grade ({{ $grade->name }}):
                                                <strong>
                                                    {{ rtrim(rtrim($grade->hps_percentage,'0'),'.') }}%
                                                    → Rp {{ number_format($hpsAfterGrade,0,',','.') }}
                                                </strong>
                                            </li>
                                            @endif

                                            <li>
                                                Nilai Taksiran:
                                                <strong>
                                                    Rp {{ number_format($hpsAfterGrade,0,',','.') }}
                                                    x {{ rtrim(rtrim($selectedCategory->patok_taksiran_max_percentage,'0'),'.') }}%
                                                    = Rp {{ number_format($nilaiTaksiran,0,',','.') }}
                                                </strong>
                                            </li>

                                            <li>
                                                Maksimal Pinjaman:
                                                <strong>
                                                    Rp {{ number_format($nilaiTaksiran,0,',','.') }}
                                                    × {{ rtrim(rtrim($selectedCategory->plafon_pinjaman_max_percentage,'0'),'.') }}%
                                                    = Rp {{ number_format($maksimalPinjaman,0,',','.') }}
                                                </strong>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            {{-- KANAN (GRADE – NON EMAS SAJA) --}}
                            @if(!$isGold)
                            <div class="col-lg-6">
                                @foreach ($grades as $g)
                                    <div
                                        class="grade-card border border-2 border-primary mb-3 rounded-4 p-3 cursor-pointer
                                        {{ (isset($grade) && $grade->id == $g->id) ? '' : 'border-opacity-25' }}"
                                        onclick="selectGrade(this)"
                                    >
                                        <input
                                            type="radio"
                                            name="grade"
                                            value="{{ $g->name }}"
                                            class="d-none grade-radio"
                                            {{ (isset($grade) && $grade->id == $g->id) ? 'checked' : '' }}
                                        >

                                        <strong>GRADE {{ $g->name }}</strong>
                                        <div class="mt-2">{!! $g->description !!}</div>
                                    </div>
                                @endforeach
                            </div>
                            @else
                            <div class="col-lg-6">
                                @if($goldDateOutdated)
                                        <div class="alert alert-warning border-start border-4 border-warning rounded-4">
                                            <h5 class="mb-2">
                                                <i class="ri-alert-line me-1"></i>
                                                Harga Emas Belum Diperbarui
                                            </h5>

                                            <p class="mb-1">
                                                Harga emas terakhir diperbarui pada:
                                                <strong>{{ \Carbon\Carbon::parse($goldDate)->format('d M Y') }}</strong>
                                            </p>

                                            <small class="text-muted">
                                                Silakan update harga emas agar perhitungan lebih akurat.
                                            </small>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection


@push('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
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

    <script>

        function selectGrade(card) {
            const radio = card.querySelector('.grade-radio');

            if (!radio.checked) {
                radio.checked = true;
                radio.form.submit();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('toggleCalculation');
            const calculation = document.getElementById('calculation-wrapper');

            if (!toggle || !calculation) return;

            const isCalculationVisible = localStorage.getItem('showCalculation');

            if (isCalculationVisible === 'true') {
                toggle.checked = true;
                calculation.classList.remove('d-none');
            }

            toggle.addEventListener('change', function () {
                if (this.checked) {
                    calculation.classList.remove('d-none');
                    localStorage.setItem('showCalculation', 'true');
                } else {
                    calculation.classList.add('d-none');
                    localStorage.setItem('showCalculation', 'false');
                }
            });
        });
    </script>
@endpush
