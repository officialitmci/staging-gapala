<?php

namespace App\Http\Middleware;

use App\Models\TransactionApproval;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTransactionApprovalRequester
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

        $approvalId =
            (int) ($request->route("approvalId") ??
                ($request->route("id") ?? 0));
        $approval = TransactionApproval::query()
            ->whereKey($approvalId)
            ->first();
        if (!$approval) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Approval tidak ditemukan.",
                    ],
                    404,
                );
            }

            abort(404);
        }

        if (
            !$approval->requested_by ||
            (int) $approval->requested_by !== (int) $user->id
        ) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "User tidak memiliki otorisasi untuk approval ini.",
                    ],
                    403,
                );
            }

            abort(403);
        }

        if (
            $approval->status !== TransactionApproval::STATUS_REVISION_REQUESTED
        ) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Approval tidak dalam status revisi.",
                    ],
                    422,
                );
            }

            abort(422);
        }

        return $next($request);
    }
}
