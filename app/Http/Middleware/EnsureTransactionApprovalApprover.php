<?php

namespace App\Http\Middleware;

use App\Models\TransactionApproval;
use App\Services\TransactionApprovalService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTransactionApprovalApprover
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

        if ($approval->status !== TransactionApproval::STATUS_PENDING) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Approval sudah diproses.",
                    ],
                    422,
                );
            }

            abort(422);
        }

        $canApprove = app(TransactionApprovalService::class)
            ->canUserApproveApproval($user, $approval);

        if (!$canApprove) {
            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "User tidak memiliki otorisasi approval.",
                    ],
                    403,
                );
            }

            abort(403);
        }

        return $next($request);
    }
}
