@extends('template.index')

@section('title')
    Gapala | Pengaturan Tarif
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

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Pengaturan Batas Approval</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pengaturan Approval</a></li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex bg-secondary-subtle">
                            <h4 class="card-title mb-0 flex-grow-1"><i class="ri-user-follow-line"></i> Pengaturan Batas Approval Gadai</h4>
                            <div class="flex-shrink-0">
                                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editApprovalModal"><i class="ri-edit-line"></i> Edit</button>
                            </div>
                        </div><!-- end card header -->
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row gy-4">
                                    @foreach($approvalRules as $rule)
                                    <div class="col-xxl-3 col-md-6">
                                        <div>
                                            <label class="form-label">
                                                {{ $rule->decision_type === 'auto' ? 'Batas Auto Approval' : 'Batas Approval ' . ucfirst($rule->required_role) }}
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <div class="form-control">
                                                    @if($rule->min_amount == 0 && $rule->max_amount > 0)
                                                        ≤ {{ number_format($rule->max_amount, 0, ',', '.') }}
                                                    @elseif($rule->max_amount == 0 && $rule->min_amount > 0)
                                                        ≥ {{ number_format($rule->min_amount, 0, ',', '.') }}
                                                    @else
                                                        {{ number_format($rule->min_amount, 0, ',', '.') }} - {{ number_format($rule->max_amount, 0, ',', '.') }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="form-text">
                                                @if($rule->decision_type === 'auto_approve')
                                                    Nominal maksimal yang otomatis tanpa perlu approval
                                                @else
                                                    Nominal maksimal yang dapat disetujui oleh {{ ucfirst($rule->required_role) }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    <div class="col-xxl-12">
                                        <div class="alert alert-info alert-dismissible alert-additional fade show" role="alert">
                                            <div class="alert-content">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 me-3">
                                                        <i class="ri-error-warning-line fs-16 align-middle"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="alert-heading">Informasi Pengaturan Approval:</h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="alert-body">
                                                <ul>
                                                    @foreach($approvalRules as $rule)
                                                        <li class="fs-16">
                                                            @if($rule->decision_type === 'auto')
                                                                Transaksi di bawah Rp {{ number_format($rule->max_amount, 0, ',', '.') }} akan disetujui otomatis
                                                            @else
                                                                Transaksi antara
                                                                @if($rule->min_amount == 0 && $rule->max_amount > 0)
                                                                    ≤ {{ number_format($rule->max_amount, 0, ',', '.') }}
                                                                @elseif($rule->max_amount == 0 && $rule->min_amount > 0)
                                                                    ≥ {{ number_format($rule->min_amount, 0, ',', '.') }}
                                                                @else
                                                                    {{ number_format($rule->min_amount, 0, ',', '.') }} - {{ number_format($rule->max_amount, 0, ',', '.') }}
                                                                @endif
                                                                memerlukan approval {{ ucfirst($rule->required_role) }}
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--end row-->

        </div> <!-- container-fluid -->
    </div>

    <!-- Modal Edit Approval -->
    <div id="editApprovalModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 overflow-hidden">
                <div class="modal-header p-3">
                    <h4 class="card-title mb-0">Edit Batas Approval Gadai</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editApprovalForm">
                        @csrf
                        @method('PUT')

                        @foreach($approvalRules as $rule)
                        <input type="hidden" name="rules[{{ $loop->index }}][id]" value="{{ $rule->id }}">
                        <input type="hidden" name="rules[{{ $loop->index }}][decision_type]" value="{{ $rule->decision_type }}">

                        <div class="mb-3">
                            <label class="form-label">
                                {{ $rule->decision_type === 'auto' ? 'Batas Auto Approval' : 'Batas Approval ' . ucfirst($rule->required_role) }}
                            </label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <label class="form-label" for="min_amount">Minimal transaksi</label>
                                    <input type="number" name="rules[{{ $loop->index }}][min_amount]" class="form-control" value="{{ $rule->min_amount }}" placeholder="Min Amount" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label" for="max_amount">Maksimal transaksi</label>
                                    <input type="number" name="rules[{{ $loop->index }}][max_amount]" class="form-control" value="{{ $rule->max_amount }}" placeholder="Max Amount" required>
                                </div>
                                @if($rule->decision_type !== 'auto')
                                <div class="col-4">
                                    <label class="form-label">Memerlukan Approval</label>
                                    <select name="rules[{{ $loop->index }}][required_role]" class="form-select">
                                        <!-- Option Auto Approve selalu muncul -->
                                        <option value="auto" {{ is_null($rule->required_role) ? 'selected' : '' }}>Auto Approve</option>

                                        <!-- Option Role -->
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ $rule->required_role === $role->name ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#editApprovalForm').on('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Apakah anda yakin ingin menyimpan perubahan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: '{{ route("line-approval.update") }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menyimpan...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function(res) {
                        if(res.success){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error ' + xhr.status,
                            html: `<pre style="text-align:left; font-size:12px">${xhr.responseText}</pre>`
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
