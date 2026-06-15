<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoldPriceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class GoldController extends Controller
{
    public function index(GoldPriceService $service)
    {
        $prices = $service->getAll();

        $latest = $prices->first();

        return view("pages.harga-emas.index", [
            "prices" => $prices,
            "date" => $latest?->date_by_tokoemas,
            "time" => $latest?->time_by_tokoemas,
        ]);
    }

    public function refresh()
    {
        Artisan::call("harga-emas");

        Cache::delete("price_gold_carat_options");

        return response()->json([
            "status" => true,
            "message" => "Harga emas berhasil diperbarui",
        ]);
    }
}
