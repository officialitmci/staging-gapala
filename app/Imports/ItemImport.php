<?php

namespace App\Imports;

use App\Models\Item;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemImport implements ToCollection, WithHeadingRow
{
    protected array $allowedCategories = [
        "Elektronik",
        "Emas",
        "Handphone",
        "Laptop",
        "Motor",
        "Mobil",
        "Sepeda",
    ];

    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {
            foreach ($rows as $index => $row) {
                if (
                    !in_array($row["category"], $this->allowedCategories, true)
                ) {
                    throw ValidationException::withMessages([
                        "category" =>
                            "Category tidak valid di baris ke-" . ($index + 2),
                    ]);
                }

                $category = Category::where("name", $row["category"])->first();

                if (!$category) {
                    throw ValidationException::withMessages([
                        "category" => "Category '{$row["category"]}' tidak ditemukan di database",
                    ]);
                }

                $brand = Brand::whereRaw("BINARY name = ?", [$row["brand"]])
                    ->where("category_id", $category->id)
                    ->first();

                if (!$brand) {
                    $brand = Brand::firstOrCreate(
                        [
                            "category_id" => $category->id,
                            "name" => $row["brand"],
                        ],
                        [
                            "created_by" => Auth::id(),
                            "updated_by" => Auth::id(),
                        ],
                    );
                }

                $item = Item::whereRaw("BINARY name = ?", [$row["item_name"]])
                    ->where("brand_id", $brand->id)
                    ->first();

                if ($item) {
                    // UPDATE / REPLACE
                    $item->update([
                        "specification" => $row["specification"] ?? null,
                        "price" => $row["price"],
                        "updated_by" => Auth::id(),
                    ]);
                } else {
                    // INSERT BARU
                    Item::create([
                        "brand_id" => $brand->id,
                        "name" => $row["item_name"],
                        "specification" => $row["specification"] ?? null,
                        "price" => $row["price"],
                        "created_by" => Auth::id(),
                        "updated_by" => Auth::id(),
                    ]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
