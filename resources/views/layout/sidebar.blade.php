<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img
                    src="{{ asset("assets/images/logo/gapala-logo-sm.png") }}"
                    alt=""
                    height="45"
                />
            </span>
            <span class="logo-lg">
                <img
                    src="{{ asset("assets/images/logo/gapala-logo-white-transparent.png") }}"
                    alt=""
                    height="75"
                />
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <img
                    src="{{ asset("assets/images/logo/gapala-logo-sm.png") }}"
                    alt=""
                    height="45"
                />
            </span>
            <span class="logo-lg">
                <img
                    src="{{ asset("assets/images/logo/logo-shadow.png") }}"
                    alt=""
                    height="75"
                />
            </span>
        </a>
        <button
            type="button"
            class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover"
        >
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                @can("view_dashboard")
                    <li class="menu-title">
                        <span data-key="t-menu">Menu</span>
                    </li>
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link {{ Request::is("dashboard") ? "active" : "" }}"
                            href="/dashboard"
                        >
                            <i class="ri-dashboard-2-line"></i>
                            <span data-key="dashboards">Dashboard</span>
                        </a>
                    </li>
                @endcan

                @can("view_kas_cabang")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link {{ Request::is("kas-cabang") ? "active" : "" }}"
                            href="/kas-cabang"
                        >
                            <i class="ri-bank-card-line"></i>
                            <span data-key="kas-cabang">Kas Cabang</span>
                        </a>
                    </li>
                @endcan

                @canany(["view_data_transactions", "view_appraisals", "view_history_gadai", "view_customers", "view_collateral_goods", "view_goods_categories", "view_goods_conditions", "view_goods_list", "view_auctions", "view_auction_results"])
                    <li class="menu-title">
                        <i class="ri-more-fill"></i>
                        <span data-key="program">PROGRAM UTAMA</span>
                    </li>
                @endcanany

                @canany(["view_data_transactions", "view_customers", "view_history_gadai"])
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link"
                            href="#transaksiGadai"
                            data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="{{ Request::is("transaksi-gadai/input-data-transaksi") || Request::is("customer") || Request::is("transaksi-gadai/approval") || Request::is("transaksi-gadai/history") ? "true" : "false" }}"
                            aria-controls="transaksiGadai"
                        >
                            <i class="ri-hand-coin-line"></i>
                            <span data-key="t-transaksigadai">Transaksi</span>
                        </a>

                        <div
                            class="collapse menu-dropdown {{ Request::is("transaksi-gadai/input-data-transaksi") || Request::is("customer") || Request::is("transaksi-gadai/approval") || Request::is("transaksi-gadai/history") ? "show" : "" }}"
                            id="transaksiGadai"
                        >
                            <ul class="nav nav-sm flex-column">
                                @can("view_data_transactions")
                                    <li class="nav-item">
                                        <a
                                            href="/customer"
                                            class="nav-link {{ Request::is("customer") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="t-ceknilai"
                                        >
                                            Transaksi Gadai
                                        </a>
                                    </li>
                                @endcan

                                {{--
                                    @can('view_appraisals')
                                    <li class="nav-item">
                                    <a href="/taksiran" class="nav-link {{ Request::is('taksiran') ? 'active' : '' }}" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="t-ceknilai"> Cek Nilai Taksiran
                                    </a>
                                    </li>
                                    @endcan
                                --}}

                                @can("view_history_gadai")
                                    <li class="nav-item">
                                        <a
                                            href="/transactions/history"
                                            class="nav-link {{ Request::is("transactions/history") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="t-history"
                                        >
                                            History Transaksi Gadai
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endcanany

                @can("view_appraisals")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link {{ Request::is("taksiran") ? "active" : "" }}"
                            href="/taksiran"
                        >
                            <i class="ri-calculator-line"></i>
                            <span data-key="dashboards">
                                Cek Nilai Taksiran
                            </span>
                        </a>
                    </li>
                @endcan

                @canany(["view_auctions", "view_auction_results"])
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link"
                            href="#lelang"
                            data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="{{ Request::is("lelang/daftar-lelang") || Request::is("lelang/hasil-lelang") ? "true" : "false" }}"
                            aria-controls="sidebarPages"
                        >
                            <i class="ri-currency-line"></i>
                            <span data-key="barang">Lelang</span>
                        </a>
                        <div
                            class="collapse menu-dropdown {{ Request::is("lelang/daftar-lelang") || Request::is("lelang/hasil-lelang") ? "show" : "" }}"
                            id="lelang"
                        >
                            <ul class="nav nav-sm flex-column">
                                @can("view_auctions")
                                    <li class="nav-item">
                                        <a
                                            href="/lelang/daftar-lelang"
                                            class="nav-link {{ Request::is("lelang/daftar-lelang") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="barang-jaminan"
                                        >
                                            Daftar Lelang
                                        </a>
                                    </li>
                                @endcan

                                @can("view_auction_results")
                                    <li class="nav-item">
                                        <a
                                            href="/lelang/pendapatan-lelang"
                                            class="nav-link {{ Request::is("lelang/pendapatan-lelang") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="kategori-kondisi"
                                        >
                                            Pendapatan Lelang
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endcanany

                {{-- Laporan Transaksi - Tidak ada permission di seeder, jadi di-hide sementara --}}
                {{--
                    <li class="nav-item">
                    <a class="nav-link menu-link" href="#laporanTransaksi" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPages">
                    <i class="ri-article-line"></i> <span data-key="barang">Laporan Transaksi</span>
                    </a>
                    <div class="collapse menu-dropdown" id="laporanTransaksi">
                    <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                    <a href="#sidebarSignIn" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="barang-jaminan"> Laporan Keuangan
                    </a>
                    </li>
                    <li class="nav-item">
                    <a href="#sidebarSignIn" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="kategori-kondisi"> Approval Keuangan
                    </a>
                    </li>
                    <li class="nav-item">
                    <a href="#sidebarSignIn" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="daftar-barang"> Kasir
                    </a>
                    </li>
                    </ul>
                    </div>
                    </li>
                --}}

                @canany(["view_branch_offices", "view_line_approvals", "view_kasir_approvals", "view_gold_prices", "view_collateral_goods", "view_goods_categories", "view_goods_conditions", "view_goods_list"])
                    <li class="menu-title">
                        <i class="ri-more-fill"></i>
                        <span data-key="program">DATA</span>
                    </li>
                @endcanany

                @canany(["view_collateral_goods", "view_goods_categories", "view_goods_conditions", "view_goods_list"])
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link"
                            href="#sidebarPages"
                            data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="{{ Request::is("barang-jaminan*") || Request::is("categories*") || Request::is("kondisi-barang*") || Request::is("daftar-barang*") ? "true" : "false" }}"
                            aria-controls="sidebarPages"
                        >
                            <i class="ri-box-3-line"></i>
                            <span data-key="barang">Barang</span>
                        </a>

                        <div
                            class="collapse menu-dropdown {{ Request::is("barang-jaminan*") || Request::is("categories*") || Request::is("kondisi-barang*") || Request::is("daftar-barang*") ? "show" : "" }}"
                            id="sidebarPages"
                        >
                            <ul class="nav nav-sm flex-column">
                                @can("view_collateral_goods")
                                    <li class="nav-item">
                                        <a
                                            href="/barang-jaminan"
                                            class="nav-link {{ Request::is("barang-jaminan*") ? "active" : "" }}"
                                        >
                                            Barang Jaminan
                                        </a>
                                    </li>
                                @endcan

                                @can("view_goods_list")
                                    <li class="nav-item">
                                        <a
                                            href="/daftar-barang"
                                            class="nav-link {{ Request::is("daftar-barang*") ? "active" : "" }}"
                                        >
                                            Daftar Barang
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endcanany

                @can("view_gold_prices")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link {{ Request::is("harga-emas") ? "active" : "" }}"
                            href="/harga-emas"
                        >
                            <i class="ri-price-tag-3-line"></i>
                            <span data-key="lelang">Harga Emas</span>
                        </a>
                    </li>
                @endcan

                @can("view_branch_offices")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link {{ Request::is("branches") ? "active" : "" }}"
                            href="/branches"
                        >
                            <i class="ri-building-line"></i>
                            <span data-key="lelang">Kantor Cabang</span>
                        </a>
                    </li>
                @endcan

                @can('view_line_approvals')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/line-approval">
                        <i class="ri-user-settings-line"></i> <span data-key="lelang">Line Approval</span>
                    </a>
                </li>
                @endcan

                @canany(["view_kasir_approvals"])
                    <li class="menu-title">
                        <i class="ri-more-fill"></i>
                        <span data-key="program">Approval</span>
                    </li>
                @endcanany

                @can("view_approvals_gadai")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('transaksi-gadai/approval') ? 'active' : '' }}"
                            href="/transaksi-gadai/approval"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="transaksi-gadai/approval">
                                Approval Gadai
                            </span>

                            @if(($approvalGadaiCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalGadaiCount > 99 ? '99+' : $approvalGadaiCount }}
                                    <span class="visually-hidden">approval pending</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can("view_approvals_customer")
                <li class="nav-item">
                    <a
                        class="nav-link menu-link position-relative {{ Request::is('customer-approval') ? 'active' : '' }}"
                        href="/customer-approval"
                    >
                        <i class="ri-checkbox-line"></i>
                        <span data-key="customer-approval">
                            Approval Customer
                        </span>

                        @if(($approvalCustomerCount ?? 0) > 0)
                            <span class="badge rounded-pill bg-danger">
                                {{ $approvalCustomerCount > 99 ? '99+' : $approvalCustomerCount }}
                                <span class="visually-hidden">approval customer pending</span>
                            </span>
                        @endif
                    </a>
                </li>
                @endcan

                @can("view_kasir_approvals")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('branches/approval') ? 'active' : '' }}"
                            href="/branches/approval"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="branches/approval">
                                Approval Tutup Kasir
                            </span>

                            @if(($approvalTutupKasirCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalTutupKasirCount > 99 ? '99+' : $approvalTutupKasirCount }}
                                    <span class="visually-hidden">approval tutup kasir waiting</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can("view_opening_approvals")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('branches/approval-opening') ? 'active' : '' }}"
                            href="/branches/approval-opening"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="branches/approval-opening">
                                Approval Buka Kasir
                            </span>

                            @if(($approvalBukaKasirCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalBukaKasirCount > 99 ? '99+' : $approvalBukaKasirCount }}
                                    <span class="visually-hidden">approval buka kasir waiting</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can("view_item_approvals")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('items/approval') ? 'active' : '' }}"
                            href="/daftar-barang/items/approval"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="items/approval">
                                Approval Barang
                            </span>

                            @if(($approvalBarangCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalBarangCount > 99 ? '99+' : $approvalBarangCount }}
                                    <span class="visually-hidden">approval barang</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can("view_financial_approvals")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('approval-keuangan') ? 'active' : '' }}"
                            href="/approval-keuangan"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="approval-keuangan">
                                Approval Keuangan
                            </span>

                            @if(($approvalKeuanganCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalKeuanganCount > 99 ? '99+' : $approvalKeuanganCount }}
                                    <span class="visually-hidden">approval keuangan</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can("view_hapus_buku")
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link position-relative {{ Request::is('lelang/hapus-buku') ? 'active' : '' }}"
                            href="/lelang/hapus-buku"
                        >
                            <i class="ri-checkbox-line"></i>
                            <span data-key="approval-keuangan">
                                Hapus Buku
                            </span>
                            @if(($approvalHapusBukuCount ?? 0) > 0)
                                <span class="badge rounded-pill bg-danger">
                                    {{ $approvalHapusBukuCount > 99 ? '99+' : $approvalHapusBukuCount }}
                                    <span class="visually-hidden">approval hapus buku</span>
                                </span>
                            @endif
                        </a>
                    </li>
                @endcan

                @canany(["view_user_management", "view_role_permissions", "view_tarif_settings", "view_bunga_adm_settings", "view_hps_settings", "view_patok_taksiran_settings"])
                    <li class="menu-title">
                        <i class="ri-more-fill"></i>
                        <span data-key="program">MANAJEMEN</span>
                    </li>
                @endcanany

                @canany(["view_user_management", "view_role_permissions"])
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link"
                            href="#userManagement"
                            data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="{{ Request::is("pengguna") || Request::is("izin-pengguna") ? "true" : "false" }}"
                            aria-controls="sidebarPages"
                        >
                            <i class="ri-article-line"></i>
                            <span data-key="barang">Manajemen Pengguna</span>
                        </a>
                        <div
                            class="collapse menu-dropdown {{ Request::is("users") || Request::is("izin-pengguna") ? "show" : "" }}"
                            id="userManagement"
                        >
                            <ul class="nav nav-sm flex-column">
                                @can("view_user_management")
                                    <li class="nav-item">
                                        <a
                                            href="/users"
                                            class="nav-link {{ Request::is("users") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="barang-jaminan"
                                        >
                                            Data Pengguna
                                        </a>
                                    </li>
                                @endcan

                                @can("view_role_permissions")
                                    <li class="nav-item">
                                        <a
                                            href="/izin-pengguna"
                                            class="nav-link {{ Request::is("izin-pengguna") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="kategori-kondisi"
                                        >
                                            Izin Pengguna
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endcanany

                @canany(["view_tarif_settings", "view_bunga_adm_settings", "view_hps_settings", "view_patok_taksiran_settings"])
                    <li class="nav-item">
                        <a
                            class="nav-link menu-link"
                            href="#pengaturan"
                            data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="{{ Request::is("pengaturan-tarif") || Request::is("bunga-admin") || Request::is("hps") || Request::is("pengaturan/patok-taksiran") || Request::is("pengaturan/izin") ? "true" : "false" }}"
                            aria-controls="sidebarPages"
                        >
                            <i class="ri-article-line"></i>
                            <span data-key="barang">Pengaturan</span>
                        </a>
                        <div
                            class="collapse menu-dropdown {{  Request::is("pengaturan-tarif") || Request::is("pengaturan-policy-surat-bukti-gadai") ? "show" : "" }}"
                            id="pengaturan"
                        >
                            <ul class="nav nav-sm flex-column">
                                @can("view_tarif_settings")
                                    <li class="nav-item">
                                        <a
                                            href="/pengaturan-tarif"
                                            class="nav-link {{ Request::is("pengaturan-tarif") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="barang-jaminan"
                                        >
                                            Pengaturan Tarif
                                        </a>
                                    </li>
                                @endcan

                                @can("view_policy_surat_bukti_gadai")
                                    <li class="nav-item">
                                        <a
                                            href="{{ route('policy-surat-bukti-gadai.index') }}"
                                            class="nav-link {{ Request::is("pengaturan-policy-surat-bukti-gadai") ? "active" : "" }}"
                                            role="button"
                                            aria-expanded="false"
                                            aria-controls="sidebarSignIn"
                                            data-key="kategori-kondisi"
                                        >
                                            Pengaturan Surat Bukti Gadai
                                        </a>
                                    </li>
                                @endcan

                                {{--
                                    @can('view_bunga_adm_settings')
                                    <li class="nav-item">
                                    <a href="/bunga-admin" class="nav-link {{ Request::is('bunga-admin') ? 'active' : '' }}" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="kategori-kondisi"> Pengaturan Bunga Adm
                                    </a>
                                    </li>
                                    @endcan
                                --}}
                                {{--
                                    @can('view_hps_settings')
                                    <li class="nav-item">
                                    <a href="/maintenance" class="nav-link {{ Request::is('hps') ? 'active' : '' }}" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="daftar-barang"> Pengaturan HPS
                                    </a>
                                    </li>
                                    @endcan
                                --}}
                                {{--
                                    @can('view_patok_taksiran_settings')
                                    <li class="nav-item">
                                    <a href="/pengaturan/patok-taksiran" class="nav-link {{ Request::is('pengaturan/patok-taksiran') ? 'active' : '' }}" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="daftar-barang"> Pengaturan Patok Taksiran
                                    </a>
                                    </li>
                                    @endcan
                                --}}
                                {{--
                                    <li class="nav-item">
                                    <a href="/pengaturan/izin" class="nav-link {{ Request::is('pengaturan/izin') ? 'active' : '' }}" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="izin"> Pengaturan Izin
                                    </a>
                                    </li>
                                --}}
                            </ul>
                        </div>
                    </li>
                @endcanany

                {{--
                    <li class="nav-item">
                    <a class="nav-link menu-link {{ Request::is('pengaturan-tarif') ? 'active' : '' }}" href="/pengaturan-tarif">
                    <i class="ri-tools-fill"></i> <span data-key="lelang">Pengaturan Tarif</span>
                    </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link menu-link {{ Request::is('bunga-admin') ? 'active' : '' }}" href="/bunga-admin">
                    <i class="ri-percent-line"></i> <span data-key="lelang">Pengaturan Bunga Adm</span>
                    </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link menu-link {{ Request::is('hps') ? 'active' : '' }}" href="/hps">
                    <i class="ri-percent-line"></i> <span data-key="lelang">Pengaturan HPS</span>
                    </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link menu-link {{ Request::is('/pengaturan/patok-taksiran') ? 'active' : '' }}" href="/pengaturan/patok-taksiran">
                    <i class="ri-percent-line"></i> <span data-key="lelang">Pengaturan Patok Taksiran</span>
                    </a>
                    </li>
                --}}
            </ul>
        </div>
    </div>
</div>
