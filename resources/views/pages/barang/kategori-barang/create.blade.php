@extends('template.index')

@section('title')
    Gapala | Tambah Kategori Barang
@endsection

@push('css')
<!--datatable css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<style>
    #imageArea {
        min-height: 300px;
        max-height: 500px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #imageArea:hover {
        background-color: var(--bs-primary-bg-subtle);
    }

    #imagePreview {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 12px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    #removeImageBtn {
        z-index: 10;
    }

    .btn-add:disabled {
            background-color: #adb5bd !important;
            border-color: #adb5bd !important;
            cursor: not-allowed;
        }

        .btn-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            font-size: 20px;
            padding: 0;
        }

        /* Payout Ratio Section Styles */
        .payout-ratio-section {
            transition: all 0.3s ease-in-out;
            overflow: hidden;
        }

        .payout-ratio-section.hidden {
            max-height: 0;
            opacity: 0;
            margin: 0;
            padding: 0;
            visibility: hidden;
        }

        .payout-ratio-section.visible {
            max-height: 1000px;
            opacity: 1;
            visibility: visible;
        }

        /* Bunga Section Styles */
        #bunga-tenor-section {
            transition: all 0.3s ease-in-out;
        }

        #bunga-tenor-section.hidden {
            display: none;
        }

        #bunga-frekuensi-section {
            transition: all 0.3s ease-in-out;
        }

        #bunga-frekuensi-section.hidden {
            display: none;
        }

        .payout-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }

        .payout-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 16px;
        }

        .payout-header .icon {
            font-size: 20px;
            margin-right: 8px;
        }

        .payout-card {
            border: 1px solid #e0e0e0;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .payout-card .card-body {
            padding: 20px;
        }

        .payout-info {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .payout-info p {
            margin: 0;
            font-size: 14px;
            color: #495057;
        }

        .payout-info p strong {
            color: #667eea;
        }

        .interest-rate-item {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
            position: relative;
        }

        .interest-rate-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .interest-rate-item .item-number {
            position: absolute;
            top: -10px;
            left: -10px;
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .interest-rate-item .form-label {
            font-weight: 500;
            color: #495057;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .interest-rate-item .input-group {
            margin-bottom: 12px;
        }

        .interest-rate-item .input-group:last-child {
            margin-bottom: 0;
        }

        .interest-rate-item .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
            font-weight: 500;
        }

        .interest-rate-item .form-control {
            border-color: #dee2e6;
            transition: all 0.2s ease;
        }

        .interest-rate-item .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .interest-rates-list {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .interest-rates-list::-webkit-scrollbar {
            width: 6px;
        }

        .interest-rates-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .interest-rates-list::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 3px;
        }

        .interest-rates-list::-webkit-scrollbar-thumb:hover {
            background: #5a6fd6;
        }

        .btn-add-interest {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-add-interest:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-remove-interest {
            background-color: #dc3545;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-remove-interest:hover {
            background-color: #c82333;
            color: white;
            transform: scale(1.05);
        }

        .empty-interest-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-interest-state i {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .empty-interest-state p {
            font-size: 15px;
            margin: 0;
        }

        /* Type Selection Dropdown Styles */
        .type-selection-wrapper {
            margin-bottom: 20px;
        }

        .type-selection-wrapper .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .type-selection-wrapper .form-select {
            padding: 12px 16px;
            border-radius: 8px;
            border: 2px solid #dee2e6;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: white;
        }

        .type-selection-wrapper .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        .type-badge-frekuensi {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .type-badge-tenor {
            background-color: #f8d7da;
            color: #721c24;
        }


        /* Input Validation Styles */
        .input-percentage {
            /* HTML5 validation handles min/max via attributes */
        }

        .input-days {
            /* HTML5 validation handles min/max via attributes */
        }

        .form-control:invalid {
            border-color: #dc3545 !important;
        }

        /* Remove green border for valid fields to match template */
        .form-control:valid {
            border-color: var(--bs-border-color) !important;
        }

        /* Error Message Styles */
        .validation-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .validation-error.show {
            display: block;
        }

        /* Dark Theme Styles */
        [data-bs-theme="dark"] .interest-rate-item {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
        }

        [data-bs-theme="dark"] .interest-rate-item .form-label {
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .interest-rate-item .input-group-text {
            background-color: var(--bs-tertiary-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .interest-rate-item .form-control {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .interest-rate-item .form-control:focus {
            background-color: var(--bs-body-bg);
            border-color: #667eea;
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .payout-info {
            background-color: var(--bs-tertiary-bg);
            border-left-color: #667eea;
        }

        [data-bs-theme="dark"] .payout-info p {
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .payout-info p strong {
            color: #8b9cf5;
        }

        [data-bs-theme="dark"] .type-selection-wrapper .form-label {
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .type-selection-wrapper .form-select {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .interest-rates-list::-webkit-scrollbar-track {
            background: var(--bs-tertiary-bg);
        }

        [data-bs-theme="dark"] .empty-interest-state {
            color: var(--bs-secondary-color);
        }

        /* Grade Section Styles */
        .grade-item {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 24px 16px 16px 16px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
            position: relative;
        }

        .grade-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .grade-item .grade-badge {
            position: absolute;
            top: -12px;
            left: 16px;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
            z-index: 10;
        }

        .grade-item .form-label {
            font-weight: 500;
            color: #495057;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .grade-item .input-group {
            margin-bottom: 12px;
        }

        .grade-item .input-group:last-child {
            margin-bottom: 0;
        }

        .grade-item .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
            font-weight: 500;
        }

        .grade-item .form-control {
            border-color: #dee2e6;
            transition: all 0.2s ease;
        }

        .grade-item .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .grade-item .form-control.is-invalid {
            border-color: #dc3545;
        }

        .grades-list {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .grades-list::-webkit-scrollbar {
            width: 6px;
        }

        .grades-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .grades-list::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 3px;
        }

        .grades-list::-webkit-scrollbar-thumb:hover {
            background: #5a6fd6;
        }

        .btn-add-grade {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-add-grade:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-add-grade:disabled {
            background-color: #adb5bd;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        .btn-remove-grade {
            background-color: #dc3545;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-remove-grade:hover {
            background-color: #c82333;
            color: white;
            transform: scale(1.05);
        }

        .empty-grade-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-grade-state i {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .empty-grade-state p {
            font-size: 15px;
            margin: 0;
        }

        .grade-validation-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .grade-validation-error.show {
            display: block;
        }

        /* Dark Theme Styles for Grade Section */
        [data-bs-theme="dark"] .grade-item {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
        }

        [data-bs-theme="dark"] .grade-item .form-label {
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .grade-item .input-group-text {
            background-color: var(--bs-tertiary-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .grade-item .form-control {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .grade-item .form-control:focus {
            background-color: var(--bs-body-bg);
            border-color: #667eea;
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .grades-list::-webkit-scrollbar-track {
            background: var(--bs-tertiary-bg);
        }

        [data-bs-theme="dark"] .empty-grade-state {
            color: var(--bs-secondary-color);
        }
    </style>
@endpush

@section('main')
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Kategori Barang</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Kategori Barang</a></li>
                                        <li class="breadcrumb-item active">Tambah Kategori</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0">Input Data Kategori Barang</h4>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="categoryForm" enctype="multipart/form-data">
                                        <div class="live-preview">
                                            <div class="row gy-4">
                                            <!-- Card 1: Gambar dan Nama Kategori -->
                                            <div class="col-lg-12">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0">Informasi Dasar</h4>
                                                    </div><!-- end card header -->
                                                    <div class="card-body">
                                                        <!-- Gambar Upload -->
                                                        <div class="mb-4">
                                                            <label class="form-label">Gambar (Optional)</label>
                                                            <div class="card">
                                                                <div class="card-body p-0">
                                                                    <div class="area border-dashed border-primary-subtle rounded p-5 cursor-pointer" id="imageArea">
                                                                        <input type="file" id="imageInput" name="image" accept="image/*" hidden>
                                                                        <div class="dz-message text-center" id="imagePlaceholder">
                                                                            <div class="mb-3">
                                                                                <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                                                            </div>
                                                                            <h4>Seret file ke sini atau klik untuk mengunggah.</h4>
                                                                        </div>
                                                                        <img id="imagePreview" class="d-none" />
                                                                        <button type="button" id="removeImageBtn" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 d-none">
                                                                            <i class="ri-delete-bin-line"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- Nama Kategori -->
                                                        <div>
                                                            <label for="name" class="form-label">Nama Kategori</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama kategori" required>
                                                            </div>
                                                        </div>

                                                        <!-- Status Aktif -->
                                                        <div class="mt-3">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                                                <label class="form-check-label" for="is_active">
                                                                    Aktif
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <!-- Status Emas -->
                                                        <div class="mt-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input category-type-checkbox" type="checkbox" id="is_gold" name="is_gold" value="1">
                                                                <label class="form-check-label" for="is_gold">
                                                                    Kategori Emas
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <!-- Status Kendaraan -->
                                                        <div class="mt-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input category-type-checkbox" type="checkbox" id="is_vehicle" name="is_vehicle" value="1">
                                                                <label class="form-check-label" for="is_vehicle">
                                                                    Kendaraan
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card 2: Informasi Biaya dan Denda -->
                                            <div class="col-lg-12">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0">Informasi Biaya & Denda</h4>
                                                    </div><!-- end card header -->
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="patok_taksiran_max_percentage" class="form-label">Patok Taksiran Max (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="patok_taksiran_max_percentage" name="patok_taksiran_max_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="plafon_pinjaman_max_percentage" class="form-label">Plafon Pinjaman Max (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="plafon_pinjaman_max_percentage" name="plafon_pinjaman_max_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="denda_keterlambatan_percentage" class="form-label">Denda Keterlambatan (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="denda_keterlambatan_percentage" name="denda_keterlambatan_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="denda_keterlambatan_perpanjangan_percentage" class="form-label">Denda Perpanjangan (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="denda_keterlambatan_perpanjangan_percentage" name="denda_keterlambatan_perpanjangan_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="biaya_admin_percentage" class="form-label">Biaya Admin (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="biaya_admin_percentage" name="biaya_admin_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 mb-4">
                                                                <div>
                                                                    <label for="biaya_asuransi_percentage" class="form-label">Biaya Asuransi (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="biaya_asuransi_percentage" name="biaya_asuransi_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 mb-4">
                                                                <div>
                                                                    <label for="biaya_lelang_percentage" class="form-label">Biaya Lelang Barang Jaminan (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="biaya_lelang_percentage" name="biaya_lelang_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 mb-4">
                                                                <div>
                                                                    <label for="biaya_titip_percentage" class="form-label">Biaya Penitipan Barang Jaminan (%)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control input-percentage" id="biaya_titip_percentage" name="biaya_titip_percentage" placeholder="0" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card 3: Konfigurasi Bunga -->
                                            <div class="col-lg-12">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0">Konfigurasi Bunga</h4>
                                                    </div><!-- end card header -->
                                                    <div class="card-body">
                                                        <!-- Tipe Perhitungan Bunga Dropdown -->
                                                        <div class="mb-4">
                                                            <label for="tipe_perhitungan_bunga" class="form-label">
                                                                Tipe Perhitungan Bunga
                                                                <span id="type-badge" class="type-badge type-badge-tenor">Tenor</span>
                                                            </label>
                                                            <select class="form-select" id="tipe_perhitungan_bunga" name="tipe_perhitungan_bunga" aria-label="Tipe Perhitungan Bunga">
                                                                <option value="tenor" selected>Tenor (Berdasarkan Jangka Waktu)</option>
                                                                <option value="frekuensi">Frekuensi (Berdasarkan Periode)</option>
                                                            </select>
                                                        </div>

                                                        <!-- Bunga Pinjaman Section - Tenor Mode -->
                                                        <div id="bunga-tenor-section" class="mb-4">
                                                            <label class="form-label">Bunga Pinjaman (Tenor)</label>
                                                            <div id="bunga-wrapper">
                                                                <div class="bunga-item row align-items-end mb-2">
                                                                    <div class="col-5">
                                                                        <div class="input-group">
                                                                            <input type="number" class="form-control bunga-hari input-days" placeholder="Hari" min="1" max="365">
                                                                            <span class="input-group-text">Hari</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-5">
                                                                        <div class="input-group">
                                                                            <input type="number" class="form-control bunga-persen input-percentage" placeholder="%" min="0" max="100" step="0.01">
                                                                            <span class="input-group-text">%</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2 action-col">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Bunga Pinjaman Section - Frekuensi Mode -->
                                                        <div id="bunga-frekuensi-section" class="mb-4 hidden">
                                                            <label class="form-label">Bunga Pinjaman (Frekuensi)</label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control bunga-frekuensi-hari" placeholder="Masukkan jumlah hari" id="bunga-frekuensi-hari" min="1" max="365">
                                                                <span class="input-group-text">Hari</span>
                                                            </div>
                                                        </div>

                                                        <template id="bunga-template">
                                                            <div class="bunga-item row align-items-end mt-3 opacity-50 disabled-template">
                                                                <div class="col-5">
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control disabled input-days" placeholder="Hari" min="1" max="365">
                                                                        <span class="input-group-text">Hari</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-5">
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control disabled input-percentage" placeholder="%" min="0" max="100" step="0.01">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2 action-col">
                                                                    <button type="button" class="btn btn-success btn-circle btn-add" disabled>+</button>
                                                                </div>
                                                            </div>
                                                        </template>

                                                        <!-- Payout Ratio Section - Dynamic -->
                                                        <div id="payout-ratio-section" class="payout-ratio-section hidden">
                                                            <div class="card-header">
                                                                <h5>
                                                                    <i class="ri-percent-line icon"></i>
                                                                    Konfigurasi Rasio Pembayaran
                                                                </h5>
                                                            </div>
                                                            <div class="payout-card">
                                                                <div class="card-body">
                                                                    <div class="payout-info">
                                                                        <p>
                                                                            <strong>ℹ️ Mode Frekuensi:</strong>
                                                                            Konfigurasi tingkat bunga berdasarkan periode pembayaran yang ditentukan.
                                                                        </p>
                                                                    </div>

                                                                    <div id="interest-rates-wrapper">
                                                                        <!-- Empty State -->
                                                                        <div id="empty-interest-state" class="empty-interest-state">
                                                                            <i class="ri-add-circle-line"></i>
                                                                            <p>Belum ada konfigurasi tingkat bunga. Klik tombol di bawah untuk menambahkan.</p>
                                                                        </div>

                                                                        <!-- Interest Rates List Container -->
                                                                        <div id="interest-rates-list" class="interest-rates-list mt-3"></div>
                                                                    </div>

                                                                    <div class="mt-4">
                                                                        <button type="button" id="btn-add-interest" class="btn btn-add-interest w-100">
                                                                            <i class="ri-add-line me-2"></i>
                                                                            Tambah Tingkat Bunga
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card 4: Konfigurasi Grade (Optional) -->
                                            <div class="col-lg-12">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0">Konfigurasi Grade <span class="badge bg-info-subtle text-info ms-2">Opsional</span></h4>
                                                    </div><!-- end card header -->
                                                    <div class="card-body">
                                                        <div class="alert alert-info mb-3">
                                                            <i class="ri-information-line me-2"></i>
                                                            <small>
                                                                <strong>Informasi:</strong> Grade digunakan untuk mengelompokkan barang berdasarkan kualitas.
                                                                Grade A adalah grade tertinggi, diikuti B, C, dan D.
                                                                Persentase HPS Grade harus berurutan menurun (Grade A ≥ B ≥ C ≥ D).
                                                            </small>
                                                        </div>

                                                        <div id="grades-wrapper">
                                                            <!-- Empty State -->
                                                            <div id="empty-grade-state" class="empty-grade-state">
                                                                <i class="ri-add-circle-line"></i>
                                                                <p>Belum ada grade. Klik tombol di bawah untuk menambahkan Grade A.</p>
                                                            </div>

                                                            <!-- Grades List Container -->
                                                            <div id="grades-list" class="grades-list mt-3 pt-3"></div>
                                                        </div>

                                                        <div class="mt-4">
                                                            <button type="button" id="btn-add-grade" class="btn btn-add-grade w-100">
                                                                <i class="ri-add-line me-2"></i>
                                                                Tambah Grade
                                                            </button>
                                                        </div>

                                                        <!-- Validation Error Container -->
                                                        <div id="grade-validation-error" class="grade-validation-error mt-2"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Save Button -->
                                            <div class="col-12">
                                                <div class="d-flex justify-content-start p-3 rounded-3">
                                                    <button type="submit" class="btn btn-primary" id="btnSave"><i class="ri-save-line"></i> Simpan Data Kategori</button>
                                                </div>
                                            </div>
                                                </div>
                                                <!--end row-->
                                            </div>
                                        </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end row-->

                </div> <!-- container-fluid -->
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

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Image Upload functionality
            const imageArea = document.getElementById('imageArea');
            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');
            const imagePlaceholder = document.getElementById('imagePlaceholder');

            if (imageArea) {
                // Click to upload
                imageArea.addEventListener('click', () => {
                    imageInput.click();
                });

                // Drag and drop functionality
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    imageArea.addEventListener(eventName, preventDefaults, false);
                });

                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    imageArea.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    imageArea.addEventListener(eventName, unhighlight, false);
                });

                function highlight(e) {
                    imageArea.classList.add('bg-primary-subtle');
                }

                function unhighlight(e) {
                    imageArea.classList.remove('bg-primary-subtle');
                }

                imageArea.addEventListener('drop', handleDrop, false);

                function handleDrop(e) {
                    const dt = e.dataTransfer;
                    const files = dt.files;

                    handleFiles(files);
                }

                imageInput.addEventListener('change', function () {
                    const files = this.files;
                    handleFiles(files);
                });

                function handleFiles(files) {
                    if (files.length === 0) return;

                    const file = files[0];

                    if (!file.type.startsWith('image/')) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'File harus berupa gambar'
                        });
                        imageInput.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        imagePreview.src = e.target.result;
                        imagePreview.classList.remove('d-none');
                        imagePlaceholder.classList.add('d-none');
                        document.getElementById('removeImageBtn').classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                }

                // Remove image button functionality
                const removeImageBtn = document.getElementById('removeImageBtn');
                if (removeImageBtn) {
                    removeImageBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        e.preventDefault();

                        imageInput.value = '';
                        imagePreview.src = '';
                        imagePreview.classList.add('d-none');
                        imagePlaceholder.classList.remove('d-none');
                        removeImageBtn.classList.add('d-none');
                    });
                }
            }

            createDisabledField();
            refreshButtons();
            initializePayoutRatioSection();
        });

        // checkbox kendaraan dan emas salah satu
        const isGold = document.getElementById('is_gold');
        const isVehicle = document.getElementById('is_vehicle');

        isGold.addEventListener('change', function () {
            if (this.checked) {
                isVehicle.checked = false;
            }
        });

        isVehicle.addEventListener('change', function () {
            if (this.checked) {
                isGold.checked = false;
            }
        });

        document.addEventListener('input', () => {
            refreshAddButton();
        });

        document.addEventListener('click', e => {

            if (e.target.classList.contains('btn-add')) {
                if (e.target.disabled) return;

                const item = e.target.closest('.bunga-item');
                activateField(item);

                createDisabledField();
                refreshButtons();
            }

            if (e.target.classList.contains('btn-remove')) {
                const activeCount = getActiveItems().length;
                if (activeCount <= 1) return;

                e.target.closest('.bunga-item').remove();
                refreshButtons();
            }

            // Handle Add Interest Rate button
            if (e.target.closest('#btn-add-interest')) {
                e.preventDefault();
                addInterestRateItem();
            }

            // Handle Remove Interest Rate button
            if (e.target.classList.contains('btn-remove-interest')) {
                e.preventDefault();
                removeInterestRateItem(e.target);
            }
        });

        // Handle Tipe Perhitungan Bunga dropdown change
        const tipeDropdown = document.getElementById('tipe_perhitungan_bunga');
        if (tipeDropdown) {
            tipeDropdown.addEventListener('change', function() {
                handleTipeChange(this.value);
            });
        }

        function handleTipeChange(value) {
            const payoutSection = document.getElementById('payout-ratio-section');
            const typeBadge = document.getElementById('type-badge');
            const tenorSection = document.getElementById('bunga-tenor-section');
            const frekuensiSection = document.getElementById('bunga-frekuensi-section');

            if (value === 'frekuensi') {
                // Show Frekuensi section and Payout Ratio
                if (tenorSection) {
                    tenorSection.classList.add('hidden');
                }
                if (frekuensiSection) {
                    frekuensiSection.classList.remove('hidden');
                }
                if (payoutSection) {
                    payoutSection.classList.remove('hidden');
                    payoutSection.classList.add('visible');
                }

                // Update badge
                typeBadge.textContent = 'Frekuensi';
                typeBadge.classList.remove('type-badge-tenor');
                typeBadge.classList.add('type-badge-frekuensi');
            } else {
                // Show Tenor section and hide Frekuensi + Payout Ratio
                if (tenorSection) {
                    tenorSection.classList.remove('hidden');
                }
                if (frekuensiSection) {
                    frekuensiSection.classList.add('hidden');
                }
                if (payoutSection) {
                    payoutSection.classList.remove('visible');
                    payoutSection.classList.add('hidden');
                }

                // Update badge
                typeBadge.textContent = 'Tenor';
                typeBadge.classList.remove('type-badge-frekuensi');
                typeBadge.classList.add('type-badge-tenor');
            }
        }

        function initializePayoutRatioSection() {
            // Initialize with hidden state (default is 'tenor')
            const payoutSection = document.getElementById('payout-ratio-section');
            const frekuensiSection = document.getElementById('bunga-frekuensi-section');

            if (payoutSection) {
                payoutSection.classList.add('hidden');
            }
            if (frekuensiSection) {
                frekuensiSection.classList.add('hidden');
            }
        }

        function addInterestRateItem() {
            const wrapper = document.getElementById('interest-rates-wrapper');
            const listContainer = document.getElementById('interest-rates-list');
            const emptyState = document.getElementById('empty-interest-state');

            // Remove empty state if exists
            if (emptyState) {
                emptyState.remove();
            }

            // Get current count
            const itemCount = wrapper.querySelectorAll('.interest-rate-item').length;
            const newItemIndex = itemCount + 1;

            // Create new interest rate item
            const newItem = document.createElement('div');
            newItem.className = 'interest-rate-item';
            newItem.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Periode Pembayaran</label>
                        <div class="input-group">
                            <input type="number" class="form-control interest-period input-days" placeholder="Contoh: 30" min="1" max="365">
                            <span class="input-group-text">Hari</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tingkat Bunga</label>
                        <div class="input-group">
                            <input type="number" class="form-control interest-rate input-percentage" placeholder="Contoh: 2.5" min="-100" max="100" step="0.01">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3 text-end">
                        <button type="button" class="btn btn-remove-interest">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            `;

            listContainer.appendChild(newItem);

            // Add animation
            newItem.style.opacity = '0';
            newItem.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                newItem.style.transition = 'all 0.3s ease';
                newItem.style.opacity = '1';
                newItem.style.transform = 'translateY(0)';
            }, 10);

            // Update numbering for all items
            updateInterestRateNumbers();
        }

        function removeInterestRateItem(button) {
            const item = button.closest('.interest-rate-item');
            const wrapper = document.getElementById('interest-rates-wrapper');

            // Add exit animation
            item.style.transition = 'all 0.3s ease';
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';

            setTimeout(() => {
                item.remove();

                // Update numbering for remaining items
                updateInterestRateNumbers();

                // Show empty state if no items left
                if (wrapper.querySelectorAll('.interest-rate-item').length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.id = 'empty-interest-state';
                    emptyState.className = 'empty-interest-state';
                    emptyState.innerHTML = `
                        <i class="ri-add-circle-line"></i>
                        <p>Belum ada konfigurasi tingkat bunga. Klik tombol di bawah untuk menambahkan.</p>
                    `;
                    wrapper.appendChild(emptyState);
                }
            }, 300);
        }

        function updateInterestRateNumbers() {
            const items = document.querySelectorAll('.interest-rate-item');
            items.forEach((item, index) => {
                const numberBadge = item.querySelector('.item-number');
                if (numberBadge) {
                    numberBadge.textContent = index + 1;
                }
            });
        }

        function createDisabledField() {
            const wrapper = document.getElementById('bunga-wrapper');

            if (wrapper.querySelector('.disabled-template')) return;

            const tpl = document.getElementById('bunga-template').content.cloneNode(true);
            wrapper.appendChild(tpl);
        }

       function activateField(item) {
            item.classList.remove('opacity-50', 'disabled-template');
            const hariInput = item.querySelector('.input-days');
            const persenInput = item.querySelector('.input-percentage');

            hariInput.name = "bunga_hari[]";
            persenInput.name = "bunga_persen[]";

            hariInput.disabled = false;
            persenInput.disabled = false;

            const addBtn = item.querySelector('.btn-add');
            if (addBtn) addBtn.remove();
        }

        function refreshAddButton() {
            const lastActive = getLastActiveItem();
            const addBtn = document.querySelector('.disabled-template .btn-add');
            if (!lastActive || !addBtn) return;

            const filled = [...lastActive.querySelectorAll('input')]
                .every(i => i.value.trim() !== '');

            addBtn.disabled = !filled;
        }

        function refreshButtons() {
            const activeItems = getActiveItems();

            activeItems.forEach(item => {
                const actionCol = item.querySelector('.action-col');
                let removeBtn = actionCol.querySelector('.btn-remove');

                if (activeItems.length > 1) {
                    if (!removeBtn) {
                        actionCol.insertAdjacentHTML(
                            'afterbegin',
                            `<button type="button"
                                class="btn btn-danger btn-circle btn-remove me-2">−</button>`
                        );
                    }
                } else {
                    if (removeBtn) removeBtn.remove();
                }
            });

            refreshAddButton();
        }

        function getActiveItems() {
            return document.querySelectorAll('.bunga-item:not(.disabled-template)');
        }

        function getLastActiveItem() {
            const items = getActiveItems();
            return items[items.length - 1] || null;
        }

        // Grade Management
        const grades = ['A', 'B', 'C', 'D'];
        let currentGradeIndex = 0;

        // Add Grade button click handler
        document.addEventListener('click', function(e) {
            if (e.target.closest('#btn-add-grade')) {
                e.preventDefault();
                addGrade();
            }

            // Remove Grade button click handler
            if (e.target.classList.contains('btn-remove-grade')) {
                e.preventDefault();
                removeGrade(e.target);
            }
        });

        function addGrade() {
            if (currentGradeIndex >= grades.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Maksimal Grade',
                    text: 'Maksimal grade yang dapat ditambahkan adalah Grade D.'
                });
                return;
            }

            // Check if previous grade's hps is filled before allowing new grade
            if (currentGradeIndex > 0) {
                const existingGrades = document.querySelectorAll('.grade-item');
                const previousGrade = existingGrades[existingGrades.length - 1];
                const previousHpsInput = previousGrade.querySelector('.grade-hps');

                if (previousHpsInput && (!previousHpsInput.value || previousHpsInput.value === '')) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Isi Grade Terlebih Dahulu',
                        text: `Mohon isi Persentase HPS Grade ${grades[currentGradeIndex - 1]} terlebih dahulu sebelum menambahkan Grade ${grades[currentGradeIndex]}.`
                    });
                    return;
                }
            }

            const wrapper = document.getElementById('grades-wrapper');
            const listContainer = document.getElementById('grades-list');
            const emptyState = document.getElementById('empty-grade-state');

            // Remove empty state if exists
            if (emptyState) {
                emptyState.remove();
            }

            const gradeLetter = grades[currentGradeIndex];

            // Create new grade item
            const newItem = document.createElement('div');
            newItem.className = 'grade-item';
            newItem.dataset.grade = gradeLetter;

            let hpsInputHtml = `<input type="number" class="form-control grade-hps input-percentage" placeholder="0" min="-100" max="100" step="0.01">`;
            let helpTextHtml = '';

            newItem.innerHTML = `
                <div class="grade-badge">${gradeLetter}</div>
                <div class="row align-items-center">
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Nama Grade</label>
                        <input type="text" class="form-control grade-name" placeholder="Contoh: Grade A" value="Grade ${gradeLetter}" disabled>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Persentase HPS (%)</label>
                        <div class="input-group">
                            ${hpsInputHtml}
                            <span class="input-group-text">%</span>
                        </div>
                        ${helpTextHtml}
                    </div>
                    <div class="col-md-2 mb-3 text-end">
                        <button type="button" class="btn btn-remove-grade">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            `;

            listContainer.appendChild(newItem);

            // Add animation
            newItem.style.opacity = '0';
            newItem.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                newItem.style.transition = 'all 0.3s ease';
                newItem.style.opacity = '1';
                newItem.style.transform = 'translateY(0)';
            }, 10);

            currentGradeIndex++;

            // Update add button state
            updateAddGradeButton();

            // Clear validation error
            clearGradeValidationError();

        }

        function removeGrade(button) {
            const item = button.closest('.grade-item');
            const gradeLetter = item.dataset.grade;
            const wrapper = document.getElementById('grades-wrapper');

            // Check if removing this grade would break the sequence
            const gradeIndex = grades.indexOf(gradeLetter);
            const allGrades = Array.from(document.querySelectorAll('.grade-item'));

            // Check if there are grades below this one
            const hasLowerGrades = allGrades.some(g => grades.indexOf(g.dataset.grade) > gradeIndex);

            if (hasLowerGrades) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Dapat Menghapus',
                    text: `Grade ${gradeLetter} tidak dapat dihapus karena ada grade di bawahnya (${grades[gradeIndex + 1]}). Hapus grade yang lebih rendah terlebih dahulu.`
                });
                return;
            }

            // Add exit animation
            item.style.transition = 'all 0.3s ease';
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';

            setTimeout(() => {
                item.remove();
                currentGradeIndex--;

                // Update add button state
                updateAddGradeButton();

                // Show empty state if no items left
                if (wrapper.querySelectorAll('.grade-item').length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.id = 'empty-grade-state';
                    emptyState.className = 'empty-grade-state';
                    emptyState.innerHTML = `
                        <i class="ri-add-circle-line"></i>
                        <p>Belum ada grade. Klik tombol di bawah untuk menambahkan Grade A.</p>
                    `;
                    wrapper.appendChild(emptyState);
                }

                // Clear validation error
                clearGradeValidationError();
            }, 300);
        }

        function updateAddGradeButton() {
            const addBtn = document.getElementById('btn-add-grade');
            if (currentGradeIndex >= grades.length) {
                addBtn.disabled = true;
                addBtn.innerHTML = '<i class="ri-check-line me-2"></i> Semua Grade Sudah Ditambahkan';
            } else {
                addBtn.disabled = false;
                addBtn.innerHTML = `<i class="ri-add-line me-2"></i> Tambah Grade ${grades[currentGradeIndex]}`;
            }
        }

        function validateGrades() {
            const gradeItems = document.querySelectorAll('.grade-item');
            const validationError = document.getElementById('grade-validation-error');

            if (gradeItems.length === 0) {
                clearGradeValidationError();
                return true;
            }

            // Check if grades are in sequence (A, B, C, D without gaps)
            const presentGrades = Array.from(gradeItems).map(item => item.dataset.grade);
            const expectedGrades = grades.slice(0, presentGrades.length);

            for (let i = 0; i < presentGrades.length; i++) {
                if (presentGrades[i] !== expectedGrades[i]) {
                    showGradeValidationError(`Grade harus berurutan. Jika ada Grade ${presentGrades[i]}, harus ada Grade ${expectedGrades[i]} terlebih dahulu.`);
                    return false;
                }
            }

            // Check if hps_percentage values are in valid range (-100 to 100)
            const hpsValues = Array.from(gradeItems).map(item => {
                const hpsInput = item.querySelector('.grade-hps');
                const value = parseFloat(hpsInput.value);

                if (isNaN(value)) {
                    showGradeValidationError(`Persentase HPS Grade ${grades[Array.from(gradeItems).indexOf(item)]} harus berupa angka.`);
                    return false;
                }

                if (value < -100 || value > 100) {
                    showGradeValidationError(`Persentase HPS Grade ${grades[Array.from(gradeItems).indexOf(item)]} (${value}%) harus antara -100% sampai 100%.`);
                    return false;
                }

                return value;
            });

            // Check if any validation failed above
            if (hpsValues.includes(false)) {
                return false;
            }

            // Check if hps_percentage values are in descending order
            for (let i = 1; i < hpsValues.length; i++) {
                if (hpsValues[i] >= hpsValues[i - 1]) {
                    showGradeValidationError(`Persentase HPS Grade ${grades[i]} (${hpsValues[i]}%) tidak boleh lebih besar sama dengan dari Grade ${grades[i - 1]} (${hpsValues[i - 1]}%).`);
                    return false;
                }
            }

            clearGradeValidationError();
            return true;
        }

        function showGradeValidationError(message) {
            const validationError = document.getElementById('grade-validation-error');
            validationError.textContent = message;
            validationError.classList.add('show');
        }

        function clearGradeValidationError() {
            const validationError = document.getElementById('grade-validation-error');
            validationError.textContent = '';
            validationError.classList.remove('show');
        }

        // Add real-time validation for grade hps percentage
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('grade-hps')) {
                validateGrades();
            }
        });

        // Bunga (Interest) Validation
        function validateBunga() {
            const tipeBunga = document.getElementById('tipe_perhitungan_bunga').value;

            if (tipeBunga === 'tenor') {
                // Validate tenor mode - at least one bunga item with both hari and persen filled
                const bungaItems = document.querySelectorAll('.bunga-item:not(.disabled-template)');
                let hasValidItem = false;

                bungaItems.forEach(item => {
                    const hariInput = item.querySelector('.bunga-hari');
                    const persenInput = item.querySelector('.bunga-persen');

                    if (hariInput && persenInput) {
                        const hari = parseFloat(hariInput.value);
                        const persen = parseFloat(persenInput.value);

                        if (hari >= 1 && persen >= 0) {
                            hasValidItem = true;
                        }
                    }
                });

                if (!hasValidItem) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Bunga Gagal',
                        text: 'Mohon isi minimal satu konfigurasi bunga dengan nilai hari minimal 1 dan persentase bunga.'
                    });
                    return false;
                }
            } else if (tipeBunga === 'frekuensi') {
                // Validate frekuensi mode - hari must be filled
                const hariInput = document.getElementById('bunga-frekuensi-hari');

                if (!hariInput || !hariInput.value || parseFloat(hariInput.value) < 1) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Bunga Gagal',
                        text: 'Mohon isi jumlah hari dengan nilai minimal 1 untuk mode frekuensi.'
                    });
                    return false;
                }

                // Also validate interest rates list
                const interestItems = document.querySelectorAll('.interest-rate-item');
                let hasValidInterest = false;

                interestItems.forEach(item => {
                    const periodInput = item.querySelector('.interest-period');
                    const rateInput = item.querySelector('.interest-rate');

                    if (periodInput && rateInput) {
                        const period = parseFloat(periodInput.value);
                        const rate = parseFloat(rateInput.value);

                        if (period >= 1 && rate >= 0) {
                            hasValidInterest = true;
                        }
                    }
                });

                if (!hasValidInterest) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Bunga Gagal',
                        text: 'Mohon isi minimal satu konfigurasi tingkat bunga dengan periode minimal 1 hari dan persentase bunga.'
                    });
                    return false;
                }
            }

            return true;
        }

        // Form submission handler
        const categoryForm = document.getElementById('categoryForm');
        const btnSave = document.getElementById('btnSave');

        if (categoryForm) {
            categoryForm.addEventListener('submit', function(e) {

                e.preventDefault(); // SELALU cegah reload di awal
                e.stopPropagation();
                // Validate bunga before submission
                if (!validateBunga()) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }

                // Validate grades before submission
                if (!validateGrades()) {
                    e.preventDefault();
                    e.stopPropagation();
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Mohon perbaiki error pada konfigurasi Grade sebelum menyimpan.'
                    });
                    return false;
                }

                // Create form data from form
                const formData = new FormData(this);

                // Collect bunga data based on type
                const tipeBunga = document.getElementById('tipe_perhitungan_bunga').value;

                if (tipeBunga === 'tenor') {
                    // Collect tenor bunga data
                    const bungaItems = document.querySelectorAll('.bunga-item:not(.disabled-template)');
                    bungaItems.forEach(item => {
                        const hariInput = item.querySelector('.bunga-hari');
                        const persenInput = item.querySelector('.bunga-persen');

                        if (hariInput && persenInput && hariInput.value && persenInput.value) {
                            formData.append('bunga_hari[]', hariInput.value);
                            formData.append('bunga_persen[]', persenInput.value);
                        }
                    });
                } else if (tipeBunga === 'frekuensi') {
                    // Collect frekuensi bunga data
                    const frekuensiHari = document.getElementById('bunga-frekuensi-hari');
                    if (frekuensiHari && frekuensiHari.value) {
                        formData.append('bunga_frekuensi_hari', frekuensiHari.value);
                    }

                    // Collect interest rates
                    const interestItems = document.querySelectorAll('.interest-rate-item');
                    interestItems.forEach(item => {
                        const periodInput = item.querySelector('.interest-period');
                        const rateInput = item.querySelector('.interest-rate');

                        if (periodInput && rateInput && periodInput.value && rateInput.value) {
                            formData.append('interest_period[]', periodInput.value);
                            formData.append('interest_rate[]', rateInput.value);
                        }
                    });
                }

                // Collect grades data
                const gradeItems = document.querySelectorAll('.grade-item');
                const gradesData = [];

                gradeItems.forEach(item => {
                    const gradeName = item.querySelector('.grade-name').value;
                    const gradeHps = item.querySelector('.grade-hps').value;

                    if (gradeName || gradeHps) {
                        gradesData.push({
                            name: item.dataset.grade,
                            title: gradeName || `Grade ${item.dataset.grade}`,
                            hps_percentage: gradeHps || 0
                        });
                    }
                });

                // Add grades data to form data
                formData.append('grades', JSON.stringify(gradesData));

                // Continue with original submission logic
                // Disable button and show loading state
                btnSave.disabled = true;
                btnSave.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Menyimpan...';

                // Handle checkboxes explicitly
                const isActive = document.getElementById('is_active');
                const isGold = document.getElementById('is_gold');
                formData.append('is_active', isActive.checked ? '1' : '0');
                formData.append('is_gold', isGold.checked ? '1' : '0');

                // Get image file from custom upload area
                // const imageInput = document.getElementById('imageInput');
                if (imageInput && imageInput.files && imageInput.files.length > 0) {
                    formData.append('image', imageInput.files[0]);
                }

                // Send AJAX request
                fetch('/daftar-barang/kategori', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(async response => {
                    // Parse JSON dari response
                    const data = await response.json();

                    // Jika response bukan OK (status 4xx/5xx)
                    if (!response.ok) {
                        throw data; // lempar error agar masuk ke catch
                    }

                    return data; // response OK, lanjut ke .then(data)
                })
                .then(data => {
                    // Tangani sukses
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/daftar-barang';
                        });
                    } else {
                        // Jika success=false, tetap tampilkan error
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat menyimpan data.'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    let errorMessage = 'Terjadi kesalahan jaringan. Silakan coba lagi.';

                    // Tangani validation errors dari Laravel
                    if (error.errors) {
                        const errors = Object.values(error.errors).flat();
                        errorMessage = errors.join('<br>');
                    } else if (error.message) {
                        errorMessage = error.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: errorMessage
                    });
                })
                .finally(() => {
                    btnSave.disabled = false;
                    btnSave.innerHTML = '<i class="ri-save-line"></i> Simpan Data Kategori';
                });
            });
        }

    </script>
@endpush
