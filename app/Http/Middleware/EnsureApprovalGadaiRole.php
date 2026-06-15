<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovalGadaiRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Unauthorized.",
                    ],
                    401,
                );
            }

            abort(401);
        }

        $roles = [];
        if (is_callable([$user, "getRoleNames"])) {
            $roleNames = call_user_func([$user, "getRoleNames"]);
            if ($roleNames instanceof \Illuminate\Support\Collection) {
                $roles = $roleNames
                    ->map(fn($r) => strtolower((string) $r))
                    ->all();
            } elseif (is_array($roleNames)) {
                $roles = array_map(
                    fn($r) => strtolower((string) $r),
                    $roleNames,
                );
            }
        }

        $isSuperadmin = in_array("superadmin", $roles, true);
        $isAdmin = in_array("admin", $roles, true);
        $isSupervisor = in_array("supervisor", $roles, true);

        if ($isSuperadmin || $isAdmin) {
            return $next($request);
        }

        if ($isSupervisor) {
            $hasBranch = Branch::query()
                ->where("spv_id", (int) $user->id)
                ->exists();
            if ($hasBranch) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Forbidden.",
                ],
                403,
            );
        }

        abort(403);
    }
}
