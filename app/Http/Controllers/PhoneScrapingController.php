<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PhoneScrapingService;

class PhoneScrapingController extends Controller
{
    public function search(Request $request, PhoneScrapingService $service)
    {
        $keyword = trim($request->keyword);

        if (!$keyword) {
            return response()->json([
                "success" => false,
                "message" => "Keyword tidak boleh kosong",
            ]);
        }

        $result = $service->search($keyword);

        if (!$result) {
            return response()->json([
                "success" => false,
                "message" => "Produk tidak ditemukan",
            ]);
        }

        return response()->json([
            "success" => true,
            "name" => $result["name"],
            "grades" => [
                "A" => number_format($result["grades"]["A"], 0, ",", "."),
                "B" => number_format($result["grades"]["B"], 0, ",", "."),
                "C" => number_format($result["grades"]["C"], 0, ",", "."),
                "D" => number_format($result["grades"]["D"], 0, ",", "."),
            ],
        ]);
    }
}
