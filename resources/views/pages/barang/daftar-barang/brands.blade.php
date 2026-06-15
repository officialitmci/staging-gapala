@extends('template.index')

@section('title')
    Gapala | Brands - {{ ucfirst($category->name) }}
@endsection

@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Brands - {{ ucfirst($category->name) }}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('item.index') }}">Barang</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('items.categories') }}">Categories</a></li>
                                <li class="breadcrumb-item active">{{ ucfirst($category->name) }}</li>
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
                                <h5 class="card-title mb-0 flex-grow-1">All Brands in {{ ucfirst($category->name) }}</h5>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('items.categories') }}" class="btn btn-secondary">
                                        <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                                    </a>
                                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                                        <i class="ri-add-line align-bottom me-1"></i> Tambah Brand
                                    </a>
                                    <a class="btn btn-success" data-bs-toggle="collapse" href="#collapseExample"><i class="ri-filter-2-line align-bottom"></i> Filters</a>
                                </div>
                            </div>
                            <div class="collapse" id="collapseExample">
                                <div class="row row-cols-1 mt-3 g-3">
                                    <div class="col">
                                        <h6 class="text-uppercase fs-12 mb-2">Search</h6>
                                        <input type="text" class="form-control" placeholder="Search brand name" autocomplete="off" id="searchBrandList">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row" id="brand-grid">
                                @forelse($brands as $brand)
                                    <a href="{{ route('items.brand-items', ['brand_id' => $brand->id]) }}" class="col-xl-3 col-lg-4 col-sm-6">
                                        <div class="card explore-box card-animate">
                                            <div class="card-body">
                                                <p class="fw-medium mb-1 d-flex align-items-center justify-content-between">
                                                    <span class="text-muted">Brand</span>
                                                    <button class="btn btn-sm btn-outline-danger delete-brand-btn" data-brand-id="{{ $brand->id }}" data-brand-name="{{ $brand->name }}"><i class="ri-delete-bin-line align-bottom"></i></button>
                                                </p>
                                                <h5 class="mb-1">
                                                    <p
                                                       class="fs-15 mb-0">
                                                        {{ ucfirst($brand->name) }}
                                                    </p>
                                                </h5>
                                                <div class="d-flex align-items-center justify-content-between mt-3">
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-light text-body">
                                                            {{ $items_count[$brand->id] ?? 0 }} Items
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                        @empty
                                        <div class="col-12">
                                            <div class="text-center py-5">
                                                <div class="mb-3">
                                                    <i class="ri-price-tag-3-line fs-1 text-muted"></i>
                                                </div>
                                                <h5 class="text-muted">No Brands Found</h5>
                                                <p class="text-muted">There are no brands available for this category at the moment.</p>
                                                <a href="{{ route('items.categories') }}" class="btn btn-primary">
                                                    <i class="ri-arrow-left-line me-1"></i> Back to Categories
                                                </a>
                                            </div>
                                        </div>
                                    @endforelse
                            </div>
                            <!-- No search results message -->
                            <div id="no-search-results" class="col-12 text-center py-5" style="display: none;">
                                <div class="mb-3">
                                    <i class="ri-search-2-line fs-1 text-muted"></i>
                                </div>
                                <h5 class="text-muted">No Brands Found</h5>
                                <p class="text-muted">Try adjusting your search term.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Brand Modal -->
        <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addBrandModalLabel">Tambah Brand Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addBrandForm">
                            @csrf
                            <div class="mb-3">
                                <label for="categoryDisplay" class="form-label">Category</label>
                                <input type="text" class="form-control" id="categoryDisplay" value="{{ ucfirst($category->name) }}" readonly>
                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                            </div>
                            <div class="mb-3">
                                <label for="brandName" class="form-label">Nama Brand</label>
                                <input type="text" class="form-control" id="brandName" name="name" placeholder="Masukkan nama brand" required autocomplete="off">
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" id="submitBrandBtn" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchBrandList');
            const brandGrid = document.getElementById('brand-grid');
            const brandCards = brandGrid.querySelectorAll('.explore-box');
            const noSearchResults = document.getElementById('no-search-results');

            searchInput.addEventListener('keyup', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                let visibleCount = 0;

                brandCards.forEach(function(card) {
                    const brandNameElement = card.querySelector('h5 p');
                    const brandName = brandNameElement ? brandNameElement.textContent.toLowerCase() : '';
                    const colElement = card.closest('[class*="col-"]');

                    if (colElement) {
                        if (brandName.includes(searchTerm)) {
                            colElement.style.display = 'block';
                            visibleCount++;
                        } else {
                            colElement.style.display = 'none';
                        }
                    }
                });

                // Show/hide no results message
                if (visibleCount === 0 && searchTerm !== '') {
                    noSearchResults.style.display = 'block';
                } else {
                    noSearchResults.style.display = 'none';
                }
            });

            // Handle brand form submission
            const addBrandForm = document.getElementById('addBrandForm');

            console.log('Form element:', addBrandForm);

            if (addBrandForm) {
                const submitBtn = addBrandForm.querySelector('#submitBrandBtn');
                console.log('Submit button:', submitBtn);

                addBrandForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Form submitted');

                    const formData = new FormData(this);
                    const originalText = submitBtn.innerHTML;

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="ri-loader-4-line align-bottom me-1"></i> Menyimpan...';

                    const routeUrl = '{{ route("brands.store") }}';
                    console.log('Submitting to:', routeUrl);
                    console.log('Form data:', Object.fromEntries(formData));

                    fetch(routeUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.status === 'success') {
                            // Close the modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('addBrandModal'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message,
                                confirmButtonColor: '#0ab39c',
                            }).then(() => {
                                location.reload();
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
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat menyimpan data',
                            confirmButtonColor: '#f06548',
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
                });
            } else {
                console.error('Form not found');
            }

            // Reset form when modal is hidden
            const addBrandModal = document.getElementById('addBrandModal');
            if (addBrandModal) {
                addBrandModal.addEventListener('hidden.bs.modal', function() {
                    const form = document.getElementById('addBrandForm');
                    if (form) {
                        form.reset();
                    }
                });

                // Ensure modal is properly initialized
                const modalInstance = bootstrap.Modal.getOrCreateInstance(addBrandModal);
                console.log('Modal instance:', modalInstance);
            }

            // Handle delete brand button clicks
            const deleteBrandBtns = document.querySelectorAll('.delete-brand-btn');

            deleteBrandBtns.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const brandId = this.getAttribute('data-brand-id');
                    const brandName = this.getAttribute('data-brand-name');

                    Swal.fire({
                        title: 'Hapus Brand?',
                        text: `Apakah Anda yakin ingin menghapus brand "${brandName}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f06548',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const routeUrl = `{{ route('brands.destroy', ':id') }}`.replace(':id', brandId);

                            fetch(routeUrl, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                }
                            })
                            .then(response => {
                                if (!response.ok) {
                                    return response.json().then(data => {
                                        throw new Error(data.message || 'Network response was not ok');
                                    });
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                    }).then(() => {
                                        location.reload();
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
                                    text: error.message || 'Terjadi kesalahan saat menghapus brand',
                                    confirmButtonColor: '#f06548',
                                });
                            });
                        }
                    });
                });
            });
        });
    </script>
@endpush
