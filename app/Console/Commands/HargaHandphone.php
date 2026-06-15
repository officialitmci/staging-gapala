<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Services\PhoneScrapingService;

class HargaHandphone extends Command
{
    protected $signature = "harga-handphone";
    protected $description = "Scraping harga handphone bekas dari shop.maujual.com";

    public function handle(PhoneScrapingService $service): int
    {
        $keyword = $this->ask("Masukkan merk / tipe handphone");

        $result = $service->search($keyword);

        if (!$result) {
            $this->warn("Produk tidak ditemukan");
            return Command::SUCCESS;
        }

        $this->info($result["name"]);
        foreach ($result["grades"] as $k => $v) {
            $this->line("Grade {$k} : Rp " . number_format($v, 0, ",", "."));
        }

        return Command::SUCCESS;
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

            if (
                !preg_match("/Rp\s*([\d\.]+)/", $priceNode->textContent, $match)
            ) {
                continue;
            }

            $price = (int) str_replace(".", "", $match[1]);

            if ($price < 500000 || $price > 50000000) {
                continue;
            }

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
        $text = preg_replace("/\s+/", " ", $text);
        return trim($text);
    }

    private function isExactMatch(string $product, string $keyword): bool
    {
        if (!preg_match("/\b" . preg_quote($keyword, "/") . "\b/", $product)) {
            return false;
        }

        $variants = ["max", "pro", "plus", "ultra", "mini", "lite"];

        foreach ($variants as $variant) {
            if (
                !str_contains($keyword, $variant) &&
                preg_match("/\b" . $variant . "\b/", $product)
            ) {
                return false;
            }
        }

        return true;
    }
}
