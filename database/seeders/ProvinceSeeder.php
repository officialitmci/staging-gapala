<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $basePath = public_path("maps/dist");
        $path = $basePath . "/provinces.json";

        $data = $this->readJsonArray($path);
        $now = now();

        $rows = [];
        foreach ($data as $i => $item) {
            if (!is_array($item)) {
                throw new \RuntimeException("Invalid JSON item at {$path} index {$i}");
            }

            $id = $this->requireInt($item, "id", $path, $i);
            $name = $this->requireString($item, "value", $path, $i);

            $rows[] = [
                "name" => $name,
                "code" => $this->formatProvinceCode($id),
                "created_at" => $now,
                "updated_at" => $now,
            ];
        }

        if ($rows === []) {
            throw new \RuntimeException("No provinces found in {$path}");
        }

        Province::upsert($rows, ["code"], ["name", "updated_at"]);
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
}
