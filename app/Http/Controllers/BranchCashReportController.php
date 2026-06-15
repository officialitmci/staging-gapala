<?php

namespace App\Http\Controllers;

use App\Exports\KasCabangReportExport;
use App\Models\Branch;
use App\Models\TransactionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class BranchCashReportController extends Controller
{
    public function download(Request $request)
    {
        $request->merge([
            "no_sbg" => trim((string) $request->input("no_sbg", "")),
        ]);

        $validated = $request->validate(
            [
                "branch_id" => ["nullable", "integer", "exists:branches,id"],
                "start_date" => ["nullable", "date"],
                "end_date" => ["nullable", "date", "after_or_equal:start_date", "before_or_equal:today"],
                "no_sbg" => ["nullable", "string", "max:255", Rule::exists("loans", "no_sbg")],
            ],
            [
                "end_date.after_or_equal" => "Tanggal mulai tidak boleh lebih besar dari tanggal selesai.",
                "end_date.before_or_equal" => "Tanggal selesai tidak boleh lebih besar dari hari ini.",
                "no_sbg.exists" => "Nomor SBG tidak ditemukan.",
            ],
        );

        $user = Auth::user();
        $scope = $this->resolveBranchScope($validated);

        if (empty($scope["branch_ids"])) {
            return redirect()
                ->route("kas-cabang")
                ->with("error", "Akun {$user?->name} belum terhubung dengan cabang.");
        }

        $today = Carbon::today();
        $startDate = !empty($validated["start_date"])
            ? Carbon::parse($validated["start_date"])->startOfDay()
            : $today->copy()->startOfMonth()->startOfDay();
        $endDate = !empty($validated["end_date"])
            ? Carbon::parse($validated["end_date"])->endOfDay()
            : $today->copy()->endOfDay();
        $filterNoSbg = trim((string) ($validated["no_sbg"] ?? ""));

        if ($startDate->gt($endDate)) {
            return redirect()
                ->back()
                ->withErrors(["start_date" => "Tanggal mulai tidak boleh lebih besar dari tanggal selesai."])
                ->withInput();
        }

        $relations = [
            "branch" => fn ($query) => $query->withTrashed(),
            "transaction" => fn ($query) => $query->withTrashed(),
            "transaction.customer" => fn ($query) => $query->withTrashed(),
            "transaction.loan" => fn ($query) => $query->withTrashed(),
            "transaction.loan.customer" => fn ($query) => $query->withTrashed(),
            "transaction.loan.pawnItem" => fn ($query) => $query->withTrashed(),
            "transaction.loan.pawnItem.item" => fn ($query) => $query->withTrashed(),
            "transaction.loan.pawnItem.item.brand" => fn ($query) => $query->withTrashed(),
            "transaction.loan.pawnItem.goldItem",
            "transaction.loan.pawnItem.vehicleItem",
            "transaction.loan.loanPayments" => fn ($query) => $query->withTrashed(),
            "transaction.loanPayments" => fn ($query) => $query->withTrashed(),
        ];

        $logQuery = fn () => TransactionLog::query()
            ->with($relations)
            ->whereIn("branch_id", $scope["branch_ids"])
            ->when(
                $filterNoSbg !== "",
                fn ($query) => $query->whereHas("transaction.loan", function ($loanQuery) use ($filterNoSbg) {
                    $loanQuery->where("no_sbg", $filterNoSbg);
                }),
            );

        $logs = $logQuery()
            ->whereBetween("created_at", [$startDate, $endDate])
            ->orderBy("created_at")
            ->orderBy("id")
            ->get();

        $balanceLogs = $logQuery()
            ->where("created_at", "<=", $endDate)
            ->orderBy("created_at")
            ->orderBy("id")
            ->get();

        $fileName = sprintf(
            "report-kas-cabang-%s-%s-sd-%s.xlsx",
            Str::slug($scope["branch_label"]),
            $startDate->toDateString(),
            $endDate->toDateString(),
        );

        return Excel::download(
            new KasCabangReportExport($logs, $balanceLogs, $startDate, $endDate, $scope["branch_label"]),
            $fileName,
        );
    }

    private function resolveBranchScope(array $validated): array
    {
        $user = Auth::user();
        $canDownloadAnyBranch = $user?->hasAnyRole(["Supervisor", "Admin", "Superadmin"]) ?? false;

        if ($canDownloadAnyBranch && !empty($validated["branch_id"])) {
            $branch = Branch::query()->findOrFail((int) $validated["branch_id"]);

            return [
                "branch_ids" => [(int) $branch->id],
                "branch_label" => $this->branchLabel($branch),
            ];
        }

        if ($canDownloadAnyBranch) {
            $branches = Branch::query()
                ->orderBy("code")
                ->get(["id", "name", "code"]);

            return [
                "branch_ids" => $branches->pluck("id")->map(fn ($id) => (int) $id)->all(),
                "branch_label" => "Semua Cabang",
            ];
        }

        $branch = $user?->branch_id
            ? Branch::query()->find((int) $user->branch_id)
            : null;

        return [
            "branch_ids" => $branch ? [(int) $branch->id] : [],
            "branch_label" => $branch ? $this->branchLabel($branch) : "Cabang belum ditentukan",
        ];
    }

    private function branchLabel(Branch $branch): string
    {
        return trim($branch->name . ($branch->code ? " ({$branch->code})" : ""));
    }
}
