<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Attendence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view("pages.auth.login");
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $this->validateLogin($request);

        if ($this->attemptLogin($credentials, $request->filled("remember"))) {
            return $this->sendLoginResponse($request);
        }

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function validateLogin(Request $request): array
    {
        return $request->validate([
            "email" => ["required", "email"],
            "password" => ["required", "string"],
        ]);
    }

    /**
     * Attempt to log the user into the application.
     *
     * @param  array  $credentials
     * @param  bool  $remember
     * @return bool
     */
    protected function attemptLogin(array $credentials, bool $remember): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Send the response after the user was authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        // Get geolocation from IP
        $locationData = $this->getGeolocationFromIP($request->ip());

        // Check if attendance already exists for today
        $today = now()->toDateString();
        $existingAttendance = Attendence::where("user_id", Auth::id())
            ->where("date", $today)
            ->first();

        if (!$existingAttendance) {
            // Create new attendance record
            Attendence::create([
                "user_id" => Auth::id(),
                "date" => $today,
                "check_in" => now()->toTimeString(),
                "check_out" => null,
                "location_check_in" => $locationData["city"],
                "location_check_out" => null,
                "lat_long_check_in" => $locationData["lat_long"],
                "lat_long_check_out" => null,
                "status" => "bekerja",
            ]);

            // Update session with location data
            DB::table("sessions")
                ->where("id", session()->getId())
                ->update([
                    "user_id" => Auth::id(),
                    "ip_address" => $request->ip(),
                    "user_agent" => $request->userAgent(),
                    "location" => $locationData["city"],
                    "latitude" => $locationData["latitude"],
                    "longitude" => $locationData["longitude"],
                    "last_activity" => time(),
                ]);
        } else {
            // Update session with location data only
            DB::table("sessions")
                ->where("id", session()->getId())
                ->update([
                    "user_id" => Auth::id(),
                    "ip_address" => $request->ip(),
                    "user_agent" => $request->userAgent(),
                    "location" => $locationData["city"],
                    "latitude" => $locationData["latitude"],
                    "longitude" => $locationData["longitude"],
                    "last_activity" => time(),
                ]);
        }

        return redirect()->intended(route("dashboard"));
    }

    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            "email" => "Email atau password salah.",
        ]);
    }

    /**
     * Get geolocation data from IP address.
     *
     * @param  string  $ip
     * @return array
     */
    private function getGeolocationFromIP($ip)
    {
        try {
            // Get the real client IP considering proxy/ngrok
            $realIp = $ip;

            // Check for X-Forwarded-For header (ngrok adds this)
            if (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
                $realIp = $_SERVER["HTTP_X_FORWARDED_FOR"];
            }

            // Check for CF-Connecting-IP (Cloudflare)
            if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
                $realIp = $_SERVER["HTTP_CF_CONNECTING_IP"];
            }

            // Check for X-Real-IP (some proxies)
            if (isset($_SERVER["HTTP_X_REAL_IP"])) {
                $realIp = $_SERVER["HTTP_X_REAL_IP"];
            }

            Log::info("Real IP detected: " . $realIp);

            // If we still have localhost, try to get the actual client IP
            if ($realIp == "127.0.0.1" || $realIp == "::1") {
                // Try to get the actual client IP from the connection
                $realIp = $_SERVER["REMOTE_ADDR"] ?? $ip;
                Log::info("Falling back to REMOTE_ADDR: " . $realIp);
            }

            // Only process if we have a valid IP (not localhost)
            if ($realIp != "127.0.0.1" && $realIp != "::1") {
                Log::info("Processing IP: " . $realIp);
                // Call ip-api.com API
                $response = file_get_contents(
                    "http://ip-api.com/json/{$realIp}?fields=status,message,country,regionName,city,lat,lon",
                );
                $data = json_decode($response, true);

                if ($data["status"] === "success") {
                    $latLong = null;
                    if (isset($data["lat"]) && isset($data["lon"])) {
                        $latLong = $data["lat"] . "," . $data["lon"];
                    }

                    return [
                        "latitude" => $data["lat"] ?? null,
                        "longitude" => $data["lon"] ?? null,
                        "lat_long" => $latLong,
                        "city" =>
                            ($data["city"] ?? "Unknown") .
                            ", " .
                            ($data["regionName"] ?? "") .
                            ", " .
                            ($data["country"] ?? ""),
                    ];
                }
            }

            return [
                "latitude" => null,
                "longitude" => null,
                "lat_long" => null,
                "city" => "Unknown Location",
            ];
        } catch (\Exception $e) {
            Log::error("Error getting geolocation: " . $e->getMessage());
            return [
                "latitude" => null,
                "longitude" => null,
                "lat_long" => null,
                "city" => "Unknown Location",
            ];
        }
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $userId = Auth::id();

        // Get geolocation from IP before logout
        $locationData = $this->getGeolocationFromIP($request->ip());

        // Update attendance record for today
        $today = now()->toDateString();
        $attendance = Attendence::where("user_id", $userId)
            ->where("date", $today)
            ->first();

        if ($attendance) {
            // Update attendance with logout data
            $attendance->update([
                "check_out" => now()->toTimeString(),
                "location_check_out" => $locationData["city"],
                "lat_long_check_out" => $locationData["lat_long"],
                "status" => "selesai",
            ]);
        }

        // Logout the user
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
