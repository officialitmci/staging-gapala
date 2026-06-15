<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy("name")->get();
        return view(
            "pages.barang.daftar-barang.categories.index",
            compact("categories"),
        );
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);

        // Fetch LoanInterestRate data
        $loanInterestRates = \App\Models\LoanInterestRate::where(
            "category_id",
            $id,
        )->get();

        // Fetch FrequencyInterestRate data when tipe_perhitungan_bunga is 'frekuensi'
        $frequencyInterestRates = collect();
        if (strtolower($category->tipe_perhitungan_bunga) === "frekuensi") {
            $frequencyInterestRates = \App\Models\FrequencyInterestRate::with(
                "frequency",
            )
                ->whereHas("frequency", function ($query) use ($id) {
                    $query->where("category_id", $id);
                })
                ->get();
        }

        // Fetch Grade data
        $grades = \App\Models\Grade::where("category_id", $id)
            ->orderBy("name")
            ->get();

        // Fetch brands count
        $brandsCount = $category->brands()->count();

        return view(
            "pages.barang.kategori-barang.detail",
            compact(
                "category",
                "loanInterestRates",
                "frequencyInterestRates",
                "grades",
                "brandsCount",
            ),
        );
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        $loanInterestRates = \App\Models\LoanInterestRate::where(
            "category_id",
            $id,
        )->get();

        $frequencyInterestRates = \App\Models\FrequencyInterestRate::with(
            "frequency",
        )
            ->whereHas("frequency", function ($query) use ($id) {
                $query->where("category_id", $id);
            })
            ->get();

        $frequency = \App\Models\Frequency::where("category_id", $id)->first();

        $grades = \App\Models\Grade::where("category_id", $id)
            ->orderBy("name")
            ->get();

        return view(
            "pages.barang.kategori-barang.edit",
            compact(
                "category",
                "loanInterestRates",
                "frequencyInterestRates",
                "frequency",
                "grades",
            ),
        );
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:255",
            "patok_taksiran" => "required|numeric|min:0|max:100",
            "plafon_pinjaman" => "required|numeric|min:0|max:100",
            "image" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
            "syarat_khusus" => "nullable|string",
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

        DB::beginTransaction();

        try {
            $imagePath = null;

            if ($request->hasFile("image")) {
                $file = $request->file("image");
                $filename = time() . "_" . $file->getClientOriginalName();

                $destinationPath = public_path("assets/images/categories");
                $file->move($destinationPath, $filename);

                $imagePath = "assets/images/categories/" . $filename;
            }

            Category::create([
                "name" => $request->name,
                "description" => $request->syarat_khusus,
                "patok_taksiran_max" => $request->patok_taksiran,
                "plafon_pinjaman_max" => $request->plafon_pinjaman,
                "image" => $imagePath,
                "is_updatealble" => true,
            ]);

            DB::commit();

            return response()->json([
                "status" => "success",
                "message" => "Kategori berhasil ditambahkan",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menambahkan kategori",
                ],
                500,
            );
        }
    }

    public function update(Request $request, $id)
    {
        \Log::info("Update Attempt for Category ID: $id", $request->all());
        try {
            $category = Category::findOrFail($id);

            $request->validate([
                "name" => "required|string|max:255",
                "patok_taksiran_max_percentage" => "required|numeric",
                "plafon_pinjaman_max_percentage" => "required|numeric",
                "image" => "nullable|image|mimes:png,jpg,jpeg|max:2048",
                "tipe_perhitungan_bunga" => "nullable|in:tenor,frekuensi",
            ]);

            $isGold = $request->boolean("is_gold");
            $isVehicle = $request->boolean("is_vehicle");
            $tipeBunga = $isGold || $isVehicle
                ? "frekuensi"
                : $request->input("tipe_perhitungan_bunga", $category->tipe_perhitungan_bunga);

            $updateData = [
                "name" => $request->name,
                "patok_taksiran_max_percentage" => $request->patok_taksiran_max_percentage,
                "plafon_pinjaman_max_percentage" => $request->plafon_pinjaman_max_percentage,
                "tipe_perhitungan_bunga" => $tipeBunga,
                "is_active" => $request->is_active ? 1 : 0,
                "is_gold" => $isGold ? 1 : 0,
                "is_vehicle" => $isVehicle ? 1 : 0,
                "biaya_admin_percentage" => $request->biaya_admin_percentage ?? $category->biaya_admin_percentage,
                "biaya_asuransi_percentage" => $request->biaya_asuransi_percentage ?? $category->biaya_asuransi_percentage,
                "denda_keterlambatan_percentage" => $request->denda_keterlambatan_percentage ?? $category->denda_keterlambatan_percentage,
                "denda_keterlambatan_perpanjangan_percentage" => $request->denda_keterlambatan_perpanjangan_percentage ?? $category->denda_keterlambatan_perpanjangan_percentage,
                "biaya_lelang_percentage" => $request->biaya_lelang_percentage ?? $category->biaya_lelang_percentage,
                "biaya_titip_percentage" => $request->biaya_titip_percentage ?? $category->biaya_titip_percentage,
            ];

            // Upload image jika ada
            if ($request->hasFile("image")) {
                $imageName = time() . "_" . $request->image->getClientOriginalName();
                $request->image->move(public_path("assets/images/categories"), $imageName);
                $updateData["image"] = "/assets/images/categories/" . $imageName;
            }

            $category->update($updateData);

            // =========================
            // Bunga & Frekuensi
            // =========================
            if ($tipeBunga === "frekuensi") {
                $category->loanInterestRates()->delete();

                $frequency = $category->frequencies()->first();
                if (!$frequency) {
                    $frequency = $category->frequencies()->create([
                        'duration_days' => $request->bunga_frekuensi_hari ?? 0
                    ]);
                } else {
                    $frequency->update([
                        'duration_days' => $request->bunga_frekuensi_hari ?? 0
                    ]);
                }

                // Hapus dulu interest rates lama
                $frequency->frequencyInterestRates()->delete();

                // Simpan interest rates baru
                if ($request->interest_period && $request->interest_rate) {
                    foreach ($request->interest_period as $i => $period) {
                        $rate = $request->interest_rate[$i] ?? null;

                        if ($period === null || $period === '' || $rate === null || $rate === '') {
                            continue;
                        }

                        $frequency->frequencyInterestRates()->create([
                            'duration_days' => $period,
                            'rate' => $rate,
                        ]);
                    }
                }
            } else {
                $category->frequencies()->with('frequencyInterestRates')->get()->each(function ($frequency) {
                    $frequency->frequencyInterestRates()->delete();
                    $frequency->delete();
                });

                $category->loanInterestRates()->delete();

                if ($request->bunga_hari && $request->bunga_persen) {
                    foreach ($request->bunga_hari as $i => $days) {
                        $rate = $request->bunga_persen[$i] ?? null;
                        if ($days !== null && $days !== '' && $rate !== null && $rate !== '') {
                            $category->loanInterestRates()->create([
                                'duration_days' => $days,
                                'rate' => $rate,
                            ]);
                        }
                    }
                }
            }

            // =========================
            // Grades
            // =========================
            if ($request->grades) {
                $category->grades()->delete();
                foreach (json_decode($request->grades, true) as $grade) {
                    $category->grades()->create([
                        'name' => $grade['name'],
                        'title' => $grade['title'],
                        'hps_percentage' => $grade['hps_percentage'],
                        'is_default' => ($grade['name'] ?? null) === 'B',
                    ]);
                }
            }

            return response()->json([
                "status" => "success",
                "message" => "Kategori berhasil diperbarui",
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                "status" => "error",
                "message" => "Validasi gagal",
                "errors" => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error("Gagal memperbarui kategori", [
                "category_id" => $id,
                "request" => $request->all(),
                "exception" => $e->getMessage(),
                "trace" => $e->getTraceAsString(),
            ]);

            return response()->json([
                "status" => "error",
                "message" => "Gagal memperbarui kategori",
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            // Check if user has Staff role
            if (Auth::user()->hasRole('Staff')) {
                // Staff requires approval for deletion
                $category->update([
                    'deletion_status' => 'pending',
                    'deletion_requested_at' => now(),
                    'deletion_requested_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Permintaan penghapusan kategori berhasil dikirim dan menunggu persetujuan',
                    'requires_approval' => true
                ]);
            } else {
                // Non-Staff can delete directly with soft delete
                if ($category->image) {
                    $imagePath = public_path($category->image);
                    if (File::exists($imagePath)) {
                        File::delete($imagePath);
                    }
                }

                $category->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Kategori berhasil dihapus',
                    'requires_approval' => false
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori gagal dihapus'
            ], 500);
        }
    }

    /**
     * Approve a category deletion request
     */
    public function approveDeletion($id)
    {
        try {
            $category = Category::findOrFail($id);

            if ($category->deletion_status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kategori ini tidak dapat disetujui untuk dihapus'
                ], 400);
            }

            // Update deletion approval status
            $category->update([
                'deletion_status' => 'approved',
                'deletion_approved_at' => now(),
                'deletion_approved_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Delete the image if exists
            if ($category->image) {
                $imagePath = public_path($category->image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }

            // Actually delete the category (soft delete)
            $category->delete();

            return response()->json([
                "status" => "success",
                "message" => "Kategori berhasil dihapus",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Kategori gagal dihapus",
                ],
                500,
            );
        }
    }
}
