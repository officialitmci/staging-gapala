@extends('template.index')

@section('title')
    Dashboard
@endsection

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #247bff, #164fa5);
    }
    .divider {
        width: 80px;
        height: 3px;
        background: rgba(255,255,255,.4);
        margin: 0 auto;
    }
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
@endpush

@section('main')
<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col">

                <div class="h-100">
                    <div class="row mb-3 pb-1">
                        <div class="col-12">
                            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                <div class="flex-grow-1">
                                    <h4 class="fs-16 mb-1">Good Morning, {{ Auth::user()->name }}!</h4>
                                    <p class="text-muted mb-0">
                                        @hasanyrole('Superadmin|Supervisor')
                                            GAPALA Kantor Pusat
                                        @else
                                            GAPALA Cabang {{ Auth::user()->branch->name ?? '-' }}
                                        @endhasanyrole
                                    </p>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <form action="javascript:void(0);">
                                        <div class="row g-3 mb-0 align-items-center">
                                            <div class="col-sm-auto">
                                                <div class="input-group">
                                                    <input type="text" class="form-control border-0 dash-filter-picker shadow" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="01 Jan 2022 to 31 Jan 2022">
                                                    <div class="input-group-text bg-primary border-primary text-white">
                                                        <i class="ri-calendar-2-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-auto">
                                                @unlessrole('Superadmin|Supervisor')

                                                    @php
                                                        $branch = Auth::user()->branch;
                                                    @endphp

                                                    @if($branch && $branch->status === 'open')
                                                        <button type="button"
                                                            class="btn btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target=".exampleModalFullscreen">
                                                            <i class="ri-close-circle-line align-middle me-1"></i>
                                                            Tutup Cabang
                                                        </button>

                                                    @elseif($branch && $branch->status === 'close')
                                                        <button type="button"
                                                            class="btn btn-secondary"
                                                            disabled>
                                                            <i class="ri-door-lock-line me-1"></i>
                                                            Kasir Sedang Tutup
                                                        </button>
                                                    @endif

                                                @endunlessrole

                                            </div>
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                            </div><!-- end card header -->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->

                    <div class="row">
                        @hasanyrole('Superadmin|Supervisor')

                            <div class="col-xl-3 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <p class="text-uppercase fw-medium text-muted mb-0">
                                                    Kas Utama
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <h4 class="fs-22 fw-semibold">
                                                Rp.
                                                <span class="counter-value"
                                                    data-target="{{ $userBranchData->kas_cabang ?? 0 }}">
                                                    0
                                                </span>
                                            </h4>
                                            <a href="{{ route('detail-kas') }}" class="text-decoration-underline">
                                                Lihat Detail Kas
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @foreach ($branches as $branch)
                                <div class="col-xl-3 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <p class="text-uppercase fw-medium text-muted mb-0">
                                                        Kas Cabang {{ $branch->name }}
                                                        @if($branch->status === 'close')
                                                            <i class="ri-lock-2-fill text-danger ms-1" title="Kasir Sedang Tutup"></i>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <h4 class="fs-22 fw-semibold">
                                                    Rp.
                                                    <span class="counter-value"
                                                        data-target="{{ $branch->balance }}">
                                                        0
                                                    </span>
                                                </h4>

                                                <button type="button"
                                                        class="btn btn-link text-decoration-underline p-0 btnTopup"
                                                        data-branch-id="{{ $branch->id }}"
                                                        data-branch-name="{{ $branch->name }}"
                                                        data-branch-status="{{ $branch->status }}">
                                                    Topup
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endhasanyrole

                        @unlessrole('Superadmin|Supervisor')

                            <div class="col-xl-3 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body">
                                        <p class="text-uppercase fw-medium text-muted mb-0">
                                            Total Customer
                                        </p>

                                        <div class="mt-4">
                                            <h4 class="fs-22 fw-semibold">
                                                <span class="counter-value"
                                                    data-target="{{ $totalCustomers }}">
                                                    {{ $totalCustomers }}
                                                </span>
                                                User
                                            </h4>
                                            <a href="{{ route('customer.index') }}" class="text-decoration-underline">
                                                Lihat Data Nasabah
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body">
                                        <p class="text-uppercase fw-medium text-muted mb-0">
                                            PinjamanJatuh Tempo
                                        </p>

                                        <div class="mt-4">
                                            <h4 class="fs-22 fw-semibold">
                                                <span class="counter-value"
                                                    data-target="{{ $totalPinjamanJatuhTempo ?? 0 }}">
                                                    0
                                                </span>
                                                Pinjaman
                                            </h4>
                                            <a href="{{ route('transaksi-gadai.transaksi-jatuh-tempo') }}" class="text-decoration-underline">
                                                Lihat Data Pinjaman
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body">
                                        <p class="text-uppercase fw-medium text-muted mb-0">
                                            Jumlah Transaksi
                                        </p>

                                        <div class="mt-4">
                                            <h4 class="fs-22 fw-semibold">
                                                <span class="counter-value"
                                                    data-target="{{ $totalTransactions }}">
                                                    {{ $totalTransactions }}
                                                    0
                                                </span>
                                                Transaksi
                                            </h4>
                                            <a href="/transactions/history" class="text-decoration-underline">
                                                Lihat Transaksi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($userBranchData)
                                <div class="col-xl-3 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <p class="text-uppercase fw-medium text-muted mb-0">
                                                Kas Cabang {{ $userBranchData->name }}
                                            </p>

                                            <div class="mt-4">
                                                <h4 class="fs-22 fw-semibold">
                                                    Rp.
                                                    <span class="counter-value"
                                                        data-target="{{ $userBranchData->balance }}">
                                                        0
                                                    </span>
                                                </h4>

                                                <button type="button"
                                                        class="btn btn-link text-decoration-underline p-0 btnSetor me-4"
                                                        id="btnSetor">
                                                    Setor
                                                </button>
                                                <a href="{{ route('kas-cabang') }}" type="button"
                                                        class="btn btn-link text-decoration-underline p-0 btnSetor">
                                                    Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endunlessrole
                    </div>

                    <div class="row">
                        {{-- @include('pages.dashboard.pencapaian') --}}
                        @include('pages.dashboard.all-transaction')

                        @include('pages.dashboard.maps')
                    </div>

                    {{-- <div class="row">
                        @include('pages.dashboard.all-transaction')
                    </div> --}}

                </div>
                {{-- Start Modal --}}
                <div class="modal fade exampleModalFullscreen" tabindex="-1" aria-labelledby="exampleModalFullscreenLabel" aria-hidden="true">
                    @include('pages.dashboard.tutup-cabang')
                </div>
                @include('pages.dashboard.buka-cabang')

                {{-- Topup Modal --}}
                <div class="modal fade" id="topupModal" tabindex="-1" aria-labelledby="topupModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="topupModalLabel">Topup Cabang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="topupForm" action="{{ route('financial-approval.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="topup">
                                    <input type="hidden" id="topupBranchId" name="branch_id">
                                    <div class="mb-3">
                                        <label for="topupAmount" class="form-label fw-semibold">Jumlah (Rp)</label>
                                        <input type="number" class="form-control form-control-lg" id="topupAmount" name="amount" min="1" step="0.01" placeholder="Masukkan jumlah" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="topupNotes" class="form-label">Catatan (Opsional)</label>
                                        <textarea class="form-control" id="topupNotes" name="notes" rows="3" maxlength="500" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                                    </div>
                                    <div class="alert alert-success border-0">
                                        <i class="ri-information-line me-2"></i>
                                        <small>Topup: Mengirim dana dari kantor pusat ke cabang</small>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" form="topupForm" class="btn btn-success">Kirim Topup</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Setor Modal --}}
                <div class="modal fade" id="setorModal" tabindex="-1" aria-labelledby="setorModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="setorModalLabel">Setor Saldo Kas Kasir</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="setorForm" action="{{ route('financial-approval.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="setor">
                                    <div class="mb-3">
                                        <label for="setorAmount" class="form-label fw-semibold">Jumlah (Rp)</label>
                                        <input type="number" class="form-control form-control-lg" id="setorAmount" name="amount" min="1" step="0.01" placeholder="Masukkan jumlah" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="setorNotes" class="form-label">Catatan (Opsional)</label>
                                        <textarea class="form-control" id="setorNotes" name="notes" rows="3" maxlength="500" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                                    </div>
                                    <div class="alert alert-info border-0">
                                        <i class="ri-information-line me-2"></i>
                                        <small>Setor: Mengirim dana ke kantor pusat</small>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" form="setorForm" class="btn btn-primary">Kirim Setor</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- End Modal --}}
            </div>
        </div>

    </div>
    <!-- container-fluid -->
</div>
@endsection

@push('script')
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#scroll-horizontal').DataTable({
                scrollX: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: false
            });
        });
    </script>

    <script src="{{ asset('js/pages/datatables.init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('success')),
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: @json(session('error')),
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        var currentBalance = {{ $userBranchData->balance }};
        var branchStatus = '{{ $userBranchData->status }}';
        var map = L.map('sales-by-locations').setView([{{ $userBranchData->latitude }}, {{ $userBranchData->longitude }}], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var userLocation = L.marker([{{ $userBranchData->latitude }}, {{ $userBranchData->longitude }}]).addTo(map)
            .bindPopup("{{ $userBranchData->name }}")
            .openPopup();

        @foreach ($branches as $branch)
            @if ($branch->id !== $userBranchData->id)
                var branchLocation = L.marker([{{ $branch->latitude }}, {{ $branch->longitude }}]).addTo(map)
                    .bindPopup("{{ $branch->name }}<br><a href='https://www.google.com/maps?q={{ $branch->latitude }},{{ $branch->longitude }}' target='_blank'>Telusuri dengan Google Maps</a>");
            @endif
        @endforeach

        function goToBranch(lat, lng, name) {
            map.setView([lat, lng], 13);
            var branchMarker = L.marker([lat, lng]).addTo(map)
                .bindPopup(name + "<br><a href='https://www.google.com/maps?q=" + lat + "," + lng + "' target='_blank'>Telusuri dengan Google Maps</a>");
            branchMarker.openPopup();
        }

        // Topup button click handling for Superadmin/Supervisor
        document.querySelectorAll('.btnTopup').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const branchId = this.getAttribute('data-branch-id');
                const branchName = this.getAttribute('data-branch-name');
                const branchStatus = this.getAttribute('data-branch-status');

                // Check if branch is closed
                if (branchStatus !== 'open') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Kasir Tutup',
                        text: 'Kasir cabang ' + branchName + ' sedang tutup, buka kasir untuk melanjutkan',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                // Update modal title with branch name
                document.getElementById('topupModalLabel').textContent = 'Topup Cabang ' + branchName;

                // Set the branch ID in the form
                document.getElementById('topupBranchId').value = branchId;

                // Clear previous form values
                document.getElementById('topupAmount').value = '';
                document.getElementById('topupNotes').value = '';

                // Show the modal
                var modal = new bootstrap.Modal(document.getElementById('topupModal'));
                modal.show();
            });
        });

        // Topup form submission handling
        document.getElementById('topupForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const amount = document.getElementById('topupAmount').value;

            if (!amount || parseFloat(amount) <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan masukkan jumlah yang valid',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Topup',
                text: 'Apakah Anda yakin ingin melakukan Topup sebesar Rp. ' + parseFloat(amount).toLocaleString('id-ID') + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // Setor button click handling - check branch status
        document.getElementById('btnSetor').addEventListener('click', function(e) {
            if (branchStatus !== 'open') {
                e.preventDefault();
                e.stopPropagation();
                Swal.fire({
                    icon: 'warning',
                    title: 'Kasir Tutup',
                    text: 'kasir sedang tutup. buka kasir untuk melanjutkan setor',
                    confirmButtonText: 'OK'
                });
                return false;
            }
            // If branch is open, allow the modal to open
            var modal = new bootstrap.Modal(document.getElementById('setorModal'));
            modal.show();
        });

        // Setor form submission handling
        document.getElementById('setorForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const amount = document.getElementById('setorAmount').value;

            if (!amount || parseFloat(amount) <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan masukkan jumlah yang valid',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Check if remaining balance will be less than 1,000,000
            const remainingBalance = currentBalance - parseFloat(amount);
            const minimumBalance = 1000000;

            if (remainingBalance < minimumBalance) {
                Swal.fire({
                    icon: 'error',
                    title: 'Peringatan',
                    text: 'saldo kas tidak boleh kurang dari 1.000.000',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Setor',
                text: 'Apakah Anda yakin ingin melakukan Setor sebesar Rp. ' + parseFloat(amount).toLocaleString('id-ID') + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    </script>


@endpush
