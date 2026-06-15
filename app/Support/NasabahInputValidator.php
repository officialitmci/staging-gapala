<?php

namespace App\Support;

use Carbon\Carbon;
use InvalidArgumentException;

class NasabahInputValidator
{
    public static function sanitizeName(string $name): string
    {
        $name = preg_replace("/[^\p{L} ]/u", " ", $name);

        if ($name === null) {
            return "";
        }

        $name = preg_replace("/\s+/", " ", $name);

        return $name;
    }

    public static function onlyNumbers(string $input): string
    {
        return preg_replace("/[^0-9]/", "", $input);
    }

    public static function sanitizeNik(string $nik): string
    {
        $digitsOnly = preg_replace("/\D/", "", $nik);

        return substr($digitsOnly, 0, 16) ?: "";
    }

    public static function normalizePhone(string $phone): string
    {
        $phone = preg_replace("/\s+/", "", $phone);
        $phone = preg_replace("/[^0-9+]/", "", $phone);

        $digits = ltrim($phone, "+");

        if (str_starts_with($digits, "0")) {
            $digits = substr($digits, 1);
        }

        if (str_starts_with($digits, "62")) {
            $national = substr($digits, 2);
        } else {
            $national = $digits;
        }

        $national = preg_replace("/\D/", "", $national);

        if ($national === "") {
            return "62";
        }

        return "62" . $national;
    }

    public static function validateTanggalLahirTidakDiMasaDepan(
        string $tanggal,
    ): bool {
        try {
            $date = Carbon::parse($tanggal)->startOfDay();
        } catch (\Throwable $e) {
            throw new InvalidArgumentException("Format tanggal tidak valid.");
        }

        $today = Carbon::today($date->getTimezone());

        return $date->lessThanOrEqualTo($today);
    }
}
