@extends("template.index")

@section("title")
    Gapala | Transaksi Gadai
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

    <!-- dropzone css -->
    <link
        rel="stylesheet"
        href="{{ asset("assets/libs/dropzone/dropzone.css") }}"
        type="text/css"
    />

    <!-- Filepond css -->
    <link
        rel="stylesheet"
        href="{{ asset("assets/libs/filepond/filepond.min.css") }}"
        type="text/css"
    />
    <link
        rel="stylesheet"
        href="{{ asset("assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css") }}"
    />

    <style>
        #ktpArea {
            min-height: 300px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #ktpPreview {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 12px;
            max-width: 100%;
            max-height: 100%;
        }
    </style>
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
                        <h4 class="mb-sm-0">Transaksi Gadai</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Transaksi Gadai
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Input Data Transaksi
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            @if (!empty($revisionLoan))
                <div class="alert alert-warning">
                    <div class="fw-semibold">
                        Revisi transaksi rejected: {{ $revisionLoan->no_sbg }}
                    </div>
                    @if (!empty($revisionReason))
                        <div class="mt-1">
                            Alasan penolakan: {{ $revisionReason }}
                        </div>
                    @endif
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body checkout-tab">
                            <form id="transaksiForm">
                                <!-- Progress/Step Navigation -->
                                <div class="step-arrow-nav mt-n3 mx-n3 mb-3">
                                    <ul
                                        class="nav nav-pills nav-justified custom-nav"
                                        role="tablist"
                                    >
                                        <li
                                            class="nav-item"
                                            role="presentation"
                                        >
                                            <button
                                                class="nav-link fs-15 p-3 active"
                                                id="step1-tab"
                                                type="button"
                                                role="tab"
                                                aria-controls="step1"
                                                aria-selected="true"
                                                style="pointer-events: none"
                                            >
                                                <i
                                                    class="ri-user-line fs-16 p-2 bg-primary-subtle text-primary rounded-circle align-middle me-2"
                                                ></i>
                                                Data Nasabah
                                            </button>
                                        </li>
                                        <li
                                            class="nav-item"
                                            role="presentation"
                                        >
                                            <button
                                                class="nav-link fs-15 p-3"
                                                id="step2-tab"
                                                type="button"
                                                role="tab"
                                                aria-controls="step2"
                                                aria-selected="false"
                                                style="pointer-events: none"
                                            >
                                                <i
                                                    class="ri-money-dollar-circle-line fs-16 p-2 bg-primary-subtle text-primary rounded-circle align-middle me-2"
                                                ></i>
                                                Data Pinjaman
                                            </button>
                                        </li>
                                        <li
                                            class="nav-item"
                                            role="presentation"
                                        >
                                            <button
                                                class="nav-link fs-15 p-3"
                                                id="step3-tab"
                                                type="button"
                                                role="tab"
                                                aria-controls="step3"
                                                aria-selected="false"
                                                style="pointer-events: none"
                                            >
                                                <i
                                                    class="ri-checkbox-circle-line fs-16 p-2 bg-primary-subtle text-primary rounded-circle align-middle me-2"
                                                ></i>
                                                Review
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                @if (isset($customer))
                                    <input
                                        type="hidden"
                                        name="customer_id"
                                        value="{{ $customer->id }}"
                                    />
                                @endif
                                @if (!empty($revisionLoan))
                                    <input
                                        type="hidden"
                                        id="revisionSbg"
                                        value="{{ $revisionLoan->no_sbg }}"
                                    />
                                @endif

                                <div class="tab-content">
                                    <livewire:transaksi-gadai.step1-nasabah
                                        :customer="$customer ?? null"
                                    />
                                    <div
                                        class="tab-pane fade"
                                        id="step2"
                                        role="tabpanel"
                                        aria-labelledby="step2-tab"
                                    >
                                        <livewire:transaksi-gadai.step2-barang />
                                    </div>
                                    <div
                                        class="tab-pane fade"
                                        id="step3"
                                        role="tabpanel"
                                        aria-labelledby="step3-tab"
                                    >
                                        <livewire:transaksi-gadai.step3-review />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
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

    <script src="{{ asset("assets/libs/dropzone/dropzone-min.js") }}"></script>
    <!-- filepond js -->
    <script src="{{ asset("assets/libs/filepond/filepond.min.js") }}"></script>
    <script src="{{ asset("assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js") }}"></script>
    <script src="{{ asset("assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js") }}"></script>
    <script src="{{ asset("assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js") }}"></script>
    <script src="{{ asset("assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js") }}"></script>

    <script src="{{ asset("assets/js/pages/form-file-upload.init.js") }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tab Navigation
            const nextButtons = document.querySelectorAll('.next-step');
            const prevButtons = document.querySelectorAll('.prev-step');
            const tabButtons = document.querySelectorAll('.nav-link');
            const tabPanes = document.querySelectorAll('.tab-pane');

            function goToStep(stepNumber) {
                // Remove active class from all tabs and panes
                console.log(stepNumber);

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth',
                });

                tabButtons.forEach((btn) => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                tabPanes.forEach((pane) => {
                    pane.classList.remove('show', 'active');
                });

                // Add active class to target tab and pane
                const targetTab = document.getElementById(
                    `step${stepNumber}-tab`,
                );
                const targetPane = document.getElementById(`step${stepNumber}`);

                if (targetTab && targetPane) {
                    targetTab.classList.add('active');
                    targetTab.setAttribute('aria-selected', 'true');
                    targetPane.classList.add('show', 'active');
                }
            }

            @if (!empty($revisionLoan))
                goToStep(2);
            @endif

            // Next button functionality
            nextButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    const nextStep = this.getAttribute('data-next');
                    goToStep(nextStep);
                });
            });

            // Previous button functionality
            prevButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    const prevStep = this.getAttribute('data-prev');
                    goToStep(prevStep);
                });
            });

            // Listen for Livewire events from steps
            Livewire.on('step-1-validated', (data) => {
                console.log('Step 1 validated successfully:', data);
                goToStep(2);
            });

            Livewire.on('step-2-validated', (data) => {
                console.log('Step 2 validated successfully:', data);
                goToStep(3);
            });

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

            function flattenErrors(errors) {
                const messages = [];

                if (!errors || typeof errors !== 'object') {
                    return messages;
                }

                Object.keys(errors).forEach((key) => {
                    const value = errors[key];

                    if (Array.isArray(value)) {
                        value.forEach((msg) => {
                            if (msg) {
                                messages.push(String(msg));
                            }
                        });
                        return;
                    }

                    if (value && typeof value === 'object') {
                        flattenErrors(value).forEach((msg) =>
                            messages.push(msg),
                        );
                    }
                });

                return messages;
            }

            function showErrorSwal(title, message, errors) {
                const hasSwal = typeof Swal !== 'undefined' && Swal;

                if (!hasSwal) {
                    console.error(
                        title || 'Gagal',
                        message || 'Terjadi kesalahan.',
                        errors || [],
                    );
                    return;
                }

                const list =
                    errors && errors.length
                        ? '<ul class="text-start mb-0">' +
                          errors
                              .map((m) => '<li>' + escapeHtml(m) + '</li>')
                              .join('') +
                          '</ul>'
                        : null;

                Swal.fire({
                    icon: 'error',
                    title: title || 'Gagal',
                    html: list
                        ? '<div class="text-start mb-2">' +
                          escapeHtml(message || '') +
                          '</div>' +
                          list
                        : escapeHtml(message || 'Terjadi kesalahan.'),
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                });
            }

            function showSuccessSwalAndRedirect(redirectUrl) {
                const hasSwal = typeof Swal !== 'undefined' && Swal;

                if (!hasSwal) {
                    try {
                        sessionStorage.removeItem('transaksi_gadai_client_request_id');
                    } catch (e) {}
                    window.location.href = redirectUrl;
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Transaksi berhasil dibuat',
                    timer: 1500,
                    timerProgressBar: true,
                    showConfirmButton: false,
                }).then(() => {
                    try {
                        sessionStorage.removeItem('transaksi_gadai_client_request_id');
                    } catch (e) {}
                    window.location.href = redirectUrl;
                });
            }

            function getOrCreateClientRequestId(storageKey) {
                const key = storageKey || 'transaksi_gadai_client_request_id';
                try {
                    const existing = sessionStorage.getItem(key);
                    if (existing) {
                        return existing;
                    }
                } catch (e) {}

                let id = null;
                if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                    id = window.crypto.randomUUID();
                } else {
                    id = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                        const r = (Math.random() * 16) | 0;
                        const v = c === 'x' ? r : (r & 0x3) | 0x8;
                        return v.toString(16);
                    });
                }

                try {
                    sessionStorage.setItem(key, id);
                } catch (e) {}

                return id;
            }

            function resetSubmitButton(submitButton) {
                if (!submitButton) {
                    return;
                }

                submitButton.disabled = false;

                if (submitButton.dataset && submitButton.dataset.defaultHtml) {
                    submitButton.innerHTML = submitButton.dataset.defaultHtml;
                }
            }

            Livewire.on('transaksi-gadai-submitted', async (event) => {
                const payload =
                    event && typeof event === 'object'
                        ? (event.payload ?? event.data ?? event)
                        : event;
                const csrfToken = document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content');
                const submitButton =
                    document.getElementById('step3SubmitButton');

                if (!csrfToken) {
                    showErrorSwal(
                        'Gagal',
                        'CSRF token tidak ditemukan. Silakan refresh halaman.',
                    );
                    return;
                }

                if (submitButton) {
                    submitButton.disabled = true;
                }

                try {
                    if (payload && typeof payload === 'object') {
                        const revisionSbg = document.getElementById('revisionSbg')?.value;
                        payload.client_request_id =
                            payload.client_request_id ||
                            getOrCreateClientRequestId(
                                revisionSbg
                                    ? 'transaksi_gadai_revision_client_request_id_' + revisionSbg
                                    : 'transaksi_gadai_client_request_id',
                            );

                        if (revisionSbg) {
                            payload.revision_sbg = revisionSbg;
                        }
                    }

                    const response = await fetch(
                        '{{ route("transaksi.store") }}',
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                Accept: 'application/json',
                            },
                            body: JSON.stringify(payload),
                        },
                    );

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        const messages = flattenErrors(data.errors || {});
                        showErrorSwal(
                            'Gagal membuat transaksi',
                            data.message ||
                                'Periksa kembali data transaksi, lalu coba lagi.',
                            messages,
                        );
                        return;
                    }

                    if (data.redirect_url) {
                        showSuccessSwalAndRedirect(data.redirect_url);
                        return;
                    }

                    showErrorSwal(
                        'Berhasil',
                        'Transaksi berhasil dibuat, tetapi halaman tujuan tidak tersedia.',
                    );
                } catch (e) {
                    console.error(e);
                    showErrorSwal(
                        'Gagal',
                        'Terjadi gangguan koneksi saat memproses transaksi. Silakan coba lagi.',
                    );
                } finally {
                    resetSubmitButton(submitButton);
                }
            });
        });

        const handleOnChangePhoneNumber = (number) => {
            const regex = /^[0-9]+$/;
            if (!regex.test(number)) {
                return false;
            }

            return true;
        };
    </script>
@endpush
