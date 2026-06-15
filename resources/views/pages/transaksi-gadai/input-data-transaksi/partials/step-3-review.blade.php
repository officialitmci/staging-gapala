<div
    id="step3ReviewRoot"
    @php
        $schemeType = $step2["scheme_type"] ?? null;
    @endphp
    data-scheme="{{ $schemeType ?? "" }}"
    data-harga-barang="{{ $step2["harga_barang"] ?? "" }}"
    data-selected-carat="{{ $step2["selected_carat"] ?? "" }}"
    data-berat-emas="{{ $step2["berat_emas"] ?? "" }}"
    data-harga-taksiran="{{ $step2["harga_taksiran"] ?? "" }}"
    data-maksimal-pinjaman="{{ $step2["maksimal_pinjaman"] ?? "" }}"
>
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">
                <i class="ri-error-warning-line"></i>
                Review Data Transaksi Gadai
            </h4>
        </div>

        <div class="card-body">
            <div class="live-preview">
                @if (! empty($validationErrors))
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-semibold mb-2">
                            Beberapa data review belum lengkap:
                        </div>
                        <ul class="mb-0">
                            @foreach ($validationErrors as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($submitError)
                    <div class="alert alert-danger mb-4" role="alert">
                        {{ $submitError }}
                    </div>
                @endif

                <div class="row gy-4 px-5">
                    <div class="col-xxl-12">
                        <div
                            class="d-flex justify-content-between align-items-center"
                        >
                            <div>
                                <img
                                    class="img-fluid"
                                    width="200"
                                    src="{{ asset("assets/images/logo/gapala-logo.png") }}"
                                    alt=""
                                />
                            </div>
                            <div>
                                <table>
                                    <tr>
                                        <td><strong>Kantor</strong></td>
                                        <td>: {{ $branchName }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal</strong></td>
                                        <td>
                                            : {{ now()->format("d - m - Y") }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr class="border-3" />
                    <div class="col-xxl-12">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <h5 class="text-muted">ℹ️ INFORMASI UMUM</h5>
                                <div class="row mt-4">
                                    <div class="col-2">
                                        <p class="text-muted fw-semibold">
                                            Nama
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $step1["name"] ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-2">
                                        <p class="text-muted fw-semibold">
                                            NIK
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $step1["nik"] ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-2">
                                        <p class="text-muted fw-semibold">
                                            No. Telp
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $step1["phone"] ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Alamat
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $step1["alamat_domisili"] ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Foto KTP
                                        </p>
                                        @if ($ktpUrl && $ktpExists)
                                            <button
                                                type="button"
                                                class="btn btn-link p-0 align-baseline text-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ktpPreviewModal"
                                            >
                                                <i
                                                    class="ri-eye-line text-primary"
                                                ></i>
                                                <strong class="text-primary">
                                                    Lihat Foto KTP
                                                </strong>
                                            </button>
                                        @else
                                            <div class="text-danger small">
                                                Foto KTP belum tersedia.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <div class="row">
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Tanggal Kredit
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $tanggalKredit ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Jangka Waktu Pinjaman
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $step2["jangka_waktu"] ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Tanggal Jatuh Tempo
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $tanggalJatuhTempo ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-muted fw-semibold">
                                            Tanggal Lelang Barang Jaminan
                                        </p>
                                        <p class="">
                                            <strong>
                                                {{ $tanggalLelang ?? "-" }}
                                            </strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-5" />
                            <div class="col-6 mb-5 me-auto">
                                <h5 class="text-muted">
                                    📦 INFORMASI BARANG JAMINAN
                                </h5>
                                @php
                                    $schemeTypeLocal = $step2["scheme_type"] ?? null;
                                @endphp

                                <div class="mb-2">
                                    @if ($schemeTypeLocal === "goldScheme")
                                        <span
                                            class="badge bg-soft-warning text-warning"
                                        >
                                            Skema Gadai Emas
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-soft-primary text-primary"
                                        >
                                            Skema HPS
                                        </span>
                                    @endif
                                </div>
                                <table class="table">
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Nama Barang
                                        </td>
                                        <td class="fw-semibold">
                                            :
                                            {{ $step2["nama_barang"] ?? "-" }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Serial Number
                                        </td>
                                        <td class="fw-semibold">
                                            :
                                            {{ $step2["serial_number"] ?? "-" }}
                                        </td>
                                    </tr>
                                    @if ($schemeTypeLocal !== "goldScheme")
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Kondisi Barang
                                            </td>
                                            <td class="fw-semibold">
                                                :
                                                {{ $step2["kondisi_barang"] ?? "-" }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Harga Barang
                                            </td>
                                            <td class="fw-semibold">
                                                @php
                                                    $hargaBarang = $step2["harga_barang"] ?? null;
                                                @endphp

                                                :
                                                @if (! is_null($hargaBarang))
                                                    Rp.
                                                    {{ number_format($hargaBarang, 0, ",", ".") }}
                                                @else
                                                        -
                                                @endif
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Karat
                                            </td>
                                            <td class="fw-semibold">
                                                :
                                                {{ $step2["selected_carat"] ?? "-" }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Berat Emas (gram)
                                            </td>
                                            <td class="fw-semibold">
                                                @php
                                                    $beratEmas = $step2["berat_emas"] ?? null;
                                                @endphp

                                                :
                                                @if (! is_null($beratEmas))
                                                    {{ number_format($beratEmas, 2, ",", ".") }}
                                                    gram
                                                @else
                                                        -
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            @if ($schemeTypeLocal === "goldScheme")
                                                Harga Taksiran Emas
                                            @else
                                                    Harga Taksiran
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $hargaTaksiran = $step2["harga_taksiran"] ?? null;
                                            @endphp

                                            :
                                            @if (! is_null($hargaTaksiran))
                                                Rp.
                                                {{ number_format($hargaTaksiran, 0, ",", ".") }}
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Maksimal Pinjaman
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $maksimalPinjaman = $step2["maksimal_pinjaman"] ?? null;
                                            @endphp

                                            :
                                            @if (! is_null($maksimalPinjaman))
                                                Rp.
                                                {{ number_format($maksimalPinjaman, 0, ",", ".") }}
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                                <div class="mt-3">
                                    <h6 class="text-muted mb-2">
                                        Galeri Foto Barang
                                    </h6>
                                    <div class="row g-2">
                                        @forelse ($itemPhotos as $index => $photo)
                                            @if ($photo["url"] && $photo["exists"])
                                                <div class="col-4 col-md-3">
                                                    <img
                                                        src="{{ $photo["url"] }}"
                                                        alt="Foto Barang {{ $index + 1 }}"
                                                        class="img-thumbnail cursor-pointer collateral-thumb"
                                                        data-full-url="{{ $photo["url"] }}"
                                                        onerror="
                                                            this.classList.add(
                                                                'd-none',
                                                            );
                                                            this.nextElementSibling.classList.remove(
                                                                'd-none',
                                                            );
                                                        "
                                                    />
                                                    <div
                                                        class="text-danger small d-none"
                                                    >
                                                        Foto gagal dimuat.
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-12">
                                                    <div
                                                        class="text-danger small"
                                                    >
                                                        Foto barang tidak
                                                        ditemukan di server.
                                                    </div>
                                                </div>
                                            @endif
                                        @empty
                                            <div class="col-12">
                                                <div class="text-muted small">
                                                    Belum ada foto barang yang
                                                    diunggah.
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 mb-5">
                                <h5 class="text-muted">
                                    💰 INFORMASI TRANSAKSI PINJAMAN
                                </h5>
                                @php
                                    $interestType = $step2["interest_type"] ?? null;
                                    $jangkaWaktu = $step2["jangka_waktu"] ?? null;
                                    $tenorTotalHari = $step2["tenor_total_hari"] ?? null;
                                    $frekuensiHari = $step2["frekuensi_hari"] ?? null;
                                    $frekuensiJumlahPembayaran = $step2["frekuensi_jumlah_pembayaran"] ?? null;
                                    $isNego = (bool) ($step2["is_nego"] ?? false);
                                    $negoTenorPersen = $step2["nego_bunga_tenor_persen"] ?? null;
                                    $negoFrekuensiPersen = $step2["nego_bunga_frekuensi_persen"] ?? null;
                                @endphp

                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-lg-6">
                                        <div class="border rounded-3 p-3 h-100">
                                            <div
                                                class="fw-semibold text-muted mb-1"
                                            >
                                                Jangka Waktu Pinjaman (Tenor)
                                            </div>
                                            <div
                                                class="d-flex justify-content-between align-items-center"
                                            >
                                                <div class="fw-semibold">
                                                    @if (! is_null($tenorTotalHari))
                                                        {{ $tenorTotalHari }}
                                                        hari
                                                    @elseif ($jangkaWaktu)
                                                        {{ $jangkaWaktu }}
                                                    @else
                                                            -
                                                    @endif
                                                </div>
                                                @if ($interestType === "tenor")
                                                    <span
                                                        class="badge bg-soft-primary text-primary"
                                                    >
                                                        Tenor tetap
                                                    </span>
                                                @elseif ($interestType === "frekuensi")
                                                    <span
                                                        class="badge bg-soft-warning text-warning"
                                                    >
                                                        Tenor dengan frekuensi
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-muted small mt-2">
                                                Tenor adalah lama pinjaman
                                                sampai jatuh tempo, misalnya 30
                                                hari.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="border rounded-3 p-3 h-100">
                                            <div
                                                class="fw-semibold text-muted mb-1"
                                            >
                                                Frekuensi Pembayaran Bunga
                                            </div>
                                            <div class="fw-semibold">
                                                @if ($interestType === "frekuensi")
                                                    @if (! is_null($frekuensiHari) && ! is_null($frekuensiJumlahPembayaran))
                                                        {{ $frekuensiJumlahPembayaran }}x
                                                        selama tenor (setiap
                                                        {{ $frekuensiHari }}
                                                        hari)
                                                    @elseif ($jangkaWaktu)
                                                        {{ $jangkaWaktu }}
                                                    @else
                                                            -
                                                    @endif
                                                @elseif ($interestType === "tenor")
                                                    Bunga dibayar satu kali di akhir tenor.
                                                @else
                                                        -
                                                @endif
                                            </div>
                                            <div class="text-muted small mt-2">
                                                Frekuensi adalah seberapa sering
                                                bunga dibayar dalam satu tenor
                                                (harian, mingguan, bulanan, dan
                                                seterusnya).
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <table class="table mb-0">
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Jumlah Pinjaman
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $jumlahPinjaman = $step2["jumlah_pinjaman"] ?? null;
                                            @endphp

                                            :
                                            @if (! is_null($jumlahPinjaman))
                                                Rp.
                                                {{ number_format($jumlahPinjaman, 0, ",", ".") }}
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            @if ($interestType === "frekuensi")
                                                Bunga per Frekuensi
                                            @else
                                                Bunga Pinjaman (
                                                {{ $step2["bunga_pinjaman_persen"] ?? 0 }}
                                                %)
                                                @if ($isNego)
                                                    <span
                                                        class="badge bg-soft-success text-success ms-2"
                                                    >
                                                        Nego
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $bungaPersen = $step2["bunga_pinjaman_persen"] ?? null;
                                                $totalPengembalian = $step2["total_pengembalian"] ?? null;
                                                $bungaNominal = $step2["biaya_bunga"] ?? null;

                                                $frekuensiHariLocal = $frekuensiHari ?? ($step2["frekuensi_hari"] ?? null);
                                            @endphp

                                            :
                                            @if (! is_null($bungaPersen))
                                                @if ($interestType === "frekuensi")
                                                    ({{ number_format($bungaPersen, 2, ",", ".") }}%)
                                                    @if (! is_null($frekuensiHariLocal))
                                                            per
                                                            {{ $frekuensiHariLocal }}
                                                            hari
                                                    @endif

                                                    @if ($isNego)
                                                        <span
                                                            class="badge bg-soft-success text-success ms-2"
                                                        >
                                                            Nego
                                                        </span>
                                                        @if (! is_null($negoFrekuensiPersen))
                                                            <span
                                                                class="text-muted small ms-1"
                                                            >
                                                                (Nego
                                                                {{ number_format($negoFrekuensiPersen, 2, ",", ".") }}%)
                                                            </span>
                                                        @endif
                                                    @endif
                                                @else
                                                    @if (! is_null($bungaNominal))
                                                            Rp.
                                                            {{ number_format($bungaNominal, 0, ",", ".") }}
                                                    @endif
                                                @endif
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Biaya Admin Awal
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $biayaAdmin = $step2["biaya_admin"] ?? null;
                                            @endphp

                                            :
                                            @if (! is_null($biayaAdmin))
                                                Rp.
                                                {{ number_format($biayaAdmin, 0, ",", ".") }}
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Cara Bayar Admin
                                        </td>
                                        <td class="fw-semibold">
                                            :
                                            {{ $step2["admin_payment_type_label"] ?? (($step2["admin_payment_type"] ?? "") === "deducted_from_loan" ? "Potong dari pinjaman" : "Dibayar langsung") }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Metode Pencairan
                                        </td>
                                        <td class="fw-semibold">
                                            :
                                            {{ $step2["disbursement_method_label"] ?? (($step2["disbursement_method"] ?? "") === "transfer" ? "Transfer" : "Cash") }}
                                        </td>
                                    </tr>
                                    @if (($step2["disbursement_method"] ?? "") === "transfer")
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Rekening Transfer
                                            </td>
                                            <td class="fw-semibold">
                                                :
                                                {{ $step2["transfer_account_name"] ?? "-" }}
                                                -
                                                {{ $step2["transfer_account_number"] ?? "-" }}
                                                ({{ $step2["transfer_bank_name"] ?? "-" }})
                                            </td>
                                        </tr>
                                    @endif
                                    @if (($step2["admin_payment_type"] ?? "") === "deducted_from_loan")
                                        <tr>
                                            <td class="fw-semibold text-muted">
                                                Diterima Nasabah
                                            </td>
                                            <td class="fw-semibold">
                                                @php
                                                    $netDisbursement = $step2["net_disbursement"] ?? null;
                                                @endphp

                                                :
                                                @if (! is_null($netDisbursement))
                                                    Rp.
                                                    {{ number_format($netDisbursement, 0, ",", ".") }}
                                                @else
                                                        -
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="fw-semibold text-muted">
                                            Total Uang yang Harus Dikembalikan
                                            <div class="text-muted small">Tidak termasuk admin awal</div>
                                        </td>
                                        <td class="fw-semibold">
                                            @php
                                                $totalPengembalian = $step2["total_pengembalian"] ?? null;
                                            @endphp

                                            :
                                            @if (! is_null($totalPengembalian))
                                                Rp.
                                                {{ number_format($totalPengembalian, 0, ",", ".") }}
                                            @else
                                                    -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between p-3 rounded-3">
                        <button
                            type="button"
                            class="btn btn-danger prev-step"
                            data-prev="2"
                        >
                            <i class="ri-arrow-left-line"></i>
                            Back
                        </button>
                        <button
                            type="button"
                            class="btn btn-primary"
                            id="step3SubmitButton"
                        >
                            <i class="ri-save-line"></i>
                            Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div
        class="modal fade"
        id="ktpPreviewModal"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0 position-relative">
                    <button
                        type="button"
                        class="btn-close position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                    @if ($ktpUrl && $ktpExists)
                        <img
                            src="{{ url($ktpUrl) }}"
                            alt="Foto KTP"
                            class="img-fluid w-100"
                            id="ktpPreviewModalImage"
                            onerror="
                                document
                                    .getElementById('ktpModalError')
                                    .classList.remove('d-none');
                                this.classList.add('d-none');
                            "
                        />
                        <div
                            id="ktpModalError"
                            class="text-danger small text-center py-3 d-none"
                        >
                            Foto KTP gagal dimuat.
                        </div>
                    @else
                        <div class="text-danger small text-center py-3">
                            Foto KTP belum tersedia.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade"
        id="collateralPreviewModal"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <button
                        type="button"
                        class="btn-close position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                    <div
                        class="position-relative bg-dark d-flex align-items-center justify-content-center"
                        style="min-height: 300px"
                    >
                        <img
                            src=""
                            alt="Foto Barang"
                            id="collateralPreviewImage"
                            class="img-fluid"
                            style="max-height: 80vh"
                        />
                        <div
                            id="collateralPreviewError"
                            class="text-danger small position-absolute d-none"
                        >
                            Foto gagal dimuat.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var reviewRootEl = document.getElementById('step3ReviewRoot');
            var submitButtonEl = document.getElementById('step3SubmitButton');

            function escapeHtml(value) {
                if (value === null || value === undefined) {
                    return '';
                }

                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function buildErrorsHtml(errors) {
                var list = '';
                for (var i = 0; i < errors.length; i++) {
                    list += '<li>' + escapeHtml(errors[i]) + '</li>';
                }
                return '<ul class="text-start mb-0">' + list + '</ul>';
            }

            function collectStep3ClientErrors() {
                if (!reviewRootEl) {
                    return [
                        'Data review tidak ditemukan. Silakan refresh halaman.',
                    ];
                }

                var scheme = reviewRootEl.getAttribute('data-scheme') || '';
                var hargaBarang =
                    reviewRootEl.getAttribute('data-harga-barang') || '';
                var carat =
                    reviewRootEl.getAttribute('data-selected-carat') || '';
                var beratRaw =
                    reviewRootEl.getAttribute('data-berat-emas') || '';
                var hargaTaksiran =
                    reviewRootEl.getAttribute('data-harga-taksiran') || '';
                var maksimalPinjaman =
                    reviewRootEl.getAttribute('data-maksimal-pinjaman') || '';

                var errors = [];

                if (!hargaTaksiran) {
                    errors.push('Harga taksiran belum tersedia.');
                }

                if (!maksimalPinjaman) {
                    errors.push('Maksimal pinjaman belum tersedia.');
                }

                if (scheme === 'goldScheme') {
                    if (!carat) {
                        errors.push(
                            'Karat emas wajib tersedia untuk skema emas.',
                        );
                    }

                    if (!beratRaw || beratRaw.trim() === '') {
                        errors.push(
                            'Berat emas wajib tersedia untuk skema emas.',
                        );
                    } else {
                        var berat = parseFloat(beratRaw);

                        if (isNaN(berat) || berat < 0.1) {
                            errors.push('Berat emas harus minimal 0.1 gram.');
                        }
                    }
                } else if (scheme === 'hpsScheme') {
                    if (!hargaBarang || String(hargaBarang).trim() === '') {
                        errors.push(
                            'Harga barang wajib tersedia untuk skema barang.',
                        );
                    } else {
                        var harga = parseFloat(
                            String(hargaBarang)
                                .replace(/\./g, '')
                                .replace(/,/g, '.'),
                        );
                        if (isNaN(harga) || harga <= 0) {
                            errors.push(
                                'Harga barang harus berupa angka lebih dari nol.',
                            );
                        }
                    }
                }

                return errors;
            }

            function callLivewireSubmit() {
                if (!reviewRootEl) {
                    return false;
                }

                var wireId = reviewRootEl.getAttribute('wire:id');
                var livewireInstance = window.Livewire || Livewire;

                if (
                    !wireId ||
                    !livewireInstance ||
                    typeof livewireInstance.find !== 'function'
                ) {
                    return false;
                }

                var component = livewireInstance.find(wireId);

                if (!component || typeof component.call !== 'function') {
                    return false;
                }

                component.call('submit');

                return true;
            }

            function setButtonLoading(isLoading) {
                if (!submitButtonEl) {
                    return;
                }

                if (isLoading) {
                    if (!submitButtonEl.dataset.defaultHtml) {
                        submitButtonEl.dataset.defaultHtml =
                            submitButtonEl.innerHTML;
                    }

                    submitButtonEl.disabled = true;
                    submitButtonEl.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
                    return;
                }

                submitButtonEl.disabled = false;
                if (submitButtonEl.dataset.defaultHtml) {
                    submitButtonEl.innerHTML =
                        submitButtonEl.dataset.defaultHtml;
                }
            }

            if (submitButtonEl) {
                submitButtonEl.addEventListener(
                    'click',
                    function (event) {
                        event.preventDefault();
                        event.stopPropagation();

                        if (submitButtonEl.disabled) {
                            return;
                        }

                        var errors = collectStep3ClientErrors();

                        if (errors.length) {
                            if (typeof Swal !== 'undefined' && Swal) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Data belum lengkap',
                                    html: buildErrorsHtml(errors),
                                    timer: 5000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                });
                                return;
                            }
                            console.warn(
                                'SweetAlert tidak tersedia untuk menampilkan error validasi step 3.',
                                errors,
                            );
                            return;
                        }

                        var confirmText =
                            'Apakah anda yakin ingin membuat transaksi ini?';

                        if (typeof Swal === 'undefined' || !Swal) {
                            console.warn(
                                'SweetAlert tidak tersedia untuk konfirmasi submit step 3.',
                            );
                            return;
                        }

                        Swal.fire({
                            title: 'Konfirmasi',
                            text: confirmText,
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, submit',
                            cancelButtonText: 'Batal',
                        }).then(function (result) {
                            if (!result.isConfirmed) {
                                return;
                            }

                            setButtonLoading(true);

                            var ok = callLivewireSubmit();
                            if (!ok) {
                                setButtonLoading(false);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Gagal memulai proses submit. Silakan refresh halaman.',
                                    timer: 5000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                });
                            }
                        });
                    },
                    true,
                );
            }

            var imgEl = document.getElementById('collateralPreviewImage');
            var errorEl = document.getElementById('collateralPreviewError');
            var modalEl = document.getElementById('collateralPreviewModal');

            document.addEventListener('click', function (event) {
                var thumb = event.target.closest('.collateral-thumb');

                if (!thumb || !imgEl || !modalEl) {
                    return;
                }

                var src =
                    thumb.getAttribute('data-full-url') ||
                    thumb.getAttribute('src') ||
                    '';

                if (!src) {
                    return;
                }

                if (errorEl) {
                    errorEl.classList.add('d-none');
                }

                imgEl.classList.remove('d-none');
                imgEl.src = src;

                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    var modalInstance =
                        bootstrap.Modal.getOrCreateInstance(modalEl);
                    modalInstance.show();
                }
            });

            if (imgEl) {
                imgEl.addEventListener('error', function () {
                    imgEl.classList.add('d-none');

                    if (errorEl) {
                        errorEl.classList.remove('d-none');
                    }
                });
            }
        })();
    </script>
</div>
