<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Manajemen_Pengguna\UserController;
use App\Http\Controllers\Barang\ItemController;
use App\Http\Controllers\Barang\CategoryController;
use App\Http\Controllers\Barang\KategoriController;
use App\Http\Controllers\Transaksi_Gadai\TaksiranController;
use App\Http\Controllers\Transaksi_Gadai\TransactionController;
use App\Http\Controllers\Transaksi_Gadai\TransactionApprovalController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\DeletionBookController;
use App\Http\Controllers\PhoneScrapingController;
use App\Http\Controllers\GoldController;
use App\Http\Controllers\FinancialApprovalController;
use App\Http\Controllers\BranchCashReportController;
use App\Http\Controllers\ItemAuctionController;
use App\Http\Controllers\KasCabangController;
use App\Http\Controllers\LineApprovalController;
use App\Http\Controllers\PendapatanLelangController;
use App\Http\Controllers\PolicySuratBuktiGadaiController;
use App\Http\Controllers\Print\SbgController;
use App\Http\Controllers\LoanReminderController;
use Illuminate\Support\Facades\Route;

Route::get('/phpinfo-test', function () {
    phpinfo();
});

Route::get("/kas-cabang", [KasCabangController::class, "index"] )->middleware("auth")->name("kas-cabang");
Route::get("/kas-cabang/report/download", [BranchCashReportController::class, "download"])
    ->middleware("auth")
    ->name("kas-cabang.report.download");
Route::get('kas-cabang/uang-kelebihan', [KasCabangController::class, 'uangKelebihan'])->name('uang-kelebihan');
Route::post('/kas-cabang/alokasi-uang-kelebihan', [KasCabangController::class, 'alokasiUangKelebihan'])
    ->name('kas-cabang.alokasi-uang-kelebihan');
Route::match(['get', 'post'], '/cek-estimasi-gadai', [TransactionController::class, 'landingPage'])
    ->name('landing.breakdown');

// Authentication Routes
Route::middleware("guest")->group(function () {
    Route::get("/login", [LoginController::class, "showLoginForm"])->name(
        "login",
    );
    Route::post("/login", [LoginController::class, "login"])->name(
        "login.post",
    );
});

Route::get("/locations/cities", [CustomerController::class, "cities"])->name(
    "locations.cities",
);
Route::get("/locations/subdistricts", [
    CustomerController::class,
    "subdistricts",
])->name("locations.subdistricts");
Route::get("/locations/villages", [
    CustomerController::class,
    "villages",
])->name("locations.villages");

Route::get("/ping", function () {
    return response()->json(["message" => "pong"], 200);
});

Route::post("/scraping/phone", [
    PhoneScrapingController::class,
    "search",
])->name("scraping.phone");

Route::post("/logout", [LoginController::class, "logout"])
    ->name("logout")
    ->middleware("auth");

