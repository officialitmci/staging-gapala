<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\LocationService;
use Jenssegers\Agent\Agent;
use Symfony\Component\HttpFoundation\Response;

class UpdateSessionLocation
{
    protected LocationService $locationService;
    protected Agent $agent;

    public function __construct(LocationService $locationService, Agent $agent)
    {
        $this->locationService = $locationService;
        $this->agent = $agent;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only update if session exists
        if ($request->hasSession() && $request->session()->isStarted()) {
            $sessionId = $request->session()->getId();
            $ipAddress = $this->getRealIpAddress($request);
            $userAgent = $request->userAgent();
            $userId = auth()->id();

            // Check if session exists
            $session = DB::table("sessions")->where("id", $sessionId)->first();

            if ($session) {
                $updateData = [];

                // Update user_id if user is authenticated and not already set
                if ($userId && empty($session->user_id)) {
                    $updateData["user_id"] = $userId;
                }

                // Update location if not already set
                if (empty($session->location)) {
                    $location = $this->locationService->getLocationFromIp(
                        $ipAddress,
                    );
                    if ($location) {
                        $updateData["location"] = $location;
                    }
                }

                // Parse user agent for device info if not already set
                if (
                    $userAgent &&
                    (empty($session->device_type) ||
                        empty($session->platform) ||
                        empty($session->browser))
                ) {
                    $this->agent->setUserAgent($userAgent);

                    if (empty($session->device_type)) {
                        $updateData["device_type"] = $this->getDeviceType();
                    }

                    if (empty($session->platform)) {
                        $updateData["platform"] = $this->agent->platform();
                    }

                    if (empty($session->browser)) {
                        $updateData["browser"] = $this->agent->browser();
                    }
                }

                // Update session if there's data to update
                if (!empty($updateData)) {
                    DB::table("sessions")
                        ->where("id", $sessionId)
                        ->update($updateData);
                }
            }
        }

        return $response;
    }

    /**
     * Get device type from Agent
     *
     * @return string
     */
    protected function getDeviceType(): string
    {
        if ($this->agent->isMobile()) {
            return "mobile";
        }

        if ($this->agent->isTablet()) {
            return "tablet";
        }

        if ($this->agent->isRobot()) {
            return "robot";
        }

        return "desktop";
    }

    /**
     * Get real client IP address from proxy headers
     * This handles ngrok, Cloudflare, and other reverse proxies
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function getRealIpAddress(Request $request): string
    {
        // Check for common proxy headers in order of priority
        $headers = [
            "HTTP_CF_CONNECTING_IP", // Cloudflare
            "HTTP_X_FORWARDED_FOR", // Standard proxy header
            "HTTP_X_REAL_IP", // Nginx proxy
            "HTTP_CLIENT_IP", // Some proxies
        ];

        foreach ($headers as $header) {
            $ip = $request->server($header);
            if ($ip && $this->isValidIpAddress($ip)) {
                // X-Forwarded-For can contain multiple IPs: client, proxy1, proxy2
                // We want the first one (the original client)
                if ($header === "HTTP_X_FORWARDED_FOR") {
                    $ips = explode(",", $ip);
                    $ip = trim($ips[0]);
                }

                if ($this->isValidIpAddress($ip)) {
                    return $ip;
                }
            }
        }

        // Fallback to default Laravel IP detection
        return $request->ip();
    }

    /**
     * Validate IP address format
     *
     * @param  string  $ip
     * @return bool
     */
    protected function isValidIpAddress(string $ip): bool
    {
        // Filter out invalid IPs, empty strings, and "unknown"
        if (empty($ip) || $ip === "unknown") {
            return false;
        }

        // Validate IPv4 or IPv6 format
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6,
        ) !== false;
    }
}
