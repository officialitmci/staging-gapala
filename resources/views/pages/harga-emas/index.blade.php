@extends("template.index")

@section("title")
    Gapala | Harga Emas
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
                        <h4 class="mb-sm-0">Data Harga Emas</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">Emas</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Harga Emas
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
                            <h5 class="card-title mb-0">
                                Update Harga Emas tokoemas.co.id Pada:
                                @php
                                    $today = \Carbon\Carbon::now()->toDateString();
                                    $lastUpdate = $date ? \Carbon\Carbon::parse($date)->toDateString() : null;
                                    $isUpdatedToday = $lastUpdate === $today;
                                @endphp

                                <span
                                    class="{{ $isUpdatedToday ? "text-success" : "text-danger" }}"
                                >
                                    {{ $date ? \Carbon\Carbon::parse($date)->translatedFormat("d F Y") : "-" }}
                                    {{ $time ? substr($time, 0, 5) : "" }}

                                    @if (! $isUpdatedToday)
                                        <span class="ms-2">
                                            ⚠️
                                            <small>
                                                Belum diupdate hari ini
                                            </small>
                                        </span>
                                    @endif
                                </span>
                            </h5>
                            <button
                                id="refreshHarga"
                                class="btn btn-primary mb-3"
                            >
                                <i class="ri-refresh-line"></i>
                                Update
                            </button>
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
                                            No
                                        </th>
                                        <th>Karat</th>
                                        <th>Harga/gram</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($prices as $i => $price)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $price->carat_type }}</td>
                                            <td>
                                                Rp
                                                {{ number_format($price->price_per_gram, 0, ",", ".") }}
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document
            .getElementById('refreshHarga')
            .addEventListener('click', function () {
                const btn = this;
                btn.disabled = true;
                btn.innerText = 'Mengambil data...';

                fetch('{{ route("harga-emas.refresh") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        Accept: 'application/json',
                    },
                })
                    .then((res) => {
                        if (!res.ok) throw new Error('Request gagal');
                        return res.json();
                    })
                    .then((data) => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.message,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'sa-success',
                            },
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    })
                    .catch((err) => {
                        alert('Gagal refresh data');
                        console.error(err);
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerText = '🔄 Refresh Harga Emas';
                    });
            });
    </script>
@endpush
