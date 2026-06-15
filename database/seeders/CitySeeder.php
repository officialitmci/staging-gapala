<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $basePath = public_path("maps/dist");
        $files = glob($basePath . "/*/regencies.json") ?: [];

        if ($files === []) {
            throw new \RuntimeException("No regencies.json found in {$basePath}");
        }

        sort($files);

        $batch = [];
        $batchSize = 2000;
        $now = now();

        foreach ($files as $file) {
            $data = $this->readJsonArray($file);

            foreach ($data as $i => $item) {
                if (!is_array($item)) {
                    throw new \RuntimeException("Invalid JSON item at {$file} index {$i}");
                }

                $id = $this->requireInt($item, "id", $file, $i);
                $provinceId = $this->requireInt($item, "province_id", $file, $i);
                $value = $this->requireString($item, "value", $file, $i);

                $type = null;
                if (array_key_exists("type", $item)) {
                    if (!is_string($item["type"])) {
                        throw new \RuntimeException("Invalid type at {$file} index {$i}");
                    }
                    $type = trim($item["type"]);
                    if ($type === "") {
                        $type = null;
                    }
                }

                $batch[] = [
                    "name" => $this->normalizeCityName($type, $value),
                    "code" => $this->formatRegencyCode($id),
                    "province_code" => $this->formatProvinceCode($provinceId),
                    "created_at" => $now,
                    "updated_at" => $now,
                ];

                if (count($batch) >= $batchSize) {
                    City::upsert($batch, ["code"], ["name", "province_code", "updated_at"]);
                    $batch = [];
                }
            }
        }

        if ($batch !== []) {
            City::upsert($batch, ["code"], ["name", "province_code", "updated_at"]);
        }
    }

    private function readJsonArray(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("File not found: {$path}");
        }

        $raw = file_get_contents($path);
        if ($raw === false) {
            throw new \RuntimeException("Failed to read file: {$path}");
        }

        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new \RuntimeException("Invalid JSON in {$path}: " . $e->getMessage(), previous: $e);
        }

        if (!is_array($data)) {
            throw new \RuntimeException("JSON root must be an array: {$path}");
        }

        return $data;
    }

    private function requireInt(array $item, string $key, string $path, int $index): int
    {
        if (!array_key_exists($key, $item)) {
            throw new \RuntimeException("Missing {$key} at {$path} index {$index}");
        }

        $value = $item[$key];
        if (!is_int($value) && !(is_string($value) && ctype_digit($value))) {
            throw new \RuntimeException("Invalid {$key} at {$path} index {$index}");
        }

        return (int) $value;
    }

    private function requireString(array $item, string $key, string $path, int $index): string
    {
        if (!array_key_exists($key, $item)) {
            throw new \RuntimeException("Missing {$key} at {$path} index {$index}");
        }

        $value = $item[$key];
        if (!is_string($value)) {
            throw new \RuntimeException("Invalid {$key} at {$path} index {$index}");
        }

        $value = trim($value);
        if ($value === "") {
            throw new \RuntimeException("Empty {$key} at {$path} index {$index}");
        }

        return $value;
    }

    private function formatProvinceCode(int $id): string
    {
        return str_pad((string) $id, 2, "0", STR_PAD_LEFT);
    }

    private function formatRegencyCode(int $id): string
    {
        $raw = str_pad((string) $id, 4, "0", STR_PAD_LEFT);
        return substr($raw, 0, 2) . "." . substr($raw, 2, 2);
    }

    private function normalizeCityName(?string $type, string $value): string
    {
        if ($type === null) {
            return $value;
        }

        if (str_starts_with($value, $type)) {
            return $value;
        }

        return trim($type . " " . $value);
    }
}