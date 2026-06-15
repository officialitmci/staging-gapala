<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class LocationService
{
    /**
     * Get location information from IP address
     *
     * @param string $ip
     * @return string|null
     */
    public function getLocationFromIp(string $ip): ?string
    {
        // Skip for localhost or private IPs
        if ($this->isLocalOrPrivateIp($ip)) {
            return "Local Network";
        }

        // Cache location data for 24 hours to reduce API calls
        $cacheKey = "location_{$ip}";

        return Cache::remember($cacheKey, 86400, function () use ($ip) {
            return $this->fetchLocationFromApi($ip);
        });
    }

    /**
     * Check if IP is localhost or private
     *
     * @param string $ip
     * @return bool
     */
    private function isLocalOrPrivateIp(string $ip): bool
    {
        $localIps = ["127.0.0.1", "::1", "localhost"];

        if (in_array($ip, $localIps)) {
            return true;
        }

        // Check for private IP ranges
        $privateRanges = [
            "/^10\./",
            "/^172\.(1[6-9]|2[0-9]|3[0-1])\./",
            "/^192\.168\./",
        ];

        foreach ($privateRanges as $range) {
            if (preg_match($range, $ip)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Fetch location from IP geolocation API
     *
     * @param string $ip
     * @return string|null
     */
    private function fetchLocationFromApi(string $ip): ?string
    {
        try {
            // Using ipapi.co (free tier, no API key required for basic usage)
            $response = Http::timeout(5)->get("http://ipapi.co/{$ip}/json/");

            if ($response->successful()) {
                $data = $response->json();

                // Build location string from available data
                $locationParts = [];

                if (!empty($data["city"])) {
                    $locationParts[] = $data["city"];
                }

                if (!empty($data["region"])) {
                    $locationParts[] = $data["region"];
                }

                if (!empty($data["country_name"])) {
                    $locationParts[] = $data["country_name"];
                }

                return !empty($locationParts)
                    ? implode(", ", $locationParts)
                    : null;
            }
        } catch (\Exception $e) {
            // Log error if needed
            \Log::error(
                "Failed to fetch location from IP: " . $e->getMessage(),
            );
        }

        return null;
    }
}
