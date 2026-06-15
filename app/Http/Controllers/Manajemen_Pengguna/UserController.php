<?php

namespace App\Http\Controllers\Manajemen_Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(["roles", "branch"])->get();
        $branches = Branch::all();
        $roles = Role::all();

        return view(
            "pages.manajemen-pengguna.data-pengguna.index",
            compact("users", "branches", "roles"),
        );
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                "name" => "required",
                'nik' => [
                    'required',
                    Rule::unique('users')->whereNull('deleted_at'),
                ],
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users')->whereNull('deleted_at'),
                ],
                "branch_id" => "required",
                "roles" => "required|array",
            ]);
            Log::info("Validasi Berhasil");
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error("Validasi Gagal:", $e->errors());
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Validasi gagal",
                    "errors" => $e->errors(),
                ],
                422,
            );
        }

        try {
            $user = new User();
            $user->name = $request->name;
            $user->nik = $request->nik;
            $user->phone = $request->phone;
            $user->email = $request->email;
            $user->branch_id = $request->branch_id;
            $user->password = Hash::make("password123");

            $user->save();

            Log::info("User Berhasil Dibuat via Eloquent, ID: " . $user->id);

            if ($request->has("roles")) {
                Log::info("Mencoba assign role...");
                $user->assignRole($request->roles);
                Log::info("Assign Role Berhasil");
            }

            return response()->json([
                "status" => "success",
                "message" => "Data pengguna berhasil ditambahkan.",
            ]);
        } catch (\Exception $e) {
            Log::error("Error Detail Eloquent: " . $e->getMessage());
            return response()->json(
                ["status" => "error", "message" => $e->getMessage()],
                500,
            );
        }
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => [
                'required',
                'string',
                Rule::unique('users')->ignore($user->id)->whereNull('deleted_at'),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id)->whereNull('deleted_at'),
            ],
            'phone' => 'nullable|string|max:15',
            'branch_id' => 'required|exists:branches,id',
            'roles' => 'required|array',
        ]);

        try {
            $user->update([
                "name" => $request->name,
                "nik" => $request->nik,
                "email" => $request->email,
                "phone" => $request->phone,
                "branch_id" => $request->branch_id,
            ]);

            $user->syncRoles($request->roles);

            return response()->json([
                "status" => "success",
                "message" => "Data pengguna berhasil diperbarui!",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal memperbarui data: " . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return response()->json([
                "status" => "success",
                "message" => "Data user berhasil dihapus!",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Gagal menghapus data: " . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function resetPassword(User $user)
    {
        try {
            $user->update([
                'password' => Hash::make('password123'),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Password pengguna berhasil direset',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal reset password: ' . $e->getMessage(),
            ], 500);
        }
    }
}
