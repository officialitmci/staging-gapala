@extends("template.index")

@section("title")
    Gapala | Detail Kategori Barang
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
                        <h4 class="mb-sm-0">Detail Kategori</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route("item.index") }}">
                                        Barang
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route("category.index") }}">
                                        Kategori
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Detail</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Category Image Card -->
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Gambar Kategori</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <img
                                    src="{{ asset($category->image) }}"
                                    alt="{{ $category->name }}"
                                    class="img-fluid rounded mb-3"
                                    style="
                                        max-height: 300px;
                                        object-fit: contain;
                                    "
                                    onerror="this.src='{{ asset('assets/images/defaults/Image-not-found.png') }}'"
                                />
                                <h5 class="mb-1">
                                    {{ ucfirst($category->name) }}
                                </h5>
                                <div class="mt-3">
                                    <span
                                        class="badge {{ $category->is_active ? "bg-success" : "bg-danger" }} fs-13"
                                    >
                                        {{ $category->is_active ? "Active" : "Inactive" }}
                                    </span>
                                    @if ($category->is_gold)
                                        <span
                                            class="badge bg-warning text-dark fs-13"
                                        >
                                            <i class="ri-vip-crown-fill"></i>
                                            Gold
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats Card -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="d-flex align-items-center justify-content-center avatar-sm bg-primary bg-opacity-10 rounded-circle"
                                >
                                    <i
                                        class="ri-store-2-line text-primary fs-20"
                                    ></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ $brandsCount }}</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        Total Brands
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="d-flex align-items-center justify-content-center avatar-sm bg-success bg-opacity-10 rounded-circle"
                                >
                                    <i
                                        class="ri-bar-chart-grouped-line text-success fs-20"
                                    ></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">
                                        {{ $grades->count() }}
                                    </h6>
                                    <p class="text-muted mb-0 fs-13">
                                        Total Grades
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div
                                    class="d-flex align-items-center justify-content-center avatar-sm bg-info bg-opacity-10 rounded-circle"
                                >
                                    <i
                                        class="ri-percent-line text-info fs-20"
                                    ></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">
                                        {{ strtolower($category->tipe_perhitungan_bunga) === "frekuensi" ? $frequencyInterestRates->count() : $loanInterestRates->count() }}
                                    </h6>
                                    <p class="text-muted mb-0 fs-13">
                                        Suku Bunga
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Details Card -->
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">
                                    Informasi Kategori
                                </h5>
                                <div class="d-flex gap-2">
                                    <a
                                        href="{{ route("categories.edit", $category->id) }}"
                                        class="btn btn-primary btn-sm"
                                    >
                                        <i
                                            class="ri-edit-line align-bottom me-1"
                                        ></i>
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="
                                            deleteCategory(
                                                {{ $category->id }},
                                                {{ $brandsCount }},
                                            )
                                        "
                                    >
                                        <i
                                            class="ri-delete-bin-line align-bottom me-1"
                                        ></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table
                                    class="table table-borderless table-nowrap align-middle mb-0"
                                >
                                    <tbody>
                                        <tr>
                                            <td
                                                style="width: 35%"
                                                class="fw-medium"
                                            >
                                                Nama Kategori
                                            </td>
                                            <td>
                                                {{ ucfirst($category->name) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Status</td>
                                            <td>
                                                <span
                                                    class="badge {{ $category->is_active ? "bg-success" : "bg-danger" }}"
                                                >
                                                    {{ $category->is_active ? "Active" : "Inactive" }}
                                                </span>
                                            </td>
                                        </tr>
                                        {{--
                                            <tr>
                                            <td class="fw-medium">Tipe Kategori</td>
                                            <td>
                                            @if($category->is_gold)
                                            <span class="badge bg-warning text-dark">
                                            <i class="ri-vip-crown-fill"></i> Gold Category
                                            </span>
                                            @else
                                            <span class="badge bg-secondary">Regular</span>
                                            @endif
                                            </td>
                                            </tr>
                                        --}}
                                        <tr>
                                            <td class="fw-medium">
                                                Tipe Perhitungan Bunga
                                            </td>
                                            <td>
                                                @if ($category->tipe_perhitungan_bunga)
                                                    <span class="badge bg-info">
                                                        {{ ucfirst($category->tipe_perhitungan_bunga) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Patok Taksiran Max
                                            </td>
                                            <td>
                                                @if ($category->patok_taksiran_max_percentage)
                                                    <span
                                                        class="text-primary fw-bold"
                                                    >
                                                        {{ number_format($category->patok_taksiran_max_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Plafon Pinjaman Max
                                            </td>
                                            <td>
                                                @if ($category->plafon_pinjaman_max_percentage)
                                                    <span
                                                        class="text-success fw-bold"
                                                    >
                                                        {{ number_format($category->plafon_pinjaman_max_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Biaya Admin
                                            </td>
                                            <td>
                                                @if ($category->biaya_admin_percentage)
                                                    <span
                                                        class="text-warning fw-bold"
                                                    >
                                                        {{ number_format($category->biaya_admin_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Biaya Asuransi
                                            </td>
                                            <td>
                                                @if ($category->biaya_asuransi_percentage)
                                                    <span
                                                        class="text-info fw-bold"
                                                    >
                                                        {{ number_format($category->biaya_asuransi_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Denda Pelunasan
                                            </td>
                                            <td>
                                                @if ($category->denda_keterlambatan_percentage)
                                                    <span
                                                        class="text-danger fw-bold"
                                                    >
                                                        {{ number_format($category->denda_keterlambatan_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Denda Perpanjangan
                                            </td>
                                            <td>
                                                @if ($category->denda_keterlambatan_perpanjangan_percentage)
                                                    <span
                                                        class="text-danger fw-bold"
                                                    >
                                                        {{ number_format($category->denda_keterlambatan_perpanjangan_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Biaya Lelang
                                            </td>
                                            <td>
                                                @if ($category->biaya_lelang_percentage)
                                                    <span
                                                        class="text-secondary fw-bold"
                                                    >
                                                        {{ number_format($category->biaya_lelang_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Biaya Titip Barang Jaminan
                                            </td>
                                            <td>
                                                @if ($category->biaya_titip_percentage)
                                                    <span
                                                        class="text-secondary fw-bold"
                                                    >
                                                        {{ number_format($category->biaya_titip_percentage, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Dibuat Oleh
                                            </td>
                                            <td>
                                                @if ($category->creator)
                                                    {{ $category->creator->name ?? "-" }}
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Diperbarui Oleh
                                            </td>
                                            <td>
                                                @if ($category->updater)
                                                    {{ $category->updater->name ?? "-" }}
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Tanggal Dibuat
                                            </td>
                                            <td>
                                                {{ $category->created_at ? $category->created_at->format("d M Y, H:i") : "-" }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">
                                                Terakhir Diperbarui
                                            </td>
                                            <td>
                                                {{ $category->updated_at ? $category->updated_at->format("d M Y, H:i") : "-" }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Grades Card -->
                    @if ($grades->count() > 0)
                        <div class="card">
                            <div class="card-header border-0">
                                <h5 class="card-title mb-0">
                                    <i
                                        class="ri-bar-chart-grouped-line me-1"
                                    ></i>
                                    Daftar Grade
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-nowrap align-middle mb-0"
                                    >
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center">
                                                    Grade
                                                </th>
                                                <th>Title</th>
                                                <th class="text-end">
                                                    HPS (%)
                                                </th>
                                                <th class="text-center">
                                                    Default
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($grades as $grade)
                                                <tr>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge bg-primary fs-13"
                                                        >
                                                            {{ $grade->name }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $grade->title }}
                                                    </td>
                                                    <td class="text-end">
                                                        @if ($grade->hps_percentage)
                                                            <span
                                                                class="fw-bold"
                                                            >
                                                                {{ number_format($grade->hps_percentage, 2) }}%
                                                            </span>
                                                        @else
                                                            <span
                                                                class="text-muted"
                                                            >
                                                                -
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($grade->is_default)
                                                            <span
                                                                class="badge bg-success"
                                                            >
                                                                Ya
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary"
                                                            >
                                                                Tidak
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Loan Interest Rates Card -->
                    @if (strtolower($category->tipe_perhitungan_bunga) === "frekuensi")
                        @if ($frequencyInterestRates->count() > 0)
                            <div class="card">
                                <div class="card-header border-0">
                                    <h5 class="card-title mb-0">
                                        <i class="ri-percent-line me-1"></i>
                                        Suku Bunga Pinjaman (Frekuensi)
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-nowrap align-middle mb-0"
                                        >
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center">
                                                        No
                                                    </th>
                                                    <th class="text-end">
                                                        Suku Bunga (%)
                                                    </th>
                                                    <th class="text-center">
                                                        Durasi (Hari)
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($frequencyInterestRates as $index => $rate)
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $index + 1 }}
                                                        </td>
                                                        <td class="text-end">
                                                            <span
                                                                class="fw-bold text-success"
                                                            >
                                                                {{ number_format($rate->rate, 2) }}%
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge bg-info"
                                                            >
                                                                {{ $rate->duration_days }}
                                                                Hari
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        @if ($loanInterestRates->count() > 0)
                            <div class="card">
                                <div class="card-header border-0">
                                    <h5 class="card-title mb-0">
                                        <i class="ri-percent-line me-1"></i>
                                        Suku Bunga Pinjaman
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-nowrap align-middle mb-0"
                                        >
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center">
                                                        No
                                                    </th>
                                                    <th class="text-end">
                                                        Suku Bunga (%)
                                                    </th>
                                                    <th class="text-center">
                                                        Durasi (Hari)
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($loanInterestRates as $index => $rate)
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $index + 1 }}
                                                        </td>
                                                        <td class="text-end">
                                                            <span
                                                                class="fw-bold text-success"
                                                            >
                                                                {{ number_format($rate->rate, 2) }}%
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge bg-info"
                                                            >
                                                                {{ $rate->duration_days }}
                                                                Hari
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Form -->
    <form
        id="deleteCategoryForm"
        action="{{ route("categories.destroy", $category->id) }}"
        method="POST"
        style="display: none"
    >
        @csrf
        @method("DELETE")
    </form>

    @push('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @endpush

    <script>
        function deleteCategory(categoryId, brandsCount) {
            if (brandsCount > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Dapat Menghapus',
                    text: 'Tidak bisa menghapus kategori karena ada brand yang terhubung',
                    confirmButtonColor: '#f06548',
                });
                return;
            }

            Swal.fire({
                title: 'Hapus Kategori',
                text: 'Apakah Anda yakin ingin menghapus kategori ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f06548',
                cancelButtonColor: '#74788d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = event.target.closest('button');
                    const originalText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menghapus...';

                    fetch('{{ route("categories.destroy", $category->id) }}', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message,
                                confirmButtonColor: '#0ab39c',
                            }).then(() => {
                                window.location.href = '{{ route('category.index') }}';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message,
                                confirmButtonColor: '#f06548',
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat menghapus kategori',
                            confirmButtonColor: '#f06548',
                        });
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    });
                }
            });
        }
    </script>
@endsection
