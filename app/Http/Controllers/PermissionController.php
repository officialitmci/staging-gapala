<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PermissionController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::withCount("users")->orderBy("id")->get();
        return view(
            "pages.manajemen-pengguna.role-permission.index",
            compact("roles"),
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        // Buat role baru
        $role = Role::create(['name' => $request->name]);

        // Opsi menambahkan permission (kalau ada), tapi di modal kamu gak kirim permissions jadi ini bisa dilewati
        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        // Redirect langsung ke halaman detail role yang baru dibuat
        return redirect()
            ->route('permission.show', $role->id)
            ->with('success', 'Role berhasil ditambahkan');
    }

    /**
     * Display the permission form for a specific role.
     */
    public function show($roleId)
    {
        $role = Role::findOrFail($roleId);
        $rolePermissions = $role->permissions->pluck("name")->toArray();

        Log::info("Role Permissions:", $rolePermissions);

        // Define all available permissions based on the permission.blade.php structure
        $allPermissions = Permission::pluck("name")->toArray();

        Log::info("All Permissions:", $allPermissions);

        return view(
            "pages.manajemen-pengguna.role-permission.permission",
            compact("role", "rolePermissions", "allPermissions"),
        );
    }

    /**
     * Update permissions for a specific role.
     */
    public function update(Request $request, $roleId)
    {
        $request->validate([
            "permissions" => "array",
            "permissions.*" => "string",
        ]);

        $role = Role::findOrFail($roleId);

        // Assuming $request->permissions is an array of permission names or identifiers
        $permissions = [];
        foreach ($request->permissions as $permissionName) {
            $permission = Permission::where("name", $permissionName)->first();
            if ($permission) {
                $permissions[] = $permission;
            }
        }

        // Sync permissions to the role
        $role->syncPermissions($permissions);

        return redirect()
            ->route("permission.show", $roleId)
            ->with("success", "Permissions updated successfully.");
    }
}