// Protected Routes
Route::middleware("auth")->group(function () {
    Route::get("/harga-emas", [GoldController::class, "index"])
        ->middleware("permission:view_gold_prices")
        ->name("harga-emas.index");

    Route::post("/harga-emas/refresh", [GoldController::class, "refresh"])
        ->middleware("permission:update_gold_prices")
        ->name("harga-emas.refresh");

    // Dashboard routes
    Route::get("/dashboard", [DashboardController::class, "index"])
        ->middleware("permission:view_dashboard")
        ->name("dashboard");

    Route::get('/transaksi-gadai/transaksi-jatuh-tempo', [DashboardController::class, 'indexJatuhTempo'])
    ->middleware("permission:view_dashboard")
    ->name('transaksi-gadai.transaksi-jatuh-tempo');

    Route::get("/calculator", function () {
        return view("pages.calculator.index");
    })->name("calculator");

    // Redirect root to dashboard
    Route::get("/", function () {
        return redirect()->route("dashboard");
    });

    Route::get("/taksiran", [TaksiranController::class, "index"])
        ->middleware("permission:view_appraisals")
        ->name("taksiran.index");
    Route::post("/taksiran", [TaksiranController::class, "index"])
        ->middleware("permission:view_appraisals")
        ->name("taksiran.filter");

    // User management routes
    Route::get("/users", [UserController::class, "index"])
        ->middleware("permission:view_user_management")
        ->name("users.index");
    Route::post("/users/store", [UserController::class, "store"])
        ->middleware("permission:create_user_management")
        ->name("users.store");
    Route::put("/users/{user}", [UserController::class, "update"])
        ->middleware("permission:update_user_management")
        ->name("users.update");
    Route::delete("/users/{user}", [UserController::class, "destroy"])
        ->middleware("permission:delete_user_management")
        ->name("users.destroy");
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->middleware("permission:delete_user_management")
        ->name('users.reset-password');

    // Branch management routes
    Route::get("/branches", [BranchController::class, "index"])
        ->middleware("permission:view_branch_offices")
        ->name("branches.index");
    Route::post("/branches", [BranchController::class, "store"])
        ->middleware("permission:create_branch_offices")
        ->name("branches.store");
    Route::put("/branches/{branch}", [BranchController::class, "update"])
        ->middleware("permission:update_branch_offices")
        ->name("branches.update");
    Route::delete("/branches/{branch}", [BranchController::class, "destroy"])
        ->middleware("permission:delete_branch_offices")
        ->name("branches.destroy");

    // Branch approval routes
    Route::get("/branches/approval", [BranchController::class, "approvalIndex"])
        ->middleware("permission:view_kasir_approvals")
        ->name("branches.approval");
    Route::get("/branches/approval-opening", [
        BranchController::class,
        "approvalOpeningIndex",
    ])
        ->middleware("permission:view_opening_approvals")
        ->name("branches.approval.opening");
    Route::get("/branches/{branch}", [BranchController::class, "show"])
        ->middleware("permission:view_kasir_approvals")
        ->name("branches.show");
    Route::post("/branch/close", [BranchController::class, "close"])
        ->name("branch.close")
        ->middleware("auth");
    Route::post("/branch/open", [BranchController::class, "open"])
        ->name("branch.open")
        ->middleware("auth");
    Route::post("/branch/open-manual", [BranchController::class, "openManual"])
        ->name("branch.open.manual")
        ->middleware("auth");
    Route::post("/branches/approve-opening/{id}", [
        BranchController::class,
        "approveOpening",
    ])
        ->middleware("permission:update_opening_approvals")
        ->name("branch.approve.opening");
    Route::post("/branches/reject-opening/{id}", [
        BranchController::class,
        "rejectOpening",
    ])
        ->middleware("permission:update_opening_approvals")
        ->name("branch.reject.opening");
    Route::post("/branches/approve-closing/{id}", [
        BranchController::class,
        "approveClosing",
    ])
        ->middleware("permission:update_kasir_approvals")
        ->name("branch.approve.closing");
    Route::post("/branches/reject-closing/{id}", [
        BranchController::class,
        "rejectClosing",
    ])
        ->middleware("permission:update_kasir_approvals")
        ->name("branch.reject.closing");

    // Financial approval routes
    Route::get("/approval-keuangan", [
        FinancialApprovalController::class,
        "index",
    ])
        ->middleware("permission:view_financial_approvals")
        ->name("approval-keuangan.index");
    Route::post("/financial-approval", [
        FinancialApprovalController::class,
        "store",
    ])->name("financial-approval.store");
    Route::post("/financial-approval/approve/{id}", [
        FinancialApprovalController::class,
        "approve",
    ])
        ->middleware("permission:update_financial_approvals")
        ->name("financial-approval.approve");
    Route::post("/financial-approval/reject/{id}", [
        FinancialApprovalController::class,
        "reject",
    ])
        ->middleware("permission:update_financial_approvals")
        ->name("financial-approval.reject");
    Route::get("/detail-kas", [
        FinancialApprovalController::class,
        "detailKas",
    ])->name("detail-kas");

    Route::post('financial-log/head-office/add', [FinancialApprovalController::class, 'addIncomeHead'])
    ->name('financial-log.store');

    // Items management routes
    Route::get("/items", [ItemController::class, "index"])
        ->middleware("permission:view_goods_list")
        ->name("item.index");
    Route::post("/barang/store", [ItemController::class, "store"])->name(
        "items.store.old",
    );
    Route::put("/barang/{id}", [ItemController::class, "update"])
        ->middleware("permission:update_goods_list")
        ->name("items.update");
    Route::delete("/barang/{id}", [ItemController::class, "destroy"])
        ->middleware("permission:delete_goods_list")
        ->name("items.destroy");
    Route::post("/items/import", [ItemController::class, "import"])->name(
        "items.import",
    );

    // Cascading navigation routes

    Route::prefix('/daftar-barang')->group(function () {
        Route::get('/', [KategoriController::class, 'index'])
            ->middleware('permission:view_goods_list')
            ->name('items.categories');
        Route::get('/category-items/{category_name}', [ItemController::class, 'itemsByCategory'])
            ->middleware('permission:view_goods_list')
            ->name('items.category-items');

        Route::get('/add-kategori-barang', function () {
            return view('pages.barang.kategori-barang.create');
        })->middleware('permission:create_goods_list')
            ->name('items.categories.add');

        Route::post('/kategori', [KategoriController::class, 'store'])
            ->middleware('permission:create_goods_list')
            ->name('kategori.store');
        Route::get('/items/approval', [ItemController::class, 'approvalIndex'])
            ->middleware('permission:view_item_approvals')
            ->name('items.approval');
        Route::get('/brands-items/{category_name}', [ItemController::class, 'brands'])
            ->middleware('permission:view_goods_list')
            ->name('items.brands');
        Route::post('/brands/store', [ItemController::class, 'storeBrand'])
            ->middleware('permission:create_goods_list')
            ->name('brands.store');
        Route::delete('/brands/{id}', [ItemController::class, 'destroyBrands'])
            ->middleware('permission:delete_goods_list')
            ->name('brands.destroy');
        Route::post('/brands/{id}/approve-deletion', [ItemController::class, 'approveBrandDeletion'])
            ->middleware('permission:update_goods_list')
            ->name('brands.approve-deletion');
        Route::post('/brands/{id}/reject-deletion', [ItemController::class, 'rejectBrandDeletion'])
            ->middleware('permission:update_goods_list')
            ->name('brands.reject-deletion');
        Route::get('/items/{brand_id}', [ItemController::class, 'items'])
            ->middleware('permission:view_goods_list')
            ->name('items.brand-items');
        Route::post('/items/store', [ItemController::class, 'storeItem'])
            ->middleware('permission:create_goods_list')
            ->name('items.store');
        Route::put('/items/{id}', [ItemController::class, 'updateItems'])
            ->middleware('permission:update_goods_list')
            ->name('items.update');
        Route::post('/items/{id}/approve', [ItemController::class, 'approveItem'])
            ->middleware('permission:update_goods_list')
            ->name('items.approve');
        Route::post('/items/{id}/reject', [ItemController::class, 'rejectItem'])
            ->middleware('permission:update_goods_list')
            ->name('items.reject');
        Route::post('/items/approve-all', [ItemController::class, 'approveAllItems'])
            ->middleware('permission:update_goods_list')
            ->name('items.approve-all');
        Route::post('/items/{id}/approve-deletion', [ItemController::class, 'approveDeletion'])
            ->middleware('permission:update_goods_list')
            ->name('items.approve-deletion');
        Route::post('/items/{id}/reject-deletion', [ItemController::class, 'rejectDeletion'])
            ->middleware('permission:update_goods_list')
            ->name('items.reject-deletion');
    });

    // Barang jaminan routes
    Route::get('/barang-jaminan', [ItemController::class, 'itemCollateral'])
        ->middleware('permission:view_goods_list')
        ->name('items.collateral');


    // Categories management routes
    Route::get('/categories', [CategoryController::class, 'index'])
        ->middleware('permission:view_goods_list')
        ->name('category.index');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
        ->middleware('permission:update_goods_list')
        ->name('categories.edit');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])
        ->middleware('permission:view_goods_list')
        ->name('categories.show');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('permission:create_goods_list')
        ->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->middleware('permission:update_goods_list')
        ->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->middleware('permission:delete_goods_list')
        ->name('categories.destroy');
    Route::post('/categories/{id}/approve-deletion', [CategoryController::class, 'approveDeletion'])
        ->middleware('permission:update_goods_list')
        ->name('categories.approve-deletion');
    Route::post('/categories/{id}/reject-deletion', [CategoryController::class, 'rejectDeletion'])
        ->middleware('permission:update_goods_list')
        ->name('categories.reject-deletion');


    // Frontend routes
    Route::get("/maintenance", function () {
        return view("Maintenance.index");
    });

    Route::get('/line-approval', [LineApprovalController::class, 'index'])->name('line-approval.index');
    Route::put('/line-approval', [LineApprovalController::class, 'update'])->name('line-approval.update');

    // Transaksi Gadai routes
    Route::get('/transaksi-gadai/input-data-transaksi', [TransactionController::class, 'create'])
        ->middleware('permission:create_data_transactions')
        ->name('transaksi.create');

    Route::post('/transaksi-gadai/input-data-transaksi', [TransactionController::class, 'store'])
        ->middleware('permission:create_data_transactions')
        ->name('transaksi.store');

    Route::get("/transaksi-gadai/cetak-sbg/{no_sbg}", [
        SbgController::class,
        "step4",
    ])
        ->middleware("permission:create_data_transactions")
        ->name("transaksi.sbg.step4");

    Route::get("/transaksi-gadai/cetak-sbg/{no_sbg}/preview", [
        SbgController::class,
        "preview",
    ])
        ->middleware("permission:create_data_transactions")
        ->name("transaksi.sbg.preview");

    Route::get("/transaksi-gadai/cetak-sbg/{no_sbg}/print", [
        SbgController::class,
        "print",
    ])
        ->middleware("permission:create_data_transactions")
        ->name("transaksi.sbg.print");

    Route::get("/transaksi-gadai/cetak-sbg/{no_sbg}/download", [
        SbgController::class,
        "download",
    ])
        ->middleware("permission:create_data_transactions")
        ->name("transaksi.sbg.download");

    Route::post("/transaksi-gadai/cetak-sbg/{no_sbg}/topup", [
        SbgController::class,
        "topupQuota",
    ])
        ->middleware("permission:create_data_transactions")
        ->name("transaksi.sbg.topup");


    Route::get('/transaksi-gadai/private-file/{path}', [TransactionController::class, 'privateFile'])
        ->where('path', '.*')
        ->middleware('permission:view_data_transactions')
        ->name('transaksi.private-file');

    Route::get('/transaksi-gadai/cek-nilai-taksiran', function () {
        return view('pages.transaksi-gadai.cek-nilai-taksiran.index');
    })->middleware('permission:view_appraisals');

    // Approval Gadai routes
    Route::prefix('/approval-gadai')->group(function () {
        Route::get('/', [TransactionApprovalController::class, 'index'])->name('approval-gadai.index');
        Route::get('/{id}/detail', [TransactionApprovalController::class, 'detail'])
            ->whereNumber('id')
            ->name('approval-gadai.detail');
        Route::post('/{id}/approve', [TransactionApprovalController::class, 'approve'])
            ->whereNumber('id')
            ->middleware('permission:update_data_transactions')
            ->name('approval-gadai.approve');
        Route::post('/{id}/reject', [TransactionApprovalController::class, 'reject'])
            ->whereNumber('id')
            ->middleware('permission:update_data_transactions')
            ->name('approval-gadai.reject');
    });

    Route::post('/transaksi-gadai/{transactionId}/ajukan-hapus-denda', [TransactionApprovalController::class, 'requestHapusDenda'])
        ->whereNumber('transactionId')
        ->middleware('permission:create_data_transactions')
        ->name('transaksi.approval.request-hapus-denda');

    Route::get("/transaksi-gadai/approval", [
        TransactionApprovalController::class,
        "index",
    ])->name("transaksi.approval.index");

    Route::post("/transaksi-gadai/approval/{id}/resubmit-revision", [
        TransactionApprovalController::class,
        "resubmitRevision",
    ])
        ->whereNumber("id")
        ->middleware("permission:view_data_transactions")
        ->middleware(
            \App\Http\Middleware\EnsureTransactionApprovalRequester::class,
        )
        ->name("transaksi.approval.resubmit-revision");

    Route::get("/transactions/history", [
        TransactionController::class,
        "history",
    ])
        ->middleware("permission:view_history_gadai")
        ->name("transactions.history");

    Route::post("/transactions/{sbg}/loan-payment", [
        TransactionController::class,
        "loanPayment",
    ])->name("transactions.loan-payment");

    Route::get("/transaction/{sbg}", [TransactionController::class, "show"])
        ->where("transactionNumber", "[A-Za-z0-9\-]+")
        ->middleware("permission:view_history_gadai")
        ->name("transaction.show");

    Route::get("/detail-transaksi", function () {
        return redirect("/transaksi-gadai/history");
    })->middleware("permission:view_history_gadai");

    Route::get('/transaksi/{transaction}/print', [TransactionController::class, 'printReceipt'])
    ->name('transaksi.print');

    Route::get('/transaksi/{transaction}/print-renewal', [TransactionController::class, 'printRenewalReceipt'])
    ->name('transaksi.print-renewal');

    // Customer routes
    Route::get("/customer", [CustomerController::class, "index"])->name(
        "customer.index",
    );

    Route::post("/customer/{customer}/kualitas", [
        CustomerController::class,
        "updateKualitas",
    ])
        ->middleware("role:Superadmin|Admin|Supervisor")
        ->name("customer.kualitas.update");

    Route::get("/customer/{customer}", [
        CustomerController::class,
        "show",
    ])->name("customer.show");

    Route::put("/customer/{customer}", [
        CustomerController::class,
        "update",
    ])->name("customer.update");

    Route::get('/customer-approval', [CustomerController::class, 'waitingIndex'])
    ->name('customer-approval.index');

    Route::get('/customer-approval/{customer}', [CustomerController::class, 'waitingShow'])
    ->name('customer-approval.detail');

    Route::post('/customer-approval/{customer}/approve', [CustomerController::class, 'approve'])
    ->name('customer-approval.approve');

    Route::post('/customer-approval/{customer}/reject', [CustomerController::class, 'reject'])
        ->name('customer-approval.reject');

    Route::get('/detail-kategori-barang', function () {
        return view('pages.barang.kategori-barang.detail');
    })->middleware('permission:view_goods_list');

    Route::get('/kondisi-barang', function () {
        return view('pages.barang.kondisi-barang.index');
    })->middleware('permission:view_goods_conditions');

    Route::get("/izin-pengguna", [PermissionController::class, "index"])
        ->middleware("permission:view_role_permissions")
        ->name("permission.index");
    Route::post('/roles', [PermissionController::class, 'store'])
        ->middleware('permission:create_role_permissions')
        ->name('roles.store');
    Route::get("/permission/{roleId}", [PermissionController::class, "show"])
        ->middleware("permission:view_role_permissions")
        ->name("permission.show");
    Route::put("/permission/{roleId}", [PermissionController::class, "update"])
        ->middleware("permission:update_role_permissions")
        ->name("permission.update");

    Route::get('/lelang/daftar-lelang', [ItemAuctionController::class, 'index'])
        ->middleware('permission:view_auctions')
        ->name('item-auctions.index');
    Route::get('/lelang/daftar-lelang/{itemAuction}', [ItemAuctionController::class, 'show'])
        ->middleware('permission:view_auctions')
        ->name('item-auctions.show');
    Route::post('/lelang/daftar-lelang/{itemAuction}/process', [ItemAuctionController::class, 'processAuction'])
        ->middleware('permission:update_auctions')
        ->name('item-auctions.process');
    Route::get('/lelang/daftar-lelang/{itemAuction}/print-receipt', [ItemAuctionController::class, 'printReceipt'])
        ->name('lelang.daftar-lelang.print-receipt');
    Route::post('/lelang/daftar-lelang/{itemAuction}/request-delete-book', [ItemAuctionController::class, 'requestDeleteBook'])
        ->name('item-auctions.request-delete-book');

    Route::get('/lelang/hapus-buku', [DeletionBookController::class, 'index'])
        ->name('book-deletions.index');
    Route::post('/lelang/hapus-buku/{bookDeletion}/approve', [DeletionBookController::class, 'approve'])
        ->name('book-deletions.approve');
    Route::post('/lelang/hapus-buku/{bookDeletion}/reject', [DeletionBookController::class, 'reject'])
        ->name('book-deletions.reject');

    Route::get("/bunga-admin", function () {
        return view("pages.pengaturan-bunga-adm.index");
    })->middleware("permission:view_bunga_adm_settings");

    Route::get("/pengaturan-tarif", function () {
        return view("pages.pengaturan-tarif.index");
    })->middleware("permission:view_tarif_settings");

    Route::get("/lelang/pendapatan-lelang", [PendapatanLelangController::class, 'index'])->middleware("permission:view_auction_results");
    Route::get("/lelang/pendapatan-lelang/detail/{branchId}", [PendapatanLelangController::class, 'show'])->middleware("permission:view_auction_results");
    Route::post('/setor-pendapatan/{branchId}', [PendapatanLelangController::class, 'setorPendapatanLelang'])->name('setor.pendapatan');
    Route::post('/penarikan-kelebihan/{auctionProfitId}', [PendapatanLelangController::class, 'tarikUangKelebihan']);

    Route::get("/pengaturan/patok-taksiran", function () {
        return view("pages.pengaturan.patok-taksiran-plafon-pinjaman.index");
    })->middleware("permission:view_patok_taksiran_settings");

    // Profile management routes

    Route::prefix("pengaturan-profile")->group(function () {
        Route::get("/", [ProfileController::class, "index"])->name(
            "profile.index",
        );
        Route::post("/", [ProfileController::class, "update"])->name(
            "profile.update",
        );
        Route::post("/change-password", [
            ProfileController::class,
            "changePassword",
        ])->name("profile.change-password");
    });

    Route::prefix('/pengaturan-policy-surat-bukti-gadai')->group(function () {
        Route::get('/', [PolicySuratBuktiGadaiController::class, 'index'])
            ->middleware('permission:view_policy_surat_bukti_gadai')
            ->name('policy-surat-bukti-gadai.index');
        Route::get('/preview', [PolicySuratBuktiGadaiController::class, 'preview'])
            ->middleware('permission:view_policy_surat_bukti_gadai')
            ->name('pengaturan-surat-bukti-gadai.preview');
        Route::post('/store', [PolicySuratBuktiGadaiController::class, 'store'])
            ->middleware('permission:create_policy_surat_bukti_gadai')
            ->name('pengaturan-surat-bukti-gadai.store');
        Route::put('/points/{point}', [PolicySuratBuktiGadaiController::class, 'update'])
            ->middleware('permission:create_policy_surat_bukti_gadai')
            ->name('pengaturan-surat-bukti-gadai.points.update');
        Route::delete('/points/{point}', [PolicySuratBuktiGadaiController::class, 'destroy'])
            ->middleware('permission:create_policy_surat_bukti_gadai')
            ->name('pengaturan-surat-bukti-gadai.points.destroy');
    });

    Route::get("/api/sessions", [
        ProfileController::class,
        "getSessions",
    ])->name("profile.sessions");
    Route::delete("/api/sessions/{sessionId}", [
        ProfileController::class,
        "logoutSession",
    ])->name("profile.session.delete");
    Route::post("/api/logout-all", [
        ProfileController::class,
        "logoutAll",
    ])->name("profile.logout-all");
});


Route::get("/sbg", function () {
    abort(404);
})->middleware("auth");

Route::get("/sbg/{no_sbg}", [SbgController::class, "download"])
    ->middleware("auth")
    ->middleware("permission:create_data_transactions")
    ->name("sbg.download");

Route::get("/bukti-pelunasan", function () {
        return view("pages.surat-bukti.pelunasan");
    });

Route::get('/transaksi-gadai/{sbg}/reminder-whatsapp', [LoanReminderController::class, 'whatsapp'])
    ->name('transaksi-gadai.reminder-whatsapp');
