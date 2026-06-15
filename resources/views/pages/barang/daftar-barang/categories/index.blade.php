@extends("template.index")

@section("title")
    Gapala | Categories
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
                        <h4 class="mb-sm-0">Kategori</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route("item.index") }}">
                                        Barang
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Kategori</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">
                                    Semua Kategori
                                </h5>
                                <div class="d-flex gap-2">
                                    <a
                                        href="{{ route("items.categories.add") }}"
                                        class="btn btn-primary"
                                    >
                                        <i
                                            class="ri-add-line align-bottom me-1"
                                        ></i>
                                        Tambah Kategori
                                    </a>
                                    {{-- <a class="btn btn-success" data-bs-toggle="collapse" href="#collapseExample"><i class="ri-filter-2-line align-bottom"></i> Filters</a> --}}
                                    <button
                                        class="btn btn-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#importModal"
                                    >
                                        <i class="ri-import-line"></i>
                                        Import
                                    </button>
                                    <a
                                        href="{{ asset("assets/file/template-import.xlsx") }}"
                                        class="btn btn-success"
                                        title="Download Template"
                                        download
                                    >
                                        <i class="ri-download-2-fill"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="collapse" id="collapseExample">
                                <div class="row row-cols-1 mt-3 g-3">
                                    <div class="col">
                                        <h6 class="text-uppercase fs-12 mb-2">
                                            Search
                                        </h6>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Search category name"
                                            autocomplete="off"
                                            id="searchCategoryList"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row" id="category-grid">
                                @forelse ($categories as $category)
                                    <div class="col-xl-3 col-lg-4 col-sm-6">
                                        <div
                                            class="card explore-box card-animate"
                                        >
                                            <div class="explore-place-bid-img">
                                                <img
                                                    src="{{ asset($category->image) }}"
                                                    alt="{{ $category->name }}"
                                                    class="card-img-top explore-img"
                                                    onerror="
                                                        this.src =
                                                            '{{ asset("assets/images/defaults/Image-not-found.png") }}'
                                                    "
                                                />
                                                <div class="bg-overlay"></div>
                                                <div
                                                    class="place-bid-btn w-100 h-100 d-flex flex-column justify-content-center"
                                                >
                                                    {{-- <a href="{{ route('categories.edit', $category->id) }}" title="Edit Category" class="btn btn-sm btn-outline-light mb-auto ms-auto mt-1 me-1"><i class="ri-edit-line"></i></a> --}}
                                                    <a
                                                        href="{{ route("categories.show", $category->id) }}"
                                                        title="Detail Category"
                                                        class="btn btn-sm btn-outline-light mb-auto ms-auto mt-1 me-1"
                                                    >
                                                        <i
                                                            class="ri-eye-line"
                                                        ></i>
                                                    </a>
                                                    <div class="h-50">
                                                        <div
                                                            class="d-flex justify-content-center"
                                                        >
                                                            @if ($category->is_gold == 1)
                                                                <a
                                                                    href="{{ route("items.category-items", ["category_name" => $category->name]) }}"
                                                                    class="btn btn-success"
                                                                >
                                                                    View Items
                                                                </a>
                                                            @elseif ($category->is_vehicle == 1)
                                                            @else
                                                                <a
                                                                    href="{{ route("items.brands", ["category_name" => $category->name]) }}"
                                                                    class="btn btn-success"
                                                                >
                                                                    View Brands
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <p class="fw-medium mb-1">
                                                    <span class="text-muted">
                                                        Kategori
                                                    </span>
                                                </p>
                                                <h5 class="mb-1">
                                                    <a
                                                        href="{{ route("items.brands", ["category_name" => $category->name]) }}"
                                                        class="fs-15 mb-0"
                                                    >
                                                        {{ ucfirst($category->name) }}
                                                    </a>
                                                </h5>
                                                <div
                                                    class="d-flex align-items-center justify-content-between mt-3"
                                                    style="
                                                        border-top: 2px dotted
                                                            #dee2e6;
                                                        padding-top: 12px;
                                                    "
                                                >
                                                    <span
                                                        class="badge bg-light text-body"
                                                    >
                                                        @if ($category->is_gold == 1)
                                                            {{ $category->goldItems()->count() }}
                                                            Items
                                                        @else
                                                            {{ $category->brands()->count() }}
                                                            Brands
                                                        @endif
                                                    </span>

                                                    <span
                                                        class="badge {{ $category->is_active ? "bg-success" : "bg-danger" }}"
                                                    >
                                                        {{ $category->is_active ? "Active" : "Inactive" }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <div class="mb-3">
                                                <i
                                                    class="ri-folder-line fs-1 text-muted"
                                                ></i>
                                            </div>
                                            <h5 class="text-muted">
                                                No Categories Found
                                            </h5>
                                            <p class="text-muted">
                                                There are no categories
                                                available at the moment.
                                            </p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <!-- No search results message -->
                            <div
                                id="no-search-results"
                                class="text-center py-5"
                                style="display: none"
                            >
                                <div class="mb-3">
                                    <i
                                        class="ri-search-2-line fs-1 text-muted"
                                    ></i>
                                </div>
                                <h5 class="text-muted">No Categories Found</h5>
                                <p class="text-muted">
                                    Try adjusting your search term.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Modal Import --}}
            <div
                class="modal fade"
                id="importModal"
                tabindex="-1"
                aria-hidden="true"
            >
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <form id="importForm" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="ri-upload-cloud-2-line me-1"></i>
                                    Import Data Barang
                                </h5>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                ></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">
                                        File Excel (.xlsx)
                                    </label>
                                    <input
                                        type="file"
                                        name="file"
                                        class="form-control"
                                        accept=".xlsx,.xls"
                                        required
                                    />
                                </div>

                                <small class="text-muted">
                                    ⚠️ Data yang sama akan
                                    <b>di-replace</b>
                                    <br />
                                    ❌ Category tidak bisa diubah
                                </small>
                            </div>

                            <div class="modal-footer">
                                <button
                                    type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-info">
                                    <i class="ri-upload-2-line me-1"></i>
                                    Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchCategoryList');
            const categoryGrid = document.getElementById('category-grid');
            const categoryCards = categoryGrid.querySelectorAll('.explore-box');
            const noSearchResults =
                document.getElementById('no-search-results');

            searchInput.addEventListener('keyup', function (e) {
                const searchTerm = e.target.value.toLowerCase();
                let visibleCount = 0;

                console.log(searchTerm);

                categoryCards.forEach(function (card) {
                    const categoryName = card
                        .querySelector('h5 a')
                        .textContent.toLowerCase();
                    const colElement = card.closest('[class*="col-"]');

                    if (colElement) {
                        if (categoryName.includes(searchTerm)) {
                            colElement.style.display = 'block';
                            visibleCount++;
                        } else {
                            colElement.style.display = 'none';
                        }
                    }
                });

                if (visibleCount === 0 && searchTerm !== '') {
                    noSearchResults.style.display = 'block';
                } else {
                    noSearchResults.style.display = 'none';
                }
            });
        });
    </script>
    <script>
        document
            .getElementById('importForm')
            .addEventListener('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);

                fetch('{{ route("items.import") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: formData,
                })
                    .then((res) => res.json())
                    .then((res) => {
                        if (res.status === 'success') {
                            alert(res.message);
                            location.reload();
                        } else {
                            alert(res.message);
                        }
                    })
                    .catch(() => alert('Gagal import data'));
            });
    </script>
@endpush
