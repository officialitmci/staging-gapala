@extends("template.index")

@section("title")
    Gapala | Role Permission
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
                        <h4 class="mb-sm-0">Pengaturan</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript: void(0);">
                                        Pengaturan
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Izin Akses
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                Role: {{ $role->name }}
                            </h5>
                        </div>
                        <div class="card-body">
                            @if (session("success"))
                                <div
                                    class="alert alert-success alert-dismissible fade show"
                                    role="alert"
                                >
                                    {{ session("success") }}
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="alert"
                                        aria-label="Close"
                                    ></button>
                                </div>
                            @endif

                            <form
                                action="{{ route("permission.update", $role->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method("PUT")
                                <table
                                    class="table align-middle table-nowrap mb-0"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col">Menu</th>
                                            <th scope="col">View</th>
                                            <th scope="col">Create</th>
                                            <th scope="col">Edit</th>
                                            <th scope="col">Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-bottom">
                                            <th scope="row">Dashboard</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_dashboard"
                                                        class="form-check-input"
                                                        {{ in_array("view_dashboard", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Kelola Kas Utama</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_financial"
                                                        class="form-check-input"
                                                        {{ in_array("view_financial", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td></td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="edit_financial"
                                                        class="form-check-input"
                                                        {{ in_array("edit_financial", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Kas Cabang</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_kas_cabang"
                                                        class="form-check-input"
                                                        {{ in_array("view_kas_cabang", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Transaksi Gadai</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        data-parent="transaksi_gadai"
                                                        {{
                                                            in_array("view_data_transactions", $rolePermissions) &&
                                                            in_array("create_data_transactions", $rolePermissions) &&
                                                            in_array("update_data_transactions", $rolePermissions) &&
                                                            in_array("delete_data_transactions", $rolePermissions) &&
                                                            in_array("view_customers", $rolePermissions) &&
                                                            in_array("create_customers", $rolePermissions) &&
                                                            in_array("update_customers", $rolePermissions) &&
                                                            in_array("delete_customers", $rolePermissions) &&
                                                            in_array("view_history_gadai", $rolePermissions) &&
                                                            in_array("create_history_gadai", $rolePermissions) &&
                                                            in_array("update_history_gadai", $rolePermissions) &&
                                                            in_array("delete_history_gadai", $rolePermissions)
                                                                ? "checked"
                                                                : ""
                                                        }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Data Customer
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_customers"
                                                        class="form-check-input"
                                                        {{ in_array("view_customers", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_customers"
                                                        class="form-check-input"
                                                        {{ in_array("update_customers", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Transaksi Gadai
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_data_transactions"
                                                        class="form-check-input"
                                                        {{ in_array("view_data_transactions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_data_transactions"
                                                        class="form-check-input"
                                                        {{ in_array("create_data_transactions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_data_transactions"
                                                        class="form-check-input"
                                                        {{ in_array("update_data_transactions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_data_transactions"
                                                        class="form-check-input"
                                                        {{ in_array("delete_data_transactions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                History Transaksi Gadai
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_history_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("view_history_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_history_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("create_history_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_history_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("update_history_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_history_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("delete_history_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Cek Nilai Taksiran
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_appraisals"
                                                        class="form-check-input"
                                                        {{ in_array("view_appraisals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="border-bottom">
                                            <th scope="row">Lelang</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        data-parent="lelang"
                                                        {{
                                                            in_array("view_auctions", $rolePermissions) &&
                                                            in_array("create_auctions", $rolePermissions) &&
                                                            in_array("update_auctions", $rolePermissions) &&
                                                            in_array("delete_auctions", $rolePermissions) &&
                                                            in_array("view_auction_results", $rolePermissions) &&
                                                            in_array("create_auction_results", $rolePermissions) &&
                                                            in_array("update_auction_results", $rolePermissions) &&
                                                            in_array("delete_auction_results", $rolePermissions)
                                                                ? "checked"
                                                                : ""
                                                        }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Daftar Lelang
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_auctions"
                                                        class="form-check-input"
                                                        {{ in_array("view_auctions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_auctions"
                                                        class="form-check-input"
                                                        {{ in_array("create_auctions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_auctions"
                                                        class="form-check-input"
                                                        {{ in_array("update_auctions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_auctions"
                                                        class="form-check-input"
                                                        {{ in_array("delete_auctions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Pendapatan Lelang
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_auction_results"
                                                        class="form-check-input"
                                                        {{ in_array("view_auction_results", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_auction_results"
                                                        class="form-check-input"
                                                        {{ in_array("create_auction_results", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_auction_results"
                                                        class="form-check-input"
                                                        {{ in_array("update_auction_results", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_auction_results"
                                                        class="form-check-input"
                                                        {{ in_array("delete_auction_results", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Barang</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        data-parent="barang"
                                                        {{
                                                            in_array("view_collateral_goods", $rolePermissions) &&
                                                            in_array("create_collateral_goods", $rolePermissions) &&
                                                            in_array("update_collateral_goods", $rolePermissions) &&
                                                            in_array("delete_collateral_goods", $rolePermissions) &&
                                                            in_array("view_goods_categories", $rolePermissions) &&
                                                            in_array("create_goods_categories", $rolePermissions) &&
                                                            in_array("update_goods_categories", $rolePermissions) &&
                                                            in_array("delete_goods_categories", $rolePermissions) &&
                                                            in_array("view_goods_conditions", $rolePermissions) &&
                                                            in_array("create_goods_conditions", $rolePermissions) &&
                                                            in_array("update_goods_conditions", $rolePermissions) &&
                                                            in_array("delete_goods_conditions", $rolePermissions) &&
                                                            in_array("view_goods_list", $rolePermissions) &&
                                                            in_array("create_goods_list", $rolePermissions) &&
                                                            in_array("update_goods_list", $rolePermissions) &&
                                                            in_array("delete_goods_list", $rolePermissions)
                                                                ? "checked"
                                                                : ""
                                                        }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Barang Jaminan
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_collateral_goods"
                                                        class="form-check-input"
                                                        {{ in_array("view_collateral_goods", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_collateral_goods"
                                                        class="form-check-input"
                                                        {{ in_array("create_collateral_goods", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_collateral_goods"
                                                        class="form-check-input"
                                                        {{ in_array("update_collateral_goods", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_collateral_goods"
                                                        class="form-check-input"
                                                        {{ in_array("delete_collateral_goods", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Daftar Barang
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_goods_list"
                                                        class="form-check-input"
                                                        {{ in_array("view_goods_list", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_goods_list"
                                                        class="form-check-input"
                                                        {{ in_array("create_goods_list", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_goods_list"
                                                        class="form-check-input"
                                                        {{ in_array("update_goods_list", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_goods_list"
                                                        class="form-check-input"
                                                        {{ in_array("delete_goods_list", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Harga Emas</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_gold_prices"
                                                        class="form-check-input"
                                                        {{ in_array("view_gold_prices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_gold_prices"
                                                        class="form-check-input"
                                                        {{ in_array("create_gold_prices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_gold_prices"
                                                        class="form-check-input"
                                                        {{ in_array("update_gold_prices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_gold_prices"
                                                        class="form-check-input"
                                                        {{ in_array("delete_gold_prices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Kantor Cabang</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_branch_offices"
                                                        class="form-check-input"
                                                        {{ in_array("view_branch_offices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_branch_offices"
                                                        class="form-check-input"
                                                        {{ in_array("create_branch_offices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_branch_offices"
                                                        class="form-check-input"
                                                        {{ in_array("update_branch_offices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_branch_offices"
                                                        class="form-check-input"
                                                        {{ in_array("delete_branch_offices", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Approval Gadai</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_approvals_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("view_approvals_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_approvals_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("create_approvals_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_approvals_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("update_approvals_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_approvals_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("delete_approvals_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Approval Customer</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_approvals_customer"
                                                        class="form-check-input"
                                                        {{ in_array("view_approvals_customer", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_approvals_customer"
                                                        class="form-check-input"
                                                        {{ in_array("create_approvals_customer", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_approvals_customer"
                                                        class="form-check-input"
                                                        {{ in_array("update_approvals_customer", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_approvals_customer"
                                                        class="form-check-input"
                                                        {{ in_array("delete_approvals_customer", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Approval Tutup Kasir
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_kasir_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("view_kasir_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_kasir_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("create_kasir_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_kasir_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("update_kasir_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_kasir_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("delete_kasir_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Approval Buka Kasir
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_opening_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("view_opening_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_opening_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("create_opening_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_opening_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("update_opening_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_opening_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("delete_opening_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Approval Keuangan
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_financial_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("view_financial_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_financial_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("create_financial_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_financial_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("update_financial_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_financial_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("delete_financial_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Approval Barang</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_item_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("view_item_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_item_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("create_item_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_item_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("update_item_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_item_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("delete_item_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Hapus Buku
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_hapus_buku"
                                                        class="form-check-input"
                                                        {{ in_array("view_hapus_buku", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_hapus_buku"
                                                        class="form-check-input"
                                                        {{ in_array("create_hapus_buku", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_hapus_buku"
                                                        class="form-check-input"
                                                        {{ in_array("update_hapus_buku", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_hapus_buku"
                                                        class="form-check-input"
                                                        {{ in_array("delete_hapus_buku", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Line Approval</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_line_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("view_line_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_line_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("create_line_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_line_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("update_line_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_line_approvals"
                                                        class="form-check-input"
                                                        {{ in_array("delete_line_approvals", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="border-bottom">
                                            <th scope="row">
                                                Manajemen Pengguna
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        data-parent="manajemen_pengguna"
                                                        {{
                                                            in_array("view_user_management", $rolePermissions) &&
                                                            in_array("create_user_management", $rolePermissions) &&
                                                            in_array("update_user_management", $rolePermissions) &&
                                                            in_array("delete_user_management", $rolePermissions) &&
                                                            in_array("view_role_permissions", $rolePermissions) &&
                                                            in_array("update_role_permissions", $rolePermissions)
                                                                ? "checked"
                                                                : ""
                                                        }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Data Pengguna
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_user_management"
                                                        class="form-check-input"
                                                        {{ in_array("view_user_management", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_user_management"
                                                        class="form-check-input"
                                                        {{ in_array("create_user_management", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_user_management"
                                                        class="form-check-input"
                                                        {{ in_array("update_user_management", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_user_management"
                                                        class="form-check-input"
                                                        {{ in_array("delete_user_management", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Role Permission
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_role_permissions"
                                                        class="form-check-input"
                                                        {{ in_array("view_role_permissions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_role_permissions"
                                                        class="form-check-input"
                                                        {{ in_array("create_role_permissions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>

                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_role_permissions"
                                                        class="form-check-input"
                                                        {{ in_array("update_role_permissions", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                ></div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row">Pengaturan</th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        data-parent="pengaturan"
                                                        {{
                                                            in_array("view_tarif_settings", $rolePermissions) &&
                                                            in_array("create_tarif_settings", $rolePermissions) &&
                                                            in_array("update_tarif_settings", $rolePermissions) &&
                                                            in_array("delete_tarif_settings", $rolePermissions) &&
                                                            in_array("view_bunga_adm_settings", $rolePermissions) &&
                                                            in_array("create_bunga_adm_settings", $rolePermissions) &&
                                                            in_array("update_bunga_adm_settings", $rolePermissions) &&
                                                            in_array("delete_bunga_adm_settings", $rolePermissions) &&
                                                            in_array("view_hps_settings", $rolePermissions) &&
                                                            in_array("create_hps_settings", $rolePermissions) &&
                                                            in_array("update_hps_settings", $rolePermissions) &&
                                                            in_array("delete_hps_settings", $rolePermissions) &&
                                                            in_array("view_patok_taksiran_settings", $rolePermissions) &&
                                                            in_array("create_patok_taksiran_settings", $rolePermissions) &&
                                                            in_array("update_patok_taksiran_settings", $rolePermissions) &&
                                                            in_array("delete_patok_taksiran_settings", $rolePermissions) &&
                                                            in_array("view_policy_surat_bukti_gadai", $rolePermissions)
                                                                ? "checked"
                                                                : ""
                                                        }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Pengaturan Tarif
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_tarif_settings"
                                                        class="form-check-input"
                                                        {{ in_array("view_tarif_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_tarif_settings"
                                                        class="form-check-input"
                                                        {{ in_array("create_tarif_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_tarif_settings"
                                                        class="form-check-input"
                                                        {{ in_array("update_tarif_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_tarif_settings"
                                                        class="form-check-input"
                                                        {{ in_array("delete_tarif_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Pengaturan Bunga Adm
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_bunga_adm_settings"
                                                        class="form-check-input"
                                                        {{ in_array("view_bunga_adm_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_bunga_adm_settings"
                                                        class="form-check-input"
                                                        {{ in_array("create_bunga_adm_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="update_bunga_adm_settings"
                                                        class="form-check-input"
                                                        {{ in_array("update_bunga_adm_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="delete_bunga_adm_settings"
                                                        class="form-check-input"
                                                        {{ in_array("delete_bunga_adm_settings", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="border-bottom">
                                            <th>
                                                <span class="ms-4">-</span>
                                                Pengaturan Surat Bukti Gadai
                                            </th>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="view_policy_surat_bukti_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("view_policy_surat_bukti_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td></td>
                                            <td>
                                                <div
                                                    class="form-check form-switch form-switch-md"
                                                    dir="ltr"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="create_policy_surat_bukti_gadai"
                                                        class="form-check-input"
                                                        {{ in_array("create_policy_surat_bukti_gadai", $rolePermissions) ? "checked" : "" }}
                                                    />
                                                </div>
                                            </td>
                                            <td></td>
                                        </tr>

                                        {{--
                                            <tr class="border-bottom">
                                            <th><span class="ms-4">-</span> Pengaturan Izin</th>
                                            <td>
                                            <div class="form-check form-switch form-switch-md" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="customSwitchsizelg" checked="">
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-check form-switch form-switch-md" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="customSwitchsizelg" checked="">
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-check form-switch form-switch-md" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="customSwitchsizelg" checked="">
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-check form-switch form-switch-md" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="customSwitchsizelg" checked="">
                                            </div>
                                            </td>
                                            </tr>
                                        --}}
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-end mt-3">
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        <i
                                            class="ri-save-line align-bottom me-1"
                                        ></i>
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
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

    <!-- Parent-Child Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBody = document.querySelector('tbody');
            const rows = Array.from(tableBody.querySelectorAll('tr'));

            // First pass: identify which rows have children
            const rowsWithChildren = new Set();

            for (let i = 0; i < rows.length; i++) {
                const currentRow = rows[i];
                const firstCell = currentRow.querySelector('th');
                const hasIndent = firstCell.innerHTML.includes(
                    '<span class="ms-4">-</span>',
                );

                // If this row has no indent, check if the next row(s) have indent
                if (!hasIndent && i + 1 < rows.length) {
                    const nextRow = rows[i + 1];
                    const nextFirstCell = nextRow.querySelector('th');
                    const nextHasIndent = nextFirstCell.innerHTML.includes(
                        '<span class="ms-4">-</span>',
                    );

                    // If the next row has indent, this is a parent row
                    if (nextHasIndent) {
                        rowsWithChildren.add(i);
                    }
                }
            }

            // Group rows by parent-child relationship
            const groups = [];
            let currentGroup = null;

            rows.forEach((row, index) => {
                const firstCell = row.querySelector('th');
                const hasIndent = firstCell.innerHTML.includes(
                    '<span class="ms-4">-</span>',
                );
                const checkbox = row.querySelector('input[type="checkbox"]');

                if (!hasIndent && rowsWithChildren.has(index)) {
                    // This is a parent row with children
                    if (currentGroup) {
                        groups.push(currentGroup);
                    }
                    currentGroup = {
                        parent: row,
                        parentCheckbox: checkbox,
                        children: [],
                    };
                } else if (hasIndent) {
                    // This is a child row
                    if (currentGroup) {
                        currentGroup.children.push({
                            row: row,
                            checkboxes: Array.from(
                                row.querySelectorAll('input[type="checkbox"]'),
                            ),
                        });
                    }
                }
                // Standalone rows (no indent and no children) are ignored
            });

            // Add the last group
            if (currentGroup && currentGroup.children.length > 0) {
                groups.push(currentGroup);
            }

            // Function to update all children based on parent state
            function updateChildren(group, isChecked) {
                group.children.forEach((child) => {
                    child.checkboxes.forEach((checkbox) => {
                        checkbox.checked = isChecked;
                    });
                });
            }

            // Function to update parent based on children state
            function updateParent(group) {
                let anyChecked = false;

                group.children.forEach((child) => {
                    child.checkboxes.forEach((checkbox) => {
                        if (checkbox.checked) {
                            anyChecked = true;
                        }
                    });
                });

                if (group.parentCheckbox) {
                    group.parentCheckbox.checked = anyChecked;
                }
            }

            // Add event listeners to parent checkboxes
            groups.forEach((group) => {
                if (group.parentCheckbox) {
                    group.parentCheckbox.addEventListener(
                        'change',
                        function () {
                            updateChildren(group, this.checked);
                        },
                    );
                }

                // Add event listeners to all child checkboxes
                group.children.forEach((child) => {
                    child.checkboxes.forEach((checkbox) => {
                        checkbox.addEventListener('change', function () {
                            updateParent(group);
                        });
                    });
                });
            });

            // Initialize: sync parent with children state on page load
            groups.forEach((group) => {
                if (group.parentCheckbox) {
                    updateParent(group);
                }
            });
        });
    </script>
@endpush
