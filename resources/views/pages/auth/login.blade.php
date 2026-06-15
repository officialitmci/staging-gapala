<!DOCTYPE html>
<html
    lang="en"
    data-layout="vertical"
    data-topbar="light"
    data-sidebar="dark"
    data-sidebar-size="lg"
    data-sidebar-image="none"
    data-preloader="disable"
>
    <head>
        <meta charset="utf-8" />
        <title>@yield("title", "Gapala - Login")</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta content="Sistem Manajemen Gadai" name="description" />

        <!-- App favicon -->
        <link
            rel="shortcut icon"
            href="{{ asset("assets/images/favicon.ico") }}"
        />

        <!-- Layout config Js -->
        <script src="{{ asset("assets/js/layout.js") }}"></script>

        <!-- Bootstrap Css -->
        <link
            href="{{ asset("assets/css/bootstrap.min.css") }}"
            rel="stylesheet"
            type="text/css"
        />
        <!-- Icons Css -->
        <link
            href="{{ asset("assets/css/icons.min.css") }}"
            rel="stylesheet"
            type="text/css"
        />
        <!-- App Css -->
        <link
            href="{{ asset("assets/css/app.min.css") }}"
            rel="stylesheet"
            type="text/css"
        />
        <!-- Custom Css -->
        <link
            href="{{ asset("assets/css/custom.min.css") }}"
            rel="stylesheet"
            type="text/css"
        />
    </head>

    <body>
        <div class="auth-page-wrapper pt-5">
            <!-- Background -->
            <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
                <div class="bg-overlay"></div>

                <div class="shape">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 1440 120"
                    >
                        <path
                            d="M 0,36 C 144,53.6 432,123.2 720,124
                         C 1008,124.8 1296,56.8 1440,40
                         L1440 140L0 140z"
                        ></path>
                    </svg>
                </div>
            </div>

            <!-- Content -->
            <div class="auth-page-content">
                <div class="container">
                    <!-- Logo -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center mt-sm-5 mb-4 text-white-50">
                                <a
                                    href="{{ route("dashboard") }}"
                                    class="d-inline-block auth-logo"
                                >
                                    <img
                                        src="{{ asset("assets/images/logo/gapala-logo-white-transparent.png") }}"
                                        alt="Gapala"
                                        height="100"
                                    />
                                </a>
                                <p class="mt-3 fs-15 fw-medium">
                                    Sistem Manajemen Gadai Modern
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Login Card -->
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6 col-xl-5">
                            <div class="card mt-4">
                                <div class="card-body p-4">
                                    <div class="text-center mt-2">
                                        <h5 class="text-primary">
                                            Selamat Datang Kembali
                                        </h5>
                                        <p class="text-muted">
                                            Silakan login untuk melanjutkan.
                                        </p>
                                    </div>

                                    <div class="p-2 mt-4">
                                        <form
                                            method="POST"
                                            action="{{ route("login.post") }}"
                                        >
                                            @csrf

                                            <!-- Email -->
                                            <div class="mb-3">
                                                <label
                                                    for="email"
                                                    class="form-label"
                                                >
                                                    Email
                                                </label>
                                                <input
                                                    type="email"
                                                    class="form-control @error("email") is-invalid @enderror"
                                                    id="email"
                                                    name="email"
                                                    placeholder="Masukkan email"
                                                    value="{{ old("email") }}"
                                                    required
                                                    autofocus
                                                />
                                                @error("email")
                                                    <div
                                                        class="invalid-feedback"
                                                    >
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <!-- Password -->
                                            <div class="mb-3">
                                                <div class="float-end">
                                                    <a
                                                        href="#"
                                                        class="text-muted"
                                                    >
                                                        Lupa password?
                                                    </a>
                                                </div>

                                                <label
                                                    class="form-label"
                                                    for="password-input"
                                                >
                                                    Password
                                                </label>
                                                <div
                                                    class="position-relative auth-pass-inputgroup mb-3"
                                                >
                                                    <input
                                                        type="password"
                                                        class="form-control pe-5 password-input @error("password") is-invalid @enderror"
                                                        id="password-input"
                                                        name="password"
                                                        placeholder="Masukkan password"
                                                        required
                                                    />
                                                    <button
                                                        class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                        type="button"
                                                    >
                                                        <i
                                                            class="ri-eye-fill align-middle"
                                                        ></i>
                                                    </button>
                                                    @error("password")
                                                        <div
                                                            class="invalid-feedback d-block"
                                                        >
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Remember -->
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="remember"
                                                    name="remember"
                                                    {{ old("remember") ? "checked" : "" }}
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="remember"
                                                >
                                                    Ingat saya
                                                </label>
                                            </div>

                                            <!-- Submit -->
                                            <div class="mt-4">
                                                <button
                                                    class="btn btn-success w-100"
                                                    type="submit"
                                                >
                                                    Masuk
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Register -->
                            <div class="mt-4 text-center">
                                <p class="mb-0">
                                    Belum punya akun?
                                    <a
                                        href="#"
                                        class="fw-semibold text-primary text-decoration-underline"
                                    >
                                        Daftar
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center text-muted">
                                <p class="mb-0">
                                    &copy;
                                    <script>
                                        document.write(
                                            new Date().getFullYear(),
                                        );
                                    </script>
                                    Gapala - Sistem Manajemen Gadai
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- JS -->
        <script src="{{ asset("assets/libs/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
        <script src="{{ asset("assets/libs/simplebar/simplebar.min.js") }}"></script>
        <script src="{{ asset("assets/libs/node-waves/waves.min.js") }}"></script>
        <script src="{{ asset("assets/libs/feather-icons/feather.min.js") }}"></script>
        <script src="{{ asset("assets/js/pages/plugins/lord-icon-2.1.0.js") }}"></script>
        <script src="{{ asset("assets/js/plugins.js") }}"></script>

        <!-- Particles -->
        <script src="{{ asset("assets/libs/particles.js/particles.js") }}"></script>
        <script src="{{ asset("assets/js/pages/particles.app.js") }}"></script>

        <!-- Password toggle -->
        <script src="{{ asset("assets/js/pages/password-addon.init.js") }}"></script>
    </body>
</html>
