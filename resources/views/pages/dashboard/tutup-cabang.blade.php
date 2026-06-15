<div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
        <div class="modal-header">
            {{-- <h5 class="modal-title" id="exampleModalFullscreenLabel">Fullscreen Modal Heading</h5> --}}
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
            ></button>
        </div>
        <div class="modal-body">
            <div class="container bg-white p-4 rounded-4">
                <h4 class="text-primary fw-semibold">🧮 Tutup Kasir</h4>
                <div class="row mt-4">
                    <div class="col-lg-6">
                        <div class="card shadow-sm rounded-4">
                            <div
                                class="card-header bg-info-subtle rounded-top-4"
                            >
                                <h5 class="mb-0 fw-semibold">
                                    👮 Informasi Kasir
                                </h5>
                            </div>
                            <div class="card-body">
                                <table
                                    class="table table-sm table-borderless mb-0"
                                >
                                    <tr>
                                        <td class="text-muted">Nama Kasir</td>
                                        <td class="fw-semibold">
                                            {{ Auth::user()->name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Waktu Buka</td>
                                        <td>{{ $openingTime }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kas Awal</td>
                                        <td class="fw-semibold text-primary">
                                            Rp {{ number_format($initialBalance, 0, ",", ".") }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">
                                            Total Pembayaran Masuk
                                        </td>
                                        <td class="text-success">Rp {{ number_format($totalPembayaranMasuk, 0, ",", ".") }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">
                                            Total Pinjaman Keluar (Hari Ini)
                                        </td>
                                        <td class="text-danger">
                                            Rp {{ number_format($totalPinjamanKeluar, 0, ",", ".") }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">
                                            Jumlah Transaksi Pembayaran
                                        </td>
                                        <td>{{ $jumlahPembayaran }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">
                                            Jumlah Transaksi Pinjaman
                                        </td>
                                        <td>{{ $jumlahPinjaman }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm rounded-4 border-success">
                            <div
                                class="card-header bg-success text-white rounded-top-4"
                            >
                                <h5 class="mb-0">
                                    💰 Kas Akhir Menurut Sistem
                                </h5>
                            </div>
                            <div class="card-body">
                                <h3 class="fw-bold text-success mb-3">
                                    Rp
                                    {{ number_format($userBranchData->balance, 0, ",", ".") }}
                                </h3>

                                <div class="alert alert-light border mb-0">
                                    <small class="text-muted">
                                        Perhitungan:
                                    </small>
                                    <div class="mt-2">
                                        Kas Awal
                                        <strong>Rp {{ number_format($initialBalance, 0, ",", ".") }}</strong>
                                        <br />
                                        + Pembayaran Masuk
                                        <strong>Rp {{ number_format($totalPembayaranMasuk, 0, ",", ".") }}</strong>
                                        <br />
                                        − Pinjaman Keluar
                                        <strong>Rp {{ number_format($totalPinjamanKeluar, 0, ",", ".") }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-sm rounded-4">
                            <div class="card-header bg-light rounded-top-4">
                                <h5 class="mb-0 fw-semibold">
                                    📦 Ringkasan Barang Hari Ini
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded-4 p-3 h-100">
                                            <h6 class="text-muted">
                                                Barang Keluar (Lunas)
                                            </h6>
                                            <h4 class="fw-bold">0 Item</h4>
                                            <span class="text-success">
                                                Rp 0
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded-4 p-3 h-100">
                                            <h6 class="text-muted">
                                                Barang Dilelang
                                            </h6>
                                            <h4 class="fw-bold">0 Item</h4>
                                            <span class="text-danger">
                                                Rp 0
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-12">
                        <div
                            class="card border-0 shadow-lg rounded-4 bg-gradient-primary"
                        >
                            <div
                                class="card-body p-4 p-lg-5 text-center text-white"
                            >
                                <small class="text-uppercase opacity-75">
                                    Total Kas Fisik (Hasil Hitung)
                                </small>

                                <h1
                                    class="fw-bold display-4 my-2 text-white"
                                    id="totalRupiah"
                                >
                                    Rp 0
                                </h1>

                                <div class="divider my-3"></div>

                                <p class="small opacity-75 mb-1">
                                    Rincian Pecahan
                                </p>

                                <p class="small mb-3" id="moneyBreakdown">
                                    Belum ada pecahan dipilih
                                </p>

                                <span
                                    class="badge bg-white text-dark px-3 py-2 rounded-pill"
                                >
                                    Total Kas Cabang:
                                    <strong>Rp. {{ number_format($userBranchData->balance, 0, ",", ".") }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <form
                    id="closeBranchForm"
                    action="{{ route("branch.close") }}"
                    method="POST"
                >
                    @csrf

                    <div class="mt-5">
                        <div class="d-flex align-items-center mb-3 mt-5">
                            <div class="flex-grow-1 border-top"></div>
                            <span class="px-3 fw-semibold text-muted">
                                💵 Daftar Pecahan Mata Uang
                            </span>
                            <div class="flex-grow-1 border-top"></div>
                        </div>

                        <div class="row mb-3">
                            @foreach ($bankNotes as $bankNote)
                                <div class="col-6 col-md-3 col-lg-2 mb-4">
                                    <div
                                        class="card h-100 border-0 shadow-sm rounded-4 text-center"
                                    >
                                        <div class="card-body p-3">
                                            <img
                                                src="{{ asset($bankNote->image_path) }}"
                                                class="img-fluid mb-2"
                                                style="max-height: 80px"
                                                alt="{{ $bankNote->denomination }}"
                                            />

                                            <div
                                                class="fw-semibold text-muted mb-2"
                                            >
                                                Rp
                                                {{ number_format($bankNote->denomination, 0, ",", ".") }}
                                            </div>

                                            <div
                                                class="input-group input-group-sm"
                                            >
                                                <button
                                                    class="btn btn-outline-danger btn-minus"
                                                    type="button"
                                                >
                                                    −
                                                </button>

                                                <input
                                                    type="number"
                                                    name="bank_notes[{{ $bankNote->id }}]"
                                                    class="form-control text-center qty-input"
                                                    value="0"
                                                    min="0"
                                                    data-value="{{ $bankNote->denomination }}"
                                                    data-type="{{ $bankNote->currency }}"
                                                />

                                                <button
                                                    class="btn btn-outline-success btn-plus"
                                                    type="button"
                                                >
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal-footer">
            <a
                href="javascript:void(0);"
                class="btn btn-link link-success fw-medium"
                data-bs-dismiss="modal"
            >
                Close
            </a>

            <button type="submit" class="btn btn-danger" form="closeBranchForm">
                Tutup Cabang
            </button>
        </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalDisplay = document.getElementById('totalRupiah');
        const breakdownDisplay = document.getElementById('moneyBreakdown');
        const qtyInputs = document.querySelectorAll('.qty-input');

        function formatRupiah(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
        }

        function calculateMoney() {
            let total = 0;
            let breakdown = [];
            let totalKertas = 0;
            let totalLogam = 0;

            qtyInputs.forEach((input) => {
                const qty = parseInt(input.value) || 0;
                const nominal = parseInt(input.dataset.value);
                const type = input.dataset.type; // kertas / logam

                if (qty > 0 && nominal > 0) {
                    const subtotal = qty * nominal;
                    total += subtotal;

                    if (type === 'kertas') {
                        totalKertas += subtotal;
                        breakdown.push(
                            `${qty}× uang kertas ${formatRupiah(nominal)}`,
                        );
                    } else if (type === 'logam') {
                        totalLogam += subtotal;
                        breakdown.push(
                            `${qty}× uang logam ${formatRupiah(nominal)}`,
                        );
                    }
                }
            });

            totalDisplay.textContent = formatRupiah(total);

            breakdownDisplay.innerHTML =
                breakdown.length === 0
                    ? 'Belum ada pecahan dipilih'
                    : `
                ${breakdown.join('<br>')}
              `;
        }

        document.querySelectorAll('.btn-plus').forEach((btn) => {
            btn.addEventListener('click', function () {
                const input =
                    this.closest('.input-group').querySelector('.qty-input');
                input.value = (parseInt(input.value) || 0) + 1;
                calculateMoney();
            });
        });

        document.querySelectorAll('.btn-minus').forEach((btn) => {
            btn.addEventListener('click', function () {
                const input =
                    this.closest('.input-group').querySelector('.qty-input');
                let value = parseInt(input.value) || 0;
                if (value > 0) input.value = value - 1;
                calculateMoney();
            });
        });

        qtyInputs.forEach((input) => {
            input.addEventListener('input', function () {
                if (this.value < 0) this.value = 0;
                calculateMoney();
            });
        });
    });
</script>
