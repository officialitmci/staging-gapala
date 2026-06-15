<?php

namespace Database\Seeders;

use App\Models\Subdistrict;
use App\Models\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $basePath = public_path("maps/dist");
        $files = glob($basePath . "/*/*/*/subdistrict.json") ?: [];

        if ($files === []) {
            throw new \RuntimeException("No subdistrict.json found in {$basePath}");
        }

        $existingSubdistrictCodes = Subdistrict::query()->pluck("code")->all();
        $subdistrictCodeSet = array_fill_keys($existingSubdistrictCodes, true);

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
                $districtId = $this->requireInt($item, "district_id", $file, $i);
                $name = $this->requireString($item, "value", $file, $i);

                $subdistrictCode = $this->formatDistrictCode($districtId);
                if (!isset($subdistrictCodeSet[$subdistrictCode])) {
                    throw new \RuntimeException("Missing subdistrict for subdistrict_code={$subdistrictCode} referenced at {$file} index {$i}");
                }

                $postalcode = null;
                if (array_key_exists("postal_code", $item) && $item["postal_code"] !== null) {
                    $postalcode = $this->normalizePostalCode($item["postal_code"], $file, $i);
                }

                $batch[] = [
                    "name" => $name,
                    "code" => $this->formatVillageCode($id),
                    "subdistrict_code" => $subdistrictCode,
                    "postalcode" => $postalcode,
                    "created_at" => $now,
                    "updated_at" => $now,
                ];

                if (count($batch) >= $batchSize) {
                    Village::upsert(
                        $batch,
                        ["code"],
                        ["name", "subdistrict_code", "postalcode", "updated_at"],
                    );
                    $batch = [];
                }
            }
        }

        if ($batch !== []) {
            Village::upsert(
                $batch,
                ["code"],
                ["name", "subdistrict_code", "postalcode", "updated_at"],
            );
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

    private function formatDistrictCode(int $id): string
    {
        $raw = str_pad((string) $id, 6, "0", STR_PAD_LEFT);
        return substr($raw, 0, 2) . "." . substr($raw, 2, 2) . "." . substr($raw, 4, 2);
    }

    private function formatVillageCode(int $id): string
    {
        $raw = str_pad((string) $id, 10, "0", STR_PAD_LEFT);
        return
            substr($raw, 0, 2) .
            "." .
            substr($raw, 2, 2) .
            "." .
            substr($raw, 4, 2) .
            "." .
            substr($raw, 6, 4);
    }

    private function normalizePostalCode(mixed $value, string $path, int $index): string
    {
        if (is_int($value)) {
            $value = (string) $value;
        }

        if (!is_string($value)) {
            throw new \RuntimeException("Invalid postal_code at {$path} index {$index}");
        }

        $value = trim($value);
        if ($value === "") {
            throw new \RuntimeException("Empty postal_code at {$path} index {$index}");
        }

        if (!ctype_digit($value)) {
            throw new \RuntimeException("Non-numeric postal_code at {$path} index {$index}");
        }

        if (strlen($value) > 5) {
            throw new \RuntimeException("postal_code too long at {$path} index {$index}");
        }

        return str_pad($value, 5, "0", STR_PAD_LEFT);
    }
}