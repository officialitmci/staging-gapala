<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PhoneScrapingService
{
    public function search(string $keyword): ?array
    {
        $keyword = $this->normalize($keyword);

        $page = 1;
        $maxPage = 30;

        while ($page <= $maxPage) {
            $url = "https://shop.maujual.com/collections/semua-produk?page={$page}";

            $response = Http::timeout(10)->get($url);
            if (!$response->ok()) {
                return null;
            }

            $html = $response->body();

            if (!str_contains($html, "product-card")) {
                break;
            }

            $result = $this->scrapePage($html, $keyword);

            if ($result) {
                return [
                    "name" => $result["name"],
                    "grades" => $this->calculateGrades($result["price"]),
                ];
            }

            $page++;
        }

        return null;
    }

    private function scrapePage(string $html, string $keyword): ?array
    {
        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);

        $cards = $xpath->query("//li[contains(@class,'product-card')]");

        foreach ($cards as $card) {
            $nameNode = $xpath
                ->query(".//h3[contains(@class,'p0')]/a", $card)
                ->item(0);
            if (!$nameNode) {
                continue;
            }

            $nameOriginal = trim($nameNode->textContent);
            $nameNormalized = $this->normalize($nameOriginal);

            if (!$this->isExactMatch($nameNormalized, $keyword)) {
                continue;
            }

            $priceNode = $xpath
                ->query(
                    ".//div[contains(@class,'static')]//p[contains(@class,'price')]",
                    $card,
                )
                ->item(0);

            if (!$priceNode) {
                continue;
            }

            if (!preg_match("/Rp\s*([\d\.]+)/", $priceNode->textContent, $m)) {
                continue;
            }

            $price = (int) str_replace(".", "", $m[1]);

            return [
                "name" => $nameOriginal,
                "price" => $price,
            ];
        }

        return null;
    }

    private function calculateGrades(int $price): array
    {
        return [
            "A" => (int) round($price * 1.1),
            "B" => $price,
            "C" => (int) round($price * 0.8),
            "D" => (int) round($price * 0.5),
        ];
    }

    private function normalize(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace("/[^a-z0-9\s]/", " ", $text);
        return trim(preg_replace("/\s+/", " ", $text));
    }

    private function isExactMatch(string $product, string $keyword): bool
    {
        if (!preg_match("/\b" . preg_quote($keyword, "/") . "\b/", $product)) {
            return false;
        }

        foreach (["max", "pro", "plus", "ultra", "mini", "lite"] as $v) {
            if (
                !str_contains($keyword, $v) &&
                preg_match("/\b" . $v . "\b/", $product)
            ) {
                return false;
            }
        }

        return true;
    }
}
