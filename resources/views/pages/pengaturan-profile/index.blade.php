@extends("template.index")

@section("title")
    Gapala | Role Permission
@endsection

@push("css")
    <!-- SweetAlert2 CSS -->
    <link
        href="{{ asset("assets/libs/sweetalert2/sweetalert2.min.css") }}"
        rel="stylesheet"
        type="text/css"
    />
@endpush

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <div class="position-relative mx-n4 mt-n4">
                <div class="profile-wid-bg profile-setting-img">
                    <img
                        src="{{ asset("assets/images/logo/gapala-logo.png") }}"
                        class="profile-wid-img"
                        alt=""
                    />
                    <div class="overlay-content"></div>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-3">
                    <div class="card mt-n5">
                        <div class="card-body p-4">
                            <div class="text-center">
                                <div
                                    class="profile-user position-relative d-inline-block mx-auto mb-4"
                                >
                                    <img
                                        src="{{ asset("assets/images/users/ricky.jpeg") }}"
                                        class="rounded-circle avatar-xl img-thumbnail user-profile-image"
                                        alt="user-profile-image"
                                    />
                                    {{--
                                        <div class="avatar-xs p-0 rounded-circle profile-photo-edit">
                                        <input id="profile-img-file-input" type="file" class="profile-img-file-input">
                                        <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                        <span class="avatar-title rounded-circle bg-light text-body">
                                        <i class="ri-camera-fill"></i>
                                        </span>
                                        </label>
                                        </div>
                                    --}}
                                </div>
                                <h5 class="fs-16 mb-1">
                                    {{ Auth::user()->name }}
                                </h5>
                                <p class="text-muted mb-0">
                                    {{ implode(", ", Auth::user()->getRoleNames()->toArray(),) }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--end card-->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-5">
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-0">
                                        Complete Your Profile
                                    </h5>
                                </div>
                                <div class="shrink-0">
                                    <a
                                        href="javascript:void(0);"
                                        class="badge bg-light text-primary fs-12"
                                    >
                                        <i
                                            class="ri-edit-box-line align-bottom me-1"
                                        ></i>
                                        Edit
                                    </a>
                                </div>
                            </div>

                            @php
                                $user = Auth::user();
                                $profileCompletion = 0;
                                if ($user->name) {
                                    $profileCompletion += 25;
                                }
                                if ($user->nik) {
                                    $profileCompletion += 25;
                                }
                                if ($user->phone) {
                                    $profileCompletion += 25;
                                }
                                if ($user->email) {
                                    $profileCompletion += 25;
                                }
                            @endphp

                            <div
                                class="progress animated-progress custom-progress progress-label"
                            >
                                <div
                                    class="progress-bar bg-danger"
                                    role="progressbar"
                                    style="width: {{ $profileCompletion }}%"
                                    aria-valuenow="{{ $profileCompletion }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                >
                                    <div class="label">
                                        {{ $profileCompletion }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul
                                class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0"
                                role="tablist"
                            >
                                <li class="nav-item">
                                    <a
                                        class="nav-link active"
                                        id="personalDetailsTab"
                                        data-bs-toggle="tab"
                                        href="#personalDetails"
                                        role="tab"
                                    >
                                        <i class="fas fa-home"></i>
                                        Personal Details
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a
                                        class="nav-link"
                                        id="changePasswordTab"
                                        data-bs-toggle="tab"
                                        href="#changePassword"
                                        role="tab"
                                    >
                                        <i class="far fa-user"></i>
                                        Change Password
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div
                                    class="tab-pane active"
                                    id="personalDetails"
                                    role="tabpanel"
                                >
                                    <form
                                        id="profileForm"
                                        action="{{ route("profile.update") }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <input
                                            type="hidden"
                                            name="_method"
                                            value="POST"
                                        />
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label
                                                        for="nameInput"
                                                        class="form-label"
                                                    >
                                                        Nama Lengkap
                                                    </label>
                                                    <input
                                                        type="text"
                                                        class="form-control @error("name") is-invalid @enderror"
                                                        name="name"
                                                        id="nameInput"
                                                        value="{{ old("name", Auth::user()->name) }}"
                                                        required
                                                    />
                                                    @error("name")
                                                        <div
                                                            class="invalid-feedback"
                                                        >
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label
                                                        for="nikInput"
                                                        class="form-label"
                                                    >
                                                        NIK
                                                    </label>
                                                    <input
                                                        type="text"
                                                        class="form-control @error("nik") is-invalid @enderror"
                                                        name="nik"
                                                        id="nikInput"
                                                        placeholder="Enter your nik"
                                                        value="{{ old("nik", Auth::user()->nik) }}"
                                                        maxlength="16"
                                                        pattern="[0-9]{16}"
                                                        inputmode="numeric"
                                                        required
                                                    />
                                                    <div
                                                        id="nikLiveFeedback"
                                                        class="invalid-feedback d-none"
                                                    ></div>
                                                    @error("nik")
                                                        <div
                                                            class="invalid-feedback"
                                                        >
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label
                                                        for="phonenumberInput"
                                                        class="form-label"
                                                    >
                                                        Phone Number
                                                    </label>
                                                    <input
                                                        type="text"
                                                        class="form-control @error("phone") is-invalid @enderror"
                                                        name="phone"
                                                        id="phonenumberInput"
                                                        placeholder="Enter your phone number"
                                                        value="{{ old("phone", Auth::user()->phone) }}"
                                                    />
                                                    @error("phone")
                                                        <div
                                                            class="invalid-feedback"
                                                        >
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label
                                                        for="emailInput"
                                                        class="form-label"
                                                    >
                                                        Email Address
                                                    </label>
                                                    <input
                                                        type="email"
                                                        disabled
                                                        class="form-control"
                                                        placeholder="Enter your email"
                                                        value="{{ Auth::user()->email }}"
                                                    />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label
                                                        for="JoiningdatInput"
                                                        class="form-label"
                                                    >
                                                        Joining Date
                                                    </label>
                                                    <input
                                                        type="text"
                                                        disabled
                                                        class="form-control"
                                                        data-provider="flatpickr"
                                                        id="JoiningdatInput"
                                                        data-date-format="d M, Y"
                                                        data-deafult-date="{{ date("d M, Y", strtotime(Auth::user()->created_at)) }}"
                                                        placeholder="Select date"
                                                    />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div
                                                    class="hstack gap-2 justify-content-end"
                                                >
                                                    <button
                                                        type="submit"
                                                        class="btn btn-primary"
                                                    >
                                                        Update
                                                    </button>
                                                    <button
                                                        type="button"
                                                        class="btn btn-soft-success"
                                                        onclick="
                                                            window.location.reload()
                                                        "
                                                    >
                                                        Cancel
                                                    </button>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
                                <div
                                    class="tab-pane"
                                    id="changePassword"
                                    role="tabpanel"
                                >
                                    <form
                                        id="changePasswordForm"
                                        action="{{ route("profile.change-password") }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <div class="row g-2">
                                            <div class="col-lg-4">
                                                <div>
                                                    <label
                                                        for="oldpasswordInput"
                                                        class="form-label"
                                                    >
                                                        Old Password*
                                                    </label>
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="oldpasswordInput"
                                                        name="old_password"
                                                        placeholder="Enter current password"
                                                        required
                                                    />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label
                                                        for="newpasswordInput"
                                                        class="form-label"
                                                    >
                                                        New Password*
                                                    </label>
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="newpasswordInput"
                                                        name="new_password"
                                                        placeholder="Enter new password"
                                                        required
                                                    />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label
                                                        for="confirmpasswordInput"
                                                        class="form-label"
                                                    >
                                                        Confirm Password*
                                                    </label>
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="confirmpasswordInput"
                                                        name="new_password_confirmation"
                                                        placeholder="Confirm password"
                                                        required
                                                    />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            {{--
                                                <div class="col-lg-12">
                                                <div class="mb-3">
                                                <a href="javascript:void(0);" class="link-primary text-decoration-underline">Forgot Password ?</a>
                                                </div>
                                                </div>
                                                <!--end col-->
                                            --}}
                                            <div class="col-lg-12">
                                                <div class="text-end">
                                                    <button
                                                        type="submit"
                                                        class="btn btn-success"
                                                    >
                                                        Change Password
                                                    </button>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                    <div class="mt-4 mb-3 border-bottom pb-2">
                                        <div class="float-end">
                                            <a
                                                href="javascript:void(0);"
                                                id="logoutAllSessions"
                                                class="link-primary"
                                            >
                                                All Logout
                                            </a>
                                        </div>
                                        <h5 class="card-title">
                                            Login History
                                        </h5>
                                    </div>
                                    @if ($sessions && $sessions->count() > 0)
                                        @foreach ($sessions as $session)
                                            @php
                                                $deviceIcon = "ri-computer-line";
                                                $deviceType = strtolower($session->device_type ?? "");
                                                if (str_contains($deviceType, "mobile") || str_contains($deviceType, "phone") || str_contains($deviceType, "android") || str_contains($deviceType, "iphone")) {
                                                    $deviceIcon = "ri-smartphone-line";
                                                } elseif (str_contains($deviceType, "tablet") || str_contains($deviceType, "ipad")) {
                                                    $deviceIcon = "ri-tablet-line";
                                                } elseif (str_contains($deviceType, "desktop") || str_contains($deviceType, "laptop") || str_contains($deviceType, "pc")) {
                                                    $deviceIcon = "ri-macbook-line";
                                                }
                                            @endphp

                                            <div
                                                class="d-flex align-items-center mb-3"
                                            >
                                                <div class="shrink-0 avatar-sm">
                                                    <div
                                                        class="avatar-title bg-light text-primary rounded-3 fs-18"
                                                    >
                                                        <i
                                                            class="{{ $deviceIcon }}"
                                                        ></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6>
                                                        {{ $session->device_display ?? "Unknown Device" }}
                                                        @if ($session->is_current)
                                                            <span
                                                                class="badge bg-success ms-2"
                                                            >
                                                                Current
                                                            </span>
                                                        @endif
                                                    </h6>
                                                    <p class="text-muted mb-0">
                                                        {{ $session->location }}
                                                        -
                                                        {{ $session->last_activity }}
                                                    </p>
                                                </div>
                                                <div>
                                                    @if ($session->is_current)
                                                        <span
                                                            class="text-muted small"
                                                        >
                                                            Sesi saat ini
                                                        </span>
                                                    @else
                                                        <a
                                                            href="javascript:void(0);"
                                                            onclick="
                                                                logoutSession(
                                                                    '{{ $session->id }}',
                                                                )
                                                            "
                                                            class="text-danger"
                                                        >
                                                            Logout
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-4">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div
                                                    class="avatar-title bg-light text-primary rounded-3 fs-18"
                                                >
                                                    <i
                                                        class="ri-information-line"
                                                    ></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-0">
                                                Tidak ada sesi lain yang aktif
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection

@push("script")
    <!-- SweetAlert2 JS -->
    <script src="{{ asset("assets/libs/sweetalert2/sweetalert2.all.min.js") }}"></script>
    <!-- profile-setting init js -->
    <script src="{{ asset("assets/js/pages/profile-setting.init.js") }}"></script>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profileForm = document.getElementById('profileForm');

        if (profileForm) {
            profileForm.addEventListener('submit', function (e) {
                e.preventDefault();

                if (!profileForm.checkValidity()) {
                    profileForm.reportValidity();
                    return;
                }

                const formData = new FormData(profileForm);
                const submitBtn = profileForm.querySelector(
                    'button[type="submit"]',
                );

                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';

                fetch(profileForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                        Accept: 'application/json',
                    },
                    body: formData,
                })
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            // Update displayed values
                            document.querySelector(
                                'h5.fs-16.mb-1',
                            ).textContent = data.user.name;

                            // Show success alert
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#0ab39c',
                                confirmButtonText: 'OK',
                            }).then(() => {
                                // Reload page after confirmation
                                window.location.reload();
                            });
                        } else {
                            // Show error alert
                            let errorMessage = data.message;
                            if (data.errors) {
                                const errorMessages = Object.values(
                                    data.errors,
                                ).flat();
                                errorMessage = errorMessages.join('<br>');
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                html: errorMessage,
                                confirmButtonColor: '#f06548',
                                confirmButtonText: 'OK',
                            });
                        }
                    })
                    .catch((error) => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: 'Gagal memperbarui profil. Silakan coba lagi.',
                            confirmButtonColor: '#f06548',
                            confirmButtonText: 'OK',
                        });
                    })
                    .finally(() => {
                        // Reset button state
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Update';
                    });
            });
        }

        // Change Password Form
        const changePasswordForm =
            document.getElementById('changePasswordForm');
        if (changePasswordForm) {
            changePasswordForm.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(changePasswordForm);
                const submitBtn = changePasswordForm.querySelector(
                    'button[type="submit"]',
                );

                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Changing...';

                fetch(changePasswordForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                        Accept: 'application/json',
                    },
                    body: formData,
                })
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            // Show success alert
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#0ab39c',
                                confirmButtonText: 'OK',
                            }).then(() => {
                                // Clear form fields
                                changePasswordForm.reset();
                            });
                        } else {
                            // Show error alert
                            let errorMessage = data.message;
                            if (data.errors) {
                                const errorMessages = Object.values(
                                    data.errors,
                                ).flat();
                                errorMessage = errorMessages.join('<br>');
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                html: errorMessage,
                                confirmButtonColor: '#f06548',
                                confirmButtonText: 'OK',
                            });
                        }
                    })
                    .catch((error) => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: 'Gagal mengubah password. Silakan coba lagi.',
                            confirmButtonColor: '#f06548',
                            confirmButtonText: 'OK',
                        });
                    })
                    .finally(() => {
                        // Reset button state
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Change Password';
                    });
            });
        }

        // NIK input validation - only numbers and exactly 16 digits
        const nikInput = document.getElementById('nikInput');
        const nikLiveFeedback = document.getElementById('nikLiveFeedback');
        if (nikInput) {
            const setNikFeedback = (message) => {
                if (nikLiveFeedback) {
                    nikLiveFeedback.textContent = message || '';
                    nikLiveFeedback.classList.toggle('d-none', !message);
                }
            };

            const validateNik = () => {
                const value = nikInput.value || '';
                if (value.length === 0) {
                    nikInput.setCustomValidity('');
                    nikInput.classList.remove('is-invalid', 'is-valid');
                    setNikFeedback('');
                    return;
                }

                if (value.length !== 16) {
                    const message =
                        'NIK harus terdiri dari tepat 16 digit angka.';
                    nikInput.setCustomValidity(message);
                    nikInput.classList.add('is-invalid');
                    nikInput.classList.remove('is-valid');
                    setNikFeedback(message);
                    return;
                }

                nikInput.setCustomValidity('');
                nikInput.classList.remove('is-invalid');
                nikInput.classList.add('is-valid');
                setNikFeedback('');
            };

            validateNik();

            nikInput.addEventListener('input', function () {
                const digitsOnly = (this.value || '')
                    .replace(/[^0-9]/g, '')
                    .slice(0, 16);
                if (this.value !== digitsOnly) {
                    this.value = digitsOnly;
                }
                validateNik();
            });

            nikInput.addEventListener('blur', validateNik);
        }

        // Phone input validation - only numbers and minimum 9 digits
        const phoneInput = document.getElementById('phonenumberInput');
        if (phoneInput) {
            phoneInput.addEventListener('input', function (e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        // Logout from a specific session
        window.logoutSession = function (sessionId) {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin logout dari sesi ini? Perangkat yang memiliki akses ke akun ini akan terlogout.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0ab39c',
                cancelButtonColor: '#f06548',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang logout dari sesi',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                    });

                    fetch(`/api/sessions/${sessionId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            Accept: 'application/json',
                        },
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.success) {
                                // Find and remove the session element from DOM
                                const logoutLink = document.querySelector(
                                    `a[onclick="logoutSession('${sessionId}')"]`,
                                );
                                if (logoutLink) {
                                    const sessionRow = logoutLink.closest(
                                        '.d-flex.align-items-center',
                                    );
                                    if (sessionRow) {
                                        // Add fade out animation
                                        sessionRow.style.transition =
                                            'opacity 0.3s ease, transform 0.3s ease';
                                        sessionRow.style.opacity = '0';
                                        sessionRow.style.transform =
                                            'translateX(-20px)';

                                        setTimeout(() => {
                                            sessionRow.remove();

                                            // Check if no more sessions left
                                            const sessionsContainer =
                                                document.querySelector(
                                                    '#changePassword',
                                                );
                                            const remainingSessions =
                                                sessionsContainer.querySelectorAll(
                                                    '.d-flex.align-items-center',
                                                );

                                            if (
                                                remainingSessions.length === 0
                                            ) {
                                                // Show empty state
                                                const loginHistorySection =
                                                    sessionsContainer.querySelector(
                                                        '.mt-4.mb-3.border-bottom.pb-2',
                                                    );
                                                if (loginHistorySection) {
                                                    loginHistorySection.insertAdjacentHTML(
                                                        'afterend',
                                                        `
                                                    <div class="text-center py-4">
                                                        <div class="avatar-sm mx-auto mb-3">
                                                            <div class="avatar-title bg-light text-primary rounded-3 fs-18">
                                                                <i class="ri-information-line"></i>
                                                            </div>
                                                        </div>
                                                        <p class="text-muted mb-0">Tidak ada sesi lain yang aktif</p>
                                                    </div>
                                                `,
                                                    );
                                                    loginHistorySection.remove();
                                                }
                                            }
                                        }, 300);
                                    }
                                }

                                // Show success alert
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text:
                                        data.message || 'Sesi berhasil dihapus',
                                    confirmButtonColor: '#0ab39c',
                                    confirmButtonText: 'OK',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text:
                                        data.message || 'Gagal menghapus sesi',
                                    confirmButtonColor: '#f06548',
                                    confirmButtonText: 'OK',
                                });
                            }
                        })
                        .catch((error) => {
                            console.error('Error logging out session:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan!',
                                text: 'Gagal logout dari sesi. Silakan coba lagi.',
                                confirmButtonColor: '#f06548',
                                confirmButtonText: 'OK',
                            });
                        });
                }
            });
        };

        // Logout from all sessions
        const logoutAllBtn = document.getElementById('logoutAllSessions');
        if (logoutAllBtn) {
            logoutAllBtn.addEventListener('click', function () {
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin logout dari semua sesi? Anda akan diarahkan ke halaman login.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0ab39c',
                    cancelButtonColor: '#f06548',
                    confirmButtonText: 'Ya, Logout Semua',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('/api/logout-all', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                                Accept: 'application/json',
                            },
                        })
                            .then((response) => response.json())
                            .then((data) => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: data.message,
                                        confirmButtonColor: '#0ab39c',
                                        confirmButtonText: 'OK',
                                    }).then(() => {
                                        // Redirect to login page
                                        window.location.href = '/login';
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: data.message,
                                        confirmButtonColor: '#f06548',
                                        confirmButtonText: 'OK',
                                    });
                                }
                            })
                            .catch((error) => {
                                console.error(
                                    'Error logging out all sessions:',
                                    error,
                                );
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Terjadi Kesalahan!',
                                    text: 'Gagal logout dari semua sesi. Silakan coba lagi.',
                                    confirmButtonColor: '#f06548',
                                    confirmButtonText: 'OK',
                                });
                            });
                    }
                });
            });
        }

        // Handle tab hash functionality
        const personalDetailsTab =
            document.getElementById('personalDetailsTab');
        const changePasswordTab = document.getElementById('changePasswordTab');

        // Function to update URL hash when tab is clicked
        function updateHashOnTabClick(event) {
            const tabId = event.target.id;
            if (tabId === 'changePasswordTab') {
                window.location.hash = 'changepassword';
            } else if (tabId === 'personalDetailsTab') {
                history.pushState(
                    '',
                    document.title,
                    window.location.pathname + window.location.search,
                );
            }
        }

        // Add click event listeners to tabs
        if (personalDetailsTab) {
            personalDetailsTab.addEventListener('click', updateHashOnTabClick);
        }
        if (changePasswordTab) {
            changePasswordTab.addEventListener('click', updateHashOnTabClick);
        }

        // Function to activate tab based on hash
        function activateTabFromHash() {
            const hash = window.location.hash.replace('#', '');

            if (hash === 'changepassword') {
                // Activate Change Password tab
                if (changePasswordTab) {
                    const tab = new bootstrap.Tab(changePasswordTab);
                    tab.show();
                }
            } else {
                // Activate Personal Details tab (default)
                if (personalDetailsTab) {
                    const tab = new bootstrap.Tab(personalDetailsTab);
                    tab.show();
                }
            }
        }

        // Check hash on page load
        activateTabFromHash();

        // Listen for hash changes
        window.addEventListener('hashchange', activateTabFromHash);
    });
</script>
