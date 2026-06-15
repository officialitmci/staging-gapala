<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show the profile page with sessions data.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Update current session's user_id if not set
        $currentSessionId = session()->getId();
        $currentSession = DB::table("sessions")
            ->where("id", $currentSessionId)
            ->first();

        if ($currentSession && empty($currentSession->user_id)) {
            DB::table("sessions")
                ->where("id", $currentSessionId)
                ->update(["user_id" => Auth::id()]);
        }

        // Get all sessions for the authenticated user
        $sessions = DB::table("sessions")
            ->where("user_id", Auth::id())
            ->orderBy("last_activity", "desc")
            ->get([
                "id",
                "ip_address",
                "user_agent",
                "location",
                "device_type",
                "platform",
                "browser",
                "last_activity",
                "created_at",
                "updated_at",
            ]);

        // Format the sessions data
        $formattedSessions = $sessions->map(function ($session) {
            $deviceInfo = $this->parseDeviceInfo(
                $session->device_type,
                $session->platform,
                $session->browser,
            );
            $location = $session->location ?? "Unknown Location";
            $lastActivity = $this->formatLastActivity($session->last_activity);

            return (object) [
                "id" => $session->id,
                "device_type" => $session->device_type,
                "platform" => $session->platform,
                "browser" => $session->browser,
                "device_display" => $deviceInfo,
                "location" => $location,
                "last_activity" => $lastActivity,
                "ip_address" => $session->ip_address,
                "is_current" => $session->id === session()->getId(),
            ];
        });

        return view("pages.pengaturan-profile.index", [
            "sessions" => $formattedSessions,
        ]);
    }

    /**
     * Update the user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                "name" => "required|string|min:3",
                "nik" =>
                    "required|numeric|digits:16|unique:users,nik," . Auth::id(),
                "phone" => "nullable|string|min:9",
            ],
            [
                "name.required" => "Nama lengkap wajib diisi",
                "name.string" => "Nama lengkap harus berupa teks",
                "name.min" => "Nama lengkap minimal 3 karakter",
                "nik.required" => "NIK wajib diisi",
                "nik.numeric" => "NIK harus berupa angka",
                "nik.digits" => "NIK harus terdiri dari tepat 16 digit angka",
                "nik.unique" => "NIK sudah terdaftar",
                "phone.string" => "Nomor telepon harus berupa teks",
                "phone.min" => "Nomor telepon minimal 9 digit",
            ],
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Validasi gagal",
                    "errors" => $validator->errors(),
                ],
                422,
            );
        }

        try {
            $user = User::findOrFail(Auth::id());
            $user->name = $request->name;
            $user->nik = $request->nik;
            $user->phone = $request->phone;
            $user->save();

            return response()->json(
                [
                    "success" => true,
                    "message" => "Profil berhasil diperbarui",
                    "user" => $user,
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan saat memperbarui profil",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get user sessions with device and location information.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSessions(): JsonResponse
    {
        try {
            // Update current session's user_id if not set
            $currentSessionId = session()->getId();
            $currentSession = DB::table("sessions")
                ->where("id", $currentSessionId)
                ->first();

            if ($currentSession && empty($currentSession->user_id)) {
                DB::table("sessions")
                    ->where("id", $currentSessionId)
                    ->update(["user_id" => Auth::id()]);
            }

            $sessions = DB::table("sessions")
                ->where("user_id", Auth::id())
                ->orderBy("last_activity", "desc")
                ->get([
                    "id",
                    "ip_address",
                    "user_agent",
                    "location",
                    "device_type",
                    "platform",
                    "browser",
                    "last_activity",
                    "created_at",
                    "updated_at",
                ]);

            // Format the sessions data
            $formattedSessions = $sessions->map(function ($session) {
                $deviceInfo = $this->parseDeviceInfo(
                    $session->device_type,
                    $session->platform,
                    $session->browser,
                );
                $location = $session->location ?? "Unknown Location";
                $lastActivity = $this->formatLastActivity(
                    $session->last_activity,
                );

                return [
                    "id" => $session->id,
                    "device_type" => $session->device_type,
                    "platform" => $session->platform,
                    "browser" => $session->browser,
                    "device_display" => $deviceInfo,
                    "location" => $location,
                    "last_activity" => $lastActivity,
                    "ip_address" => $session->ip_address,
                    "is_current" => $session->id === session()->getId(),
                ];
            });

            return response()->json(
                [
                    "success" => true,
                    "sessions" => $formattedSessions,
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan saat mengambil data sesi",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Parse device information into a readable format.
     *
     * @param  string  $deviceType
     * @param  string  $platform
     * @param  string  $browser
     * @return string
     */
    private function parseDeviceInfo($deviceType, $platform, $browser)
    {
        $parts = [];

        if ($browser) {
            $parts[] = $browser;
        }

        if ($platform) {
            $parts[] = $platform;
        }

        if ($deviceType) {
            $parts[] = $deviceType;
        }

        return implode(" - ", $parts);
    }

    /**
     * Format last activity timestamp.
     *
     * @param  int  $timestamp
     * @return string
     */
    private function formatLastActivity($timestamp)
    {
        $date = \Carbon\Carbon::createFromTimestamp($timestamp);
        return $date->format('F d, Y \a\t g:i A');
    }

    /**
     * Logout from all sessions for the user (except current if specified).
     *
     * @param  string|null  $sessionId
     * @return \Illuminate\Http\Response
     */
    public function logoutSession($sessionId = null): JsonResponse
    {
        try {
            // If session ID is provided and matches current session, prevent logout
            if ($sessionId && $sessionId === session()->getId()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Tidak dapat logout dari sesi saat ini",
                    ],
                    400,
                );
            }

            // Delete all sessions for the user
            $update = DB::table("sessions")->where("id", $sessionId)->delete();

            if ($update > 0) {
                return response()->json(
                    [
                        "success" => true,
                        "message" => "Berhasil logout dari {$update} sesi",
                    ],
                    200,
                );
            } else {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Tidak ada sesi untuk dihapus",
                    ],
                    404,
                );
            }
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan saat menghapus sesi",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Logout from all sessions including current and redirect to login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logoutAll(Request $request): JsonResponse
    {
        try {
            // Delete all sessions for the current user
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            DB::table("sessions")->where("user_id", Auth::id())->delete();

            return response()->json(
                [
                    "success" => true,
                    "message" => "Berhasil logout dari semua sesi",
                    "redirect" => "/login",
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Terjadi kesalahan saat logout dari semua sesi",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Change the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                "old_password" => "required|string",
                "new_password" => "required|string|min:8|confirmed",
            ],
            [
                "old_password.required" => "Password lama wajib diisi",
                "new_password.required" => "Password baru wajib diisi",
                "new_password.min" => "Password baru minimal 8 karakter",
                "new_password.confirmed" => "Konfirmasi password tidak cocok",
            ],
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Validasi gagal",
                    "errors" => $validator->errors(),
                ],
                422,
            );
        }

        try {
            $user = User::findOrFail(Auth::id());

            // Verify old password
            if (!Hash::check($request->old_password, $user->password)) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Password lama tidak sesuai",
                    ],
                    422,
                );
            }

            // Update password
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(
                [
                    "success" => true,
                    "message" => "Password berhasil diubah",
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan saat mengubah password",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }
}
