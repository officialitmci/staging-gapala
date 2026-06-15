@extends("template.index")

@section("title")
    Gapala | Approval Buka Cabang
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
                                    <a href="javascript: void(0);">Approval</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Approval Buka Cabang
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
                            <h5 class="card-title mb-0">
                                Daftar Approval Buka Cabang
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($branchLogs->count() > 0)
                                <table
                                    id="scroll-horizontal"
                                    class="table nowrap align-middle"
                                    style="width: 100%"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 10px">
                                                No.
                                            </th>
                                            <th>Nama Cabang</th>
                                            <th>Tanggal</th>
                                            <th>Opening Balance</th>
                                            <th>Waktu Buka</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($branchLogs as $index => $branchLog)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    {{ $branchLog->branch->name ?? "-" }}
                                                </td>
                                                <td>
                                                    {{ $branchLog->log_date }}
                                                </td>
                                                <td>
                                                    Rp
                                                    {{ number_format($branchLog->opening_balance ?? 0, 0, ",", ".") }}
                                                </td>
                                                <td>
                                                    {{ $branchLog->opening_at ? $branchLog->opening_at : "-" }}
                                                </td>
                                                <td>
                                                    @if ($branchLog->status_opening === "waiting")
                                                        <span
                                                            class="badge bg-warning"
                                                        >
                                                            Menunggu
                                                        </span>
                                                    @elseif ($branchLog->status_opening === "approved")
                                                        <span
                                                            class="badge bg-success"
                                                        >
                                                            Disetujui
                                                        </span>
                                                    @elseif ($branchLog->status_opening === "rejected")
                                                        <span
                                                            class="badge bg-danger"
                                                        >
                                                            Ditolak
                                                        </span>
                                                    @else
                                                        <span
                                                            class="badge bg-secondary"
                                                        >
                                                            -
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($branchLog->status_opening === "waiting")
                                                        <div
                                                            class="d-flex gap-1"
                                                        >
                                                            <form
                                                                action="{{ route("branch.approve.opening", $branchLog->id) }}"
                                                                method="POST"
                                                                class="d-inline"
                                                            >
                                                                @csrf
                                                                <button
                                                                    type="submit"
                                                                    class="btn btn-sm btn-success approve-btn"
                                                                    id="approve-{{ $branchLog->id }}"
                                                                >
                                                                    <i class="ri-check-line align-bottom"></i>
                                                                    Approve
                                                                </button>
                                                            </form>
                                                            <form
                                                                action="{{ route("branch.reject.opening", $branchLog->id) }}"
                                                                method="POST"
                                                                class="d-inline"
                                                            >
                                                                @csrf
                                                                <button
                                                                    type="submit"
                                                                    class="btn btn-sm btn-danger reject-btn"
                                                                    id="reject-{{ $branchLog->id }}"
                                                                >
                                                                    <i class="ri-close-line align-bottom"></i>
                                                                    Reject
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @else
                                                        <span
                                                            class="text-muted"
                                                        >
                                                            -
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="text-center py-4">
                                    <i
                                        class="ri-file-list-3-line fs-1 text-muted"
                                    ></i>
                                    <p class="text-muted mt-2">
                                        Belum ada permintaan buka cabang
                                    </p>
                                </div>
                            @endif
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

    <script>
    $(document).ready(function () {
        // Tombol Approve
        $('.approve-btn').on('click', function(e){
            e.preventDefault();
            const form = $(this).closest('form'); // ambil form terdekat

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Apakah Anda yakin ingin menyetujui permintaan buka cabang ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Tombol Reject
        $('.reject-btn').on('click', function(e){
            e.preventDefault();
            const form = $(this).closest('form');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Apakah Anda yakin ingin menolak permintaan buka cabang ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
