@extends("template.index")

@section("title")
    Gapala | Data Nasabah
@endsection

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
                                    <a href="javascript: void(0);">Customer</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Data Customer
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
                        <div
                            class="card-header d-flex justify-content-between align-items-center"
                        >
                            <h5 class="card-title mb-0">Data Customer Gadai</h5>
                            <a
                                href="/transaksi-gadai/input-data-transaksi"
                                id="btn-tambah-transaksi"
                                class="btn btn-primary"
                            >
                                <i class="ri-add-line"></i>
                                Tambah Transaksi Baru
                            </a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route("customer.index") }}" method="GET" class="mb-4">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4 col-lg-3">
                                        <label for="q" class="form-label">Pencarian</label>
                                        <input
                                            type="text"
                                            id="q"
                                            name="q"
                                            value="{{ $filters["q"] ?? "" }}"
                                            class="form-control"
                                            placeholder="Nama, CIF, NIK, No. SBG"
                                        />
                                    </div>
                                    <div class="col-md-4 col-lg-2">
                                        <label for="name" class="form-label">Nama</label>
                                        <input
                                            type="text"
                                            id="name"
                                            name="name"
                                            value="{{ $filters["name"] ?? "" }}"
                                            class="form-control"
                                            placeholder="Nama nasabah"
                                        />
                                    </div>
                                    <div class="col-md-4 col-lg-2">
                                        <label for="cif" class="form-label">No. CIF</label>
                                        <input
                                            type="text"
                                            id="cif"
                                            name="cif"
                                            value="{{ $filters["cif"] ?? "" }}"
                                            class="form-control"
                                            placeholder="No. CIF"
                                        />
                                    </div>
                                    <div class="col-md-4 col-lg-2">
                                        <label for="nik" class="form-label">NIK</label>
                                        <input
                                            type="text"
                                            id="nik"
                                            name="nik"
                                            value="{{ $filters["nik"] ?? "" }}"
                                            class="form-control"
                                            placeholder="NIK"
                                        />
                                    </div>
                                    <div class="col-md-4 col-lg-3">
                                        <label for="loan_reminder" class="form-label">Status Pinjaman</label>
                                        <select id="loan_reminder" name="loan_reminder" class="form-select">
                                            <option value="">Semua pinjaman</option>
                                            <option value="due_soon" @selected(($filters["loan_reminder"] ?? "") === "due_soon")>
                                                Mendekati jatuh tempo
                                            </option>
                                            <option value="tenggang" @selected(($filters["loan_reminder"] ?? "") === "tenggang")>
                                                Tenggang
                                            </option>
                                            <option value="auction_soon" @selected(($filters["loan_reminder"] ?? "") === "auction_soon")>
                                                Mendekati tanggal lelang
                                            </option>
                                            <option value="auction_due" @selected(($filters["loan_reminder"] ?? "") === "auction_due")>
                                                Sudah masuk waktu lelang
                                            </option>
                                        </select>
                                    </div>
                                    <div
                                        id="reminder-days-wrapper"
                                        class="col-md-4 col-lg-2 {{ in_array($filters["loan_reminder"] ?? "", ["due_soon", "auction_soon"], true) ? "" : "d-none" }}"
                                    >
                                        <label for="reminder_days" class="form-label">Batas Hari</label>
                                        <input
                                            type="number"
                                            id="reminder_days"
                                            name="reminder_days"
                                            value="{{ $filters["reminder_days"] ?? 3 }}"
                                            min="1"
                                            max="90"
                                            class="form-control"
                                        />
                                    </div>
                                    <div class="col-md-8 col-lg-4 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-search-line align-bottom me-1"></i>
                                            Filter
                                        </button>
                                        <a href="{{ route("customer.index") }}" class="btn btn-light">
                                            <i class="ri-refresh-line align-bottom me-1"></i>
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table
                                    class="table align-middle"
                                    style="width: 100%"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 10px">
                                                No
                                            </th>
                                            <th>Nama</th>
                                            <th>No. CIF</th>
                                            <th>NIK</th>
                                            <th>Status</th>
                                            <th>Info Pinjaman</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($customers as $index => $customer)
                                            <tr>
                                                <td>{{ $customers->firstItem() + $index }}</td>

                                                <td>
                                                    <a
                                                        href="{{ route("customer.show", $customer->id) }}"
                                                        class="fw-bold"
                                                    >
                                                        {{ $customer->name }}
                                                    </a>
                                                </td>

                                                <td>
                                                    {{ $customer->cif }}
                                                </td>

                                                <td>{{ $customer->nik }}</td>

                                                <td>
                                                    @if ($customer->approval_status === 'approved')
                                                        <span class="badge bg-success">
                                                            Aktif
                                                        </span>
                                                    @elseif ($customer->approval_status === 'pending')
                                                        <span class="badge bg-warning text-dark">
                                                            Menunggu Persetujuan
                                                        </span>
                                                    @elseif ($customer->approval_status === 'rejected')
                                                        <span class="badge bg-danger">
                                                            Pembaruan Ditolak
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            {{ ucfirst($customer->approval_status ?? 'Unknown') }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @forelse ($customer->loans as $loan)
                                                        @php
                                                            $today = \Carbon\Carbon::today();
                                                            $limit = $today->copy()->addDays((int) ($filters["reminder_days"] ?? 3));
                                                            $dueDate = $loan->jatuh_tempo ? \Carbon\Carbon::parse($loan->jatuh_tempo) : null;
                                                            $auctionDate = $loan->tanggal_lelang ? \Carbon\Carbon::parse($loan->tanggal_lelang) : null;
                                                            $badgeClass = "bg-secondary";
                                                            $label = ucfirst($loan->status ?? "pinjaman");

                                                            if ($loan->status === "lunas") {
                                                                $badgeClass = "bg-success";
                                                                $label = "Lunas";
                                                            } elseif ($auctionDate && $auctionDate->lte($today)) {
                                                                $badgeClass = "bg-danger";
                                                                $label = "Waktu lelang";
                                                            } elseif ($auctionDate && $auctionDate->gt($today) && $auctionDate->lte($limit)) {
                                                                $badgeClass = "bg-warning text-dark";
                                                                $label = "Lelang H-" . $today->diffInDays($auctionDate);
                                                            } elseif ($loan->status === "tenggang") {
                                                                $badgeClass = "bg-danger";
                                                                $label = "Tenggang";
                                                            } elseif ($dueDate && $dueDate->lte($today)) {
                                                                $badgeClass = "bg-danger";
                                                                $label = "Jatuh tempo";
                                                            } elseif ($dueDate && $dueDate->gt($today) && $dueDate->lte($limit)) {
                                                                $badgeClass = "bg-warning text-dark";
                                                                $label = "Jatuh tempo H-" . $today->diffInDays($dueDate);
                                                            }
                                                        @endphp

                                                        <div class="mb-1">
                                                            <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                                                            <span class="text-muted">
                                                                {{ $loan->no_sbg ?? "-" }}
                                                                @if ($dueDate)
                                                                    | JT {{ $dueDate->format("d/m/Y") }}
                                                                @endif
                                                                @if ($auctionDate)
                                                                    | Lelang {{ $auctionDate->format("d/m/Y") }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    @empty
                                                        <span class="text-muted">-</span>
                                                    @endforelse
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">
                                                    Data customer tidak ditemukan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 d-flex justify-content-end">
                                {{ $customers->links("pagination::bootstrap-5") }}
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
@endsection

@push("script")
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const branchStatus = '{{ $branchStatus }}';

        document.addEventListener('DOMContentLoaded', function () {
            const loanReminder = document.getElementById('loan_reminder');
            const reminderDaysWrapper = document.getElementById(
                'reminder-days-wrapper',
            );
            const btnTambahTransaksi = document.getElementById(
                'btn-tambah-transaksi',
            );

            if (loanReminder && reminderDaysWrapper) {
                const toggleReminderDays = function () {
                    reminderDaysWrapper.classList.toggle(
                        'd-none',
                        !['due_soon', 'auction_soon'].includes(loanReminder.value),
                    );
                };

                toggleReminderDays();

                loanReminder.addEventListener('change', function () {
                    toggleReminderDays();
                });
            }

            if (btnTambahTransaksi) {
                btnTambahTransaksi.addEventListener('click', function (e) {
                    if (branchStatus === 'close') {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kasir Sedang Tutup',
                            text: 'Buka kasir untuk melanjutkan transaksi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK',
                        });
                    }
                });
            }
        });
    </script>
@endpush
