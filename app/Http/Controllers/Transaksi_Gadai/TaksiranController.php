<?php

namespace App\Http\Controllers\Transaksi_Gadai;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Grade;
use App\Models\Brand;
use App\Models\PriceGold;
use Illuminate\Http\Request;

class TaksiranController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy("name")->get();

        $selectedCategory = null;
        $selectedBrand = null;
        $selectedItem = null;
        $grade = null;

        $brands = collect();
        $items = collect();
        $grades = collect();

        // ===== nilai umum =====
        $hps = null;
        $hpsAfterGrade = null;
        $nilaiTaksiran = null;
        $maksimalPinjaman = null;

        // ===== khusus emas =====
        $isGold = false;
        $beratEmas = null;
        $selectedCarat = null;
        $goldPrice = null;
        $caratNumber = null;
        $stlCarat = null;
        $goldDateOutdated = false;
        $goldDate = null;

        /**
         * ============================
         * PILIH KATEGORI
         * ============================
         */
        if ($request->filled("category_id")) {
            $selectedCategory = Category::find($request->category_id);

            if ($selectedCategory) {
                $isGold = $selectedCategory->is_gold == 1;

                // brand & grade hanya untuk NON EMAS
                if (!$isGold) {
                    $brands = Brand::where("category_id", $selectedCategory->id)
                        ->orderBy("name")
                        ->get();

                    $grades = Grade::where(
                        "category_id",
                        $selectedCategory->id,
                    )->get();
                }
            }
        }

        /**
         * ============================
         * LOGIC KHUSUS EMAS
         * ============================
         */
        if ($selectedCategory && $isGold) {
            $beratEmas = $request->input("berat_emas");
            $selectedCarat = $request->input("carat_type");

            if ($beratEmas && $selectedCarat) {
                $gold = PriceGold::where("carat_type", $selectedCarat)->first();

                if ($gold) {
                    $goldPrice = $gold->price_per_gram;
                    $goldDate = $gold->date_by_tokoemas;

                    $today = now()->toDateString();

                    if ($goldDate !== $today) {
                        $goldDateOutdated = true;
                    }

                    preg_match("/\d+/", $selectedCarat, $matches);
                    $caratNumber = isset($matches[0]) ? (int) $matches[0] : 0;

                    if ($caratNumber > 0) {
                        $stlCarat = $goldPrice;
                        $nilaiTaksiran = $goldPrice * $beratEmas;

                        $rawPinjaman =
                            $nilaiTaksiran *
                            ($selectedCategory->plafon_pinjaman_max_percentage /
                                100);

                        $maksimalPinjaman = $this->roundDown($rawPinjaman);
                    }
                }
            }
        }

        /**
         * ============================
         * LOGIC NON EMAS (LAMA)
         * ============================
         */
        if (!$isGold && $request->filled("brand_id")) {
            $selectedBrand = Brand::find($request->brand_id);

            if ($selectedBrand) {
                $items = Item::where("brand_id", $selectedBrand->id)
                    ->orderBy("name")
                    ->get();
            }
        }

        if (!$isGold && $request->filled("item_id") && $selectedCategory) {
            $selectedItem = Item::find($request->item_id);

            if ($selectedItem) {
                $gradeName = $request->input("grade", "B");

                $grade = Grade::where("name", $gradeName)
                    ->where("category_id", $selectedCategory->id)
                    ->first();

                if (!$grade) {
                    $grade = Grade::where("category_id", $selectedCategory->id)
                        ->where("is_default", true)
                        ->first();
                }

                $hps = $selectedItem->price;

                $adjustment = $grade
                    ? $hps * ($grade->hps_percentage / 100)
                    : 0;

                $hpsAfterGrade = $hps + $adjustment;

                $nilaiTaksiran =
                    $hpsAfterGrade *
                    ($selectedCategory->patok_taksiran_max_percentage / 100);

                $rawPinjaman =
                    $nilaiTaksiran *
                    ($selectedCategory->plafon_pinjaman_max_percentage / 100);

                $maksimalPinjaman = $this->roundDown($rawPinjaman);
            }
        }

        $goldCarats = collect();

        if ($selectedCategory && $isGold) {
            $goldCarats = PriceGold::all()
                ->map(function ($item) {
                    preg_match("/\d+/", $item->carat_type, $matches);
                    $item->carat_number = isset($matches[0])
                        ? (int) $matches[0]
                        : 0;
                    return $item;
                })
                ->sortByDesc("carat_number")
                ->values();
        }

        return view(
            "pages.transaksi-gadai.cek-nilai-taksiran.index",
            compact(
                "categories",
                "selectedCategory",
                "brands",
                "selectedBrand",
                "items",
                "selectedItem",
                "grades",
                "grade",
                "hps",
                "hpsAfterGrade",
                "nilaiTaksiran",
                "maksimalPinjaman",
                "isGold",
                "beratEmas",
                "selectedCarat",
                "goldPrice",
                "caratNumber",
                "stlCarat",
                "goldDateOutdated",
                "goldDate",
                "goldCarats",
            ),
        );
    }

    private function roundDown($value, $base = 10000)
    {
        return floor($value / $base) * $base;
    }
}
