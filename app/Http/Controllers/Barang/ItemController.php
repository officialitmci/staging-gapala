<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\Brand;
use App\Models\GoldItem;
use App\Models\PawnItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Imports\ItemImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with("category")
            ->where("approval_status", "approved")
            ->orderBy("created_at", "desc")
            ->get();

        $categories = Category::orderBy("name")->get();

        return view(
            "pages.barang.daftar-barang.index",
            compact("items", "categories"),
        );
    }

    /**
     * Display barang jaminan (collateral items) with customer CIF
     */
    public function itemCollateral()
    {
        $pawnItems = PawnItem::with(['loans.customer', 'item.brand.category', 'goldItem.category', 'vehicleItem.category'])
            ->whereHas('loans')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.barang.barang-jaminan.index', compact('pawnItems'));
    }


    /**
     * Display brands for a specific category
     */
    public function brands($category_name)
    {
        $category = Category::where("name", $category_name)->firstOrFail();
        $brands = $category->brands()->orderBy("name")->get();
        $items_count = [];
        foreach ($brands as $brand) {

            $items_count[$brand->id] = $brand->items()
                ->where('approval_status', 'approved')
                ->count();
        }

        return view(
            "pages.barang.daftar-barang.brands",
            compact("brands", "category", "items_count"),
        );
    }

    /**
     * Store a new brand
     */
    public function storeBrand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "category_id" => "required|exists:categories,id",
            "name" => "required|string|max:255",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validator->errors()->first(),
                ],
                422,
            );
        }

        try {
            Brand::create([
                "category_id" => $request->category_id,
                "name" => $request->name,
                "created_by" => Auth::id(),
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Brand berhasil ditambahkan",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menambahkan brand",
                ],
                500,
            );
        }
    }

    /**
     * Display items for a specific brand
     */
    public function items($brand_id)
    {
        $brand = Brand::where("id", $brand_id)->firstOrFail();
        $items = $brand
            ->items()
            ->with("brand.category")
            ->where("approval_status", "approved")
            ->orderBy("name")
            ->get();

        return view(
            "pages.barang.daftar-barang.items",
            compact("items", "brand"),
        );
    }

    public function itemsByCategory($category_name)
    {
        $category = Category::where("name", $category_name)->firstOrFail();

        // 🔥 Jika GOLD → ambil dari GoldItem
        if ($category->is_gold == 1) {
            $items = GoldItem::where("category_id", $category->id)
                ->orderBy("name")
                ->get();

            // Kirim flag agar blade tahu ini gold
            return view("pages.barang.daftar-barang.items", [
                "items" => $items,
                "brand" => null,
                "category" => $category,
                "isGold" => true,
            ]);
        }

        // 🔥 Jika BUKAN GOLD → ambil item biasa lewat brand
        $items = Item::whereHas("brand", function ($query) use ($category) {
            $query->where("category_id", $category->id);
        })
            ->with(["brand.category"])
            ->where("approval_status", "approved")
            ->orderBy("name")
            ->get();

        return view("pages.barang.daftar-barang.items", [
            "items" => $items,
            "brand" => null,
            "category" => $category,
            "isGold" => false,
        ]);
    }

    public function storeItem(Request $request)
    {
        Log::info("storeItem called", ["request" => $request->all()]);

        try {
            if ($request->has("is_gold")) {
                $validator = Validator::make($request->all(), [
                    "category_id" => "required|exists:categories,id",
                    "name" => "required|string|max:255",
                ]);

                if ($validator->fails()) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => $validator->errors()->first()
                        ], 422);
                    }

                    return redirect()->back()->with('error', $validator->errors()->first());
                }

                $gold = GoldItem::create([
                    "name" => $request->name,
                    "category_id" => $request->category_id,
                    "created_by" => Auth::id(),
                    "updated_by" => Auth::id(),
                ]);

                Log::info("Gold item created", ["id" => $gold->id]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Gold item berhasil ditambahkan',
                        'data' => $gold
                    ]);
                }

                return redirect()->back()->with('success', 'Gold item berhasil ditambahkan');
            }

            $validator = Validator::make($request->all(), [
                "brand_id" => "required|exists:brands,id",
                "name" => "required|string|max:255",
                "specification" => "nullable|string",
                "price" => "required|numeric|min:0",
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $validator->errors()->first()
                    ], 422);
                }

                return redirect()->back()->with('error', $validator->errors()->first());
            }

            $brand = Brand::findOrFail($request->brand_id);

            $item = Item::create([
                "brand_id" => $brand->id,
                "category_id" => $brand->category_id,
                "name" => $request->name,
                "specification" => $request->specification,
                "price" => $request->price,
                "approval_status" => "pending",
                "created_by" => Auth::id(),
                "updated_by" => Auth::id(),
            ]);

            Log::info("Item created successfully", ["item_id" => $item->id]);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Item berhasil ditambahkan dan menunggu persetujuan',
                    'data' => $item
                ]);
            }

            return redirect()->back()->with('success', 'Item berhasil ditambahkan dan menunggu persetujuan');

        } catch (\Exception $e) {
            Log::error("Failed to create item", [
                "error" => $e->getMessage(),
                "line" => $e->getLine(),
                "file" => $e->getFile()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menambahkan item'
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menambahkan item');
        }
    }

    public function updateItems(Request $request, $id)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "specification" => "nullable|string",
        ]);

        try {
            $item = Item::findOrFail($id);

            $item->update([
                "name" => $request->name,
                "price" => $request->price,
                "specification" => $request->specification,
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Data barang berhasil diperbarui",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "error",
                "message" => "Gagal memperbarui data",
            ], 500);
        }
    }

    /**
     * Display pending items for approval
     */
    public function approvalIndex()
    {
        $pendingItems = Item::with(['brand.category', 'creator'])
            ->where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingDeletions = Item::with(['brand.category', 'deletionRequester'])
            ->where('deletion_status', 'pending')
            ->orderBy('deletion_requested_at', 'desc')
            ->get();

        $pendingBrandDeletions = Brand::with(['category', 'deletionRequester'])
            ->where('deletion_status', 'pending')
            ->orderBy('deletion_requested_at', 'desc')
            ->get();

        $pendingCategoryDeletions = \App\Models\Category::with('deletionRequester')
            ->where('deletion_status', 'pending')
            ->orderBy('deletion_requested_at', 'desc')
            ->get();

        return view('pages.barang.daftar-barang.approvalItems', compact('pendingItems', 'pendingDeletions', 'pendingBrandDeletions', 'pendingCategoryDeletions'));
    }

    /**
     * Approve an item
     */
    public function approveItem(Request $request, $id)
    {
        try {
            $item = Item::findOrFail($id);

            if ($item->approval_status !== "pending") {
                return response()->json(
                    [
                        "status" => "error",
                        "message" => "Item ini tidak dapat disetujui",
                    ],
                    400,
                );
            }

            $item->update([
                "approval_status" => "approved",
                "approved_at" => now(),
                "approved_by" => Auth::id(),
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Item berhasil disetujui",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menyetujui item",
                ],
                500,
            );
        }
    }

    /**
     * Reject an item
     */
    public function rejectItem(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            "rejection_reason" => "required|string|max:255",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validator->errors()->first(),
                ],
                422,
            );
        }

        try {
            $item = Item::findOrFail($id);

            if ($item->approval_status !== "pending") {
                return response()->json(
                    [
                        "status" => "error",
                        "message" => "Item ini tidak dapat ditolak",
                    ],
                    400,
                );
            }

            $item->update([
                "approval_status" => "rejected",
                "rejection_reason" => $request->rejection_reason,
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Item berhasil ditolak",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menolak item",
                ],
                500,
            );
        }
    }

    /**
     * Approve all pending items
     */
    public function approveAllItems(Request $request)
    {
        try {
            $pendingItems = Item::where("approval_status", "pending")->get();

            if ($pendingItems->isEmpty()) {
                return response()->json(
                    [
                        "status" => "error",
                        "message" => "Tidak ada item yang menunggu persetujuan",
                    ],
                    400,
                );
            }

            $count = 0;
            foreach ($pendingItems as $item) {
                $item->update([
                    "approval_status" => "approved",
                    "approved_at" => now(),
                    "approved_by" => Auth::id(),
                    "updated_by" => Auth::id(),
                ]);
                $count++;
            }

            return response()->json([
                "status" => "success",
                "message" => "Berhasil menyetujui {$count} item",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menyetujui semua item",
                ],
                500,
            );
        }
    }

    /**
     * Approve a deletion request
     */
    public function approveDeletion(Request $request, $id)
    {
        try {
            $item = Item::findOrFail($id);

            if ($item->deletion_status !== "pending") {
                return response()->json(
                    [
                        "status" => "error",
                        "message" =>
                            "Item ini tidak dapat disetujui untuk dihapus",
                    ],
                    400,
                );
            }

            // Update deletion approval status and then delete the item
            $item->update([
                "deletion_status" => "approved",
                "deletion_approved_at" => now(),
                "deletion_approved_by" => Auth::id(),
                "updated_by" => Auth::id(),
            ]);

            // Actually delete the item
            $item->delete();

            return response()->json([
                "status" => "success",
                "message" => "Permintaan penghapusan item berhasil disetujui",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menyetujui penghapusan item",
                ],
                500,
            );
        }
    }

    /**
     * Reject a deletion request
     */
    public function rejectDeletion(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            "rejection_reason" => "required|string|max:255",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validator->errors()->first(),
                ],
                422,
            );
        }

        try {
            $item = Item::findOrFail($id);

            if ($item->deletion_status !== "pending") {
                return response()->json(
                    [
                        "status" => "error",
                        "message" => "Item ini tidak dapat ditolak",
                    ],
                    400,
                );
            }

            $item->update([
                "deletion_status" => "rejected",
                "deletion_rejection_reason" => $request->rejection_reason,
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Permintaan penghapusan item berhasil ditolak",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menolak penghapusan item",
                ],
                500,
            );
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "category_id" => "required|exists:categories,id",
            "name" => "required|string|max:255",
            "deascription" => "nullable|string",
            "price" => "required|numeric|min:0",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validator->errors()->first(),
                ],
                422,
            );
        }

        try {
            Item::create([
                "category_id" => $request->category_id,
                "name" => $request->name,
                "price" => $request->price,
                "description" => $request->description,
                "image" => null,
                "created_by" => Auth::id(),
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Data barang berhasil disimpan",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menyimpan data",
                ],
                500,
            );
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "category_id" => "required|exists:categories,id",
            "name" => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "description" => "nullable|string",
        ]);

        try {
            $item = Item::findOrFail($id);

            $item->update([
                "category_id" => $request->category_id,
                "name" => $request->name,
                "price" => $request->price,
                "description" => $request->description,
                "updated_by" => Auth::id(),
            ]);

            return response()->json([
                "status" => "success",
                "message" => "Data barang berhasil diperbarui",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal memperbarui data",
                ],
                500,
            );
        }
    }

    public function destroy($id)
    {
        try {
            $item = Item::findOrFail($id);

            // Check if user has Staff role
            if (Auth::user()->hasRole("Staff")) {
                // If Staff, mark for deletion approval instead of deleting
                $item->update([
                    "deletion_status" => "pending",
                    "deletion_requested_at" => now(),
                    "deletion_requested_by" => Auth::id(),
                    "updated_by" => Auth::id(),
                ]);

                return response()->json([
                    "status" => "success",
                    "message" =>
                        "Permintaan penghapusan item telah dikirim untuk persetujuan",
                ]);
            } else {
                // If not Staff, delete immediately
                $item->delete();

                return response()->json([
                    "status" => "success",
                    "message" => "Data barang berhasil dihapus",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menghapus data",
                ],
                500,
            );
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            "file" => "required|file|mimes:xlsx,xls",
        ]);

        try {
            Excel::import(new ItemImport(), $request->file("file"));

            return response()->json([
                "status" => "success",
                "message" =>
                    "Import data berhasil (replace otomatis jika data sama)",
            ]);
        } catch (\Throwable $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $e->getMessage(),
                ],
                422,
            );
        }
    }


    public function destroyBrands($id)
    {
        try {
            $brand = Brand::findOrFail($id);

            // Hitung hanya item yang bukan rejected
            $itemCount = $brand->items()
                ->where('approval_status', '!=', 'rejected')
                ->count();

            if ($itemCount > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menghapus brand. Masih terdapat ' . $itemCount . ' item yang berelasi aktif dengan brand ini.'
                ], 400);
            }

            // Cek role user
            if (Auth::user()->hasRole('Staff')) {
                // Jika Staff, kirim request persetujuan penghapusan
                $brand->update([
                    'deletion_status' => 'pending',
                    'deletion_requested_at' => now(),
                    'deletion_requested_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Permintaan penghapusan brand telah dikirim untuk persetujuan'
                ]);
            } else {
                // Jika bukan Staff, soft delete brand
                $brand->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Brand berhasil dihapus'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus brand'
            ], 500);
        }
    }

    /**
     * Approve a brand deletion request
     */
    public function approveBrandDeletion(Request $request, $id)
    {
        try {
            $brand = Brand::findOrFail($id);

            if ($brand->deletion_status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Brand ini tidak dapat disetujui untuk dihapus'
                ], 400);
            }

            // Update deletion approval status and then delete the brand
            $brand->update([
                'deletion_status' => 'approved',
                'deletion_approved_at' => now(),
                'deletion_approved_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Actually delete the brand (soft delete)
            $brand->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Permintaan penghapusan brand berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyetujui penghapusan brand'
            ], 500);
        }
    }

    /**
     * Reject a brand deletion request
     */
    public function rejectBrandDeletion(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $brand = Brand::findOrFail($id);

            if ($brand->deletion_status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Brand ini tidak dapat ditolak'
                ], 400);
            }

            $brand->update([
                'deletion_status' => 'rejected',
                'deletion_rejection_reason' => $request->rejection_reason,
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Permintaan penghapusan brand berhasil ditolak'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menolak penghapusan brand'
            ], 500);
        }
    }
}
