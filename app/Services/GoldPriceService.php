<?php

namespace App\Services;

use Spatie\Browsershot\Browsershot;
use App\Models\PriceGold;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

use function Symfony\Component\Clock\now;

class GoldPriceService
{
    public function getAll()
    {
        return PriceGold::orderByRaw(
            "
            CAST(
                REGEXP_REPLACE(carat_type, '[^0-9]', '')
            AS UNSIGNED) DESC,
            carat_type LIKE '%(CT)%' DESC
        ",
        )->get();
    }

    public function scrapeAndSave(?int $userId = null): array
    {
        try {
            $html = Browsershot::url("https://www.tokoemas.co.id/harga-emas")
                ->setNodeBinary(config("browsershot.node_binary"))
                ->setNpmBinary(config("browsershot.npm_binary"))
                ->noSandbox()
                ->setOption("args", [
                    "--no-sandbox",
                    "--disable-setuid-sandbox",
                    "--disable-gpu",
                ])
                ->setOption("waitUntil", "domcontentloaded")
                ->timeout(120)
                ->setDelay(6000)
                ->waitForFunction('document.querySelector("table") !== null')
                ->bodyHtml();
        } catch (\Throwable $e) {
            Log::error("Scraping gagal", [
                "message" => $e->getMessage(),
            ]);
            throw $e;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $spans = $xpath->query("//td//span");

        $dateByTokoemas = null;
        $timeByTokoemas = null;

        foreach ($spans as $span) {
            $text = trim($span->textContent);

            $text = trim(
                preg_replace(
                    "/\x{00A0}|\x{2007}|\x{202F}/u",
                    " ",
                    $span->textContent,
                ),
            );
            $text = preg_replace("/\s+/", " ", $text);

            if (
                !$dateByTokoemas &&
                preg_match(
                    "/Hari\s*:\s*[^,]+,\s*(\d{1,2})\s+([0-9]{1,2}|\p{L}+)\s+(\d{4})/u",
                    $text,
                    $m,
                )
            ) {
                $day = (int) $m[1];
                $mon = $m[2];
                $year = (int) $m[3];

                if (preg_match('/^\d{1,2}$/', $mon)) {
                    $monthNum = (int) $mon;
                } else {
                    $key = mb_strtolower($mon, "UTF-8");

                    $map = [
                        "januari" => 1,
                        "februari" => 2,
                        "maret" => 3,
                        "april" => 4,
                        "mei" => 5,
                        "juni" => 6,
                        "juli" => 7,
                        "agustus" => 8,
                        "september" => 9,
                        "oktober" => 10,
                        "november" => 11,
                        "desember" => 12,
                        "january" => 1,
                        "february" => 2,
                        "march" => 3,
                        "april" => 4,
                        "may" => 5,
                        "june" => 6,
                        "july" => 7,
                        "august" => 8,
                        "september" => 9,
                        "october" => 10,
                        "november" => 11,
                        "december" => 12,
                    ];

                    if (!isset($map[$key])) {
                        throw new \RuntimeException(
                            "Bulan tidak dikenali: {$mon}",
                        );
                    }

                    $monthNum = $map[$key];
                }

                if ($monthNum < 1 || $monthNum > 12) {
                    throw new \RuntimeException(
                        "Bulan di luar range: {$monthNum}",
                    );
                }

                $dateByTokoemas = Carbon::create(
                    $year,
                    $monthNum,
                    $day,
                    0,
                    0,
                    0,
                    "Asia/Jakarta",
                )->toDateString();
            }

            // Jam: 8.00
            if (!$timeByTokoemas && preg_match('/^\d{1,2}\.\d{2}$/', $text)) {
                $timeByTokoemas = Carbon::createFromFormat(
                    "H.i",
                    $text,
                    "Asia/Jakarta",
                )->format("H:i:s");
            }
        }

        $bufferCarat = null;
        $results = [];

        foreach ($spans as $span) {
            $text = trim($span->textContent);

            if (preg_match('/^K\d{1,2}(\s*\(CT\))?$/', $text)) {
                $bufferCarat = $text;
                continue;
            }

            if ($bufferCarat && preg_match('/^\d{1,3}(\.\d{3})+$/', $text)) {
                $results[] = [
                    "carat_type" => $bufferCarat,
                    "price_per_gram" => (int) str_replace(".", "", $text),
                ];
                $bufferCarat = null;
            }
        }

        foreach ($results as $row) {
            PriceGold::updateOrCreate(
                ["carat_type" => $row["carat_type"]],
                [
                    "price_per_gram" => $row["price_per_gram"],
                    "date_by_tokoemas" => $dateByTokoemas,
                    "time_by_tokoemas" => $timeByTokoemas,
                    // "date_by_tokoemas" => Carbon::today()->toDateString(),
                    // "time_by_tokoemas" => now()->format('H:i:s'),
                    "created_by" => $userId,
                    "updated_by" => $userId,
                ],
            );
        }

        return $results;
    }
}
