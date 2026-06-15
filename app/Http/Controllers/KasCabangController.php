<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\TransactionLog;
use App\Models\FinancialApproval;
use App\Models\AuctionProfit;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class KasCabangController extends Controller
{
    public function index()
    {
        request()->merge([
            "no_sbg" => trim((string) request("no_sbg", "")),
        ]);

        $validated = request()->validate(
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
        $canViewAllBranches = $user?->hasAnyRole(["Superadmin", "Admin", "Supervisor"]) ?? false;
        $userBranch = $user?->branch_id ? Branch::find($user->branch_id) : null;
        $requestedBranchId = isset($validated["branch_id"]) ? (int) $validated["branch_id"] : null;
        $branchId = $canViewAllBranches ? $requestedBranchId : ($userBranch?->id ? (int) $userBranch->id : null);
        $branch = $branchId ? Branch::find($branchId) : null;
        $branches = $canViewAllBranches
            ? Branch::query()->orderBy("code")->get(["id", "name", "code", "balance"])
            : collect($userBranch ? [$userBranch] : []);

        $today = Carbon::today();
        $filterStartDate = !empty($validated["start_date"])
            ? Carbon::parse($validated["start_date"])->startOfDay()
            : $today->copy()->startOfMonth()->startOfDay();
        $filterEndDate = !empty($validated["end_date"])
            ? Carbon::parse($validated["end_date"])->endOfDay()
            : $today->copy()->endOfDay();
        $monthRangeEnd = now()->lessThan($filterEndDate) ? now() : $filterEndDate->copy();
        $periodDays = max(1, $filterStartDate->diffInDays($filterEndDate) + 1);
        $previousPeriodStart = $filterStartDate->copy()->subDays($periodDays)->startOfDay();
        $previousPeriodEnd = $filterStartDate->copy()->subDay()->endOfDay();
        $filterNoSbg = trim((string) ($validated["no_sbg"] ?? ""));
        $isSingleDayFilter = $filterStartDate->toDateString() === $filterEndDate->toDateString();
        $selectedBranchIds = $branchId
            ? [$branchId]
            : ($canViewAllBranches ? $branches->pluck("id")->map(fn ($id) => (int) $id)->all() : []);



        $defaultIncomeSummary = (object) [
            "total" => 0,
            "pinjaman" => 0,
            "bunga" => 0,
            "denda" => 0,
            "admin" => 0,
            "lelang" => 0,
            "cetak_sbg" => 0,
            "asuransi" => 0,
            "penitipan_barang" => 0,
            "setor" => 0,
            "lain" => 0,
        ];

        $defaultExpenseSummary = (object) [
            "total" => 0,
            "pinjaman" => 0,
            "topup" => 0,
        ];

        $startOfMonth = $today->copy()->startOfMonth();
        $startOfTrend = $filterStartDate->copy()->startOfDay();
        $endOfTrend = $filterEndDate->copy()->endOfDay();
        $applyCurrentDateFilter = function ($query) use ($filterStartDate, $filterEndDate, $isSingleDayFilter) {
            return $isSingleDayFilter
                ? $query->whereDate("created_at", $filterStartDate->toDateString())
                : $query->whereBetween("created_at", [$filterStartDate, $filterEndDate]);
        };
        $applyPreviousDateFilter = function ($query) use ($previousPeriodStart, $previousPeriodEnd, $periodDays) {
            return $periodDays === 1
                ? $query->whereDate("created_at", $previousPeriodStart->toDateString())
                : $query->whereBetween("created_at", [$previousPeriodStart, $previousPeriodEnd]);
        };

        if (!empty($selectedBranchIds)) {
            $baseQuery = TransactionLog::query()
                ->whereIn("branch_id", $selectedBranchIds)
                ->tap($applyCurrentDateFilter)
                ->when(
                    $filterNoSbg !== "",
                    fn ($query) => $query->whereHas("transaction.loan", function ($loanQuery) use ($filterNoSbg) {
                        $loanQuery->where("no_sbg", $filterNoSbg);
                    }),
                );

            $incomeSummary = (clone $baseQuery)
                ->where("type", "income")
                ->selectRaw("
                    COALESCE(SUM(amount_total), 0) as total,
                    COALESCE(SUM(amount_pinjaman), 0) as pinjaman,
                    COALESCE(SUM(amount_bunga), 0) as bunga,
                    COALESCE(SUM(amount_denda), 0) as denda,
                    COALESCE(SUM(amount_admin), 0) as admin,
                    COALESCE(SUM(amount_lelang), 0) as lelang,
                    COALESCE(SUM(amount_cetak_sbg), 0) as cetak_sbg,
                    COALESCE(SUM(amount_asuransi), 0) as asuransi,
                    COALESCE(SUM(amount_penitipan_barang), 0) as penitipan_barang,
                    COALESCE(SUM(amount_setor), 0) as setor,
                    COALESCE(SUM(amount_lain), 0) as lain
                ")
                ->first() ?? $defaultIncomeSummary;

            $expenseSummary = (clone $baseQuery)
                ->where("type", "expense")
                ->selectRaw("
                    COALESCE(SUM(amount_total), 0) as total,
                    COALESCE(SUM(amount_pinjaman), 0) as pinjaman,
                    COALESCE(SUM(amount_topup), 0) as topup
                ")
                ->first() ?? $defaultExpenseSummary;

            $monthIncome = (clone $baseQuery)
                ->where("type", "income")
                ->whereBetween("created_at", [$startOfMonth, $monthRangeEnd])
                ->sum("amount_total");

            $monthExpense = (clone $baseQuery)
                ->where("type", "expense")
                ->whereBetween("created_at", [$startOfMonth, $monthRangeEnd])
                ->sum("amount_total");

            $excessCustomerFunds = TransactionLog::query()
                ->whereIn('branch_id', $selectedBranchIds)
                ->where('type', 'income')
                ->when(
                    $filterNoSbg !== "",
                    fn ($query) => $query->whereHas("transaction.loan", function ($loanQuery) use ($filterNoSbg) {
                        $loanQuery->where("no_sbg", $filterNoSbg);
                    }),
                )
                ->selectRaw("
                    COALESCE(SUM(amount_kelebihan_nasabah), 0) as total
                ")
                ->first();

            $available = Branch::whereIn('id', $selectedBranchIds)
                ->sum('kelebihan_nasabah');

            $frozen = AuctionProfit::whereHas('itemAuction', function ($query) use ($selectedBranchIds) {
                $query->whereIn('branch_id', $selectedBranchIds);
            })
            ->whereNull('kelebihan_released_at')
            ->sum('amount_kelebihan');

            $dummyExcessCustomerFunds = [
                "available" => (int) $available,
                "frozen" => (int) $frozen,
                "total" => (int) ($available + $frozen),
            ];

            $todayIncome = (int) $incomeSummary->total;

            $todayExpense = (int) $expenseSummary->total;

            $yesterdayIncome = TransactionLog::query()
                ->whereIn("branch_id", $selectedBranchIds)
                ->tap($applyPreviousDateFilter)
                ->when(
                    $filterNoSbg !== "",
                    fn ($query) => $query->whereHas("transaction.loan", function ($loanQuery) use ($filterNoSbg) {
                        $loanQuery->where("no_sbg", $filterNoSbg);
                    }),
                )
                ->where("type", "income")
                ->sum("amount_total");

            $recentLogs = (clone $baseQuery)
                ->with(["transaction.loan", "transaction.loanPayments", "branch", "createdBy"])
                ->latest()
                ->paginate(20)
                ->withQueryString();

            $trendRows = (clone $baseQuery)
                ->whereBetween("created_at", [$startOfTrend, $endOfTrend])
                ->selectRaw("
                    DATE(created_at) as trx_date,
                    COALESCE(SUM(CASE WHEN type = 'income' THEN amount_total ELSE 0 END), 0) as income_total,
                    COALESCE(SUM(CASE WHEN type = 'expense' THEN amount_total ELSE 0 END), 0) as expense_total
                ")
                ->groupBy(DB::raw("DATE(created_at)"))
                ->orderBy("trx_date")
                ->get()
                ->keyBy("trx_date");
        } else {
            $incomeSummary = $defaultIncomeSummary;
            $expenseSummary = $defaultExpenseSummary;
            $monthIncome = 0;
            $monthExpense = 0;
            $todayIncome = 0;
            $todayExpense = 0;
            $yesterdayIncome = 0;
            $recentLogs = new LengthAwarePaginator([], 0, 20);
            $trendRows = collect();
        }

        $netCashflow = (int) $incomeSummary->total - (int) $expenseSummary->total;
        $todayNet = (int) $todayIncome - (int) $todayExpense;
        $monthNet = (int) $monthIncome - (int) $monthExpense;
        $transactionCount = !empty($selectedBranchIds)
            ? TransactionLog::query()
                ->whereIn("branch_id", $selectedBranchIds)
                ->tap($applyCurrentDateFilter)
                ->when(
                    $filterNoSbg !== "",
                    fn ($query) => $query->whereHas("transaction.loan", function ($loanQuery) use ($filterNoSbg) {
                        $loanQuery->where("no_sbg", $filterNoSbg);
                    }),
                )
                ->count()
            : 0;
        $coverageRatio = (int) $expenseSummary->total > 0
            ? round(((int) $incomeSummary->total / (int) $expenseSummary->total) * 100, 1)
            : 100;
        $todayIncomeDelta = (int) $todayIncome - (int) $yesterdayIncome;
        $visibleBranchBalance = !empty($selectedBranchIds)
            ? Branch::query()->whereIn("id", $selectedBranchIds)->sum("balance")
            : 0;

        $auctionProfit = AuctionProfit::whereHas('itemAuction', function($query) use ($selectedBranchIds) {
            $query->whereIn('branch_id', $selectedBranchIds);
        })
        ->sum('amount_kelebihan');

        $incomeBreakdown = collect([
            [
                "label" => "Piutang Gadai",
                "amount" => (int) $incomeSummary->pinjaman,
                "icon" => "ri-hand-coin-line",
                "tone" => "secondary",
            ],
            [
                "label" => "Pendapatan bunga",
                "amount" => (int) $incomeSummary->bunga,
                "icon" => "ri-coins-line",
                "tone" => "warning",
            ],
            [
                "label" => "Pendapatan denda",
                "amount" => (int) $incomeSummary->denda,
                "icon" => "ri-alarm-warning-line",
                "tone" => "danger",
            ],
            [
                "label" => "Pendapatan admin",
                "amount" => (int) $incomeSummary->admin,
                "icon" => "ri-file-list-3-line",
                "tone" => "info",
            ],
            [
                "label" => "Pendapatan lelang",
                "amount" => (int) $incomeSummary->lelang,
                "icon" => "ri-auction-line",
                "tone" => "primary",
            ],
            [
                "label" => "Pendapatan cetak SBG",
                "amount" => (int) $incomeSummary->cetak_sbg,
                "icon" => "ri-printer-cloud-line",
                "tone" => "success",
            ],
            [
                "label" => "Uang kelebihan nasabah",
                "amount" => (int) $dummyExcessCustomerFunds["total"],
                "icon" => "ri-safe-2-line",
                "tone" => "dark",
            ],
        ])->sortByDesc("amount")->values();

        $expenseBreakdown = collect([
            [
                "label" => "Pencairan pinjaman",
                "amount" => (int) $expenseSummary->pinjaman,
                "icon" => "ri-hand-coin-line",
            ],
            [
                "label" => "Top up cabang",
                "amount" => (int) $expenseSummary->topup,
                "icon" => "ri-bank-card-line",
            ],
        ])->filter(fn ($item) => $item["amount"] > 0)->values();

        $trendSeries = collect(CarbonPeriod::create(
            $startOfTrend->copy()->startOfDay(),
            "1 day",
            $filterEndDate->copy()->startOfDay(),
        ))->map(function ($date) use ($trendRows) {
            $row = $trendRows->get($date->toDateString());

            return [
                "label" => $date->translatedFormat("d M"),
                "income" => (int) ($row->income_total ?? 0),
                "expense" => (int) ($row->expense_total ?? 0),
                "net" => (int) ($row->income_total ?? 0) - (int) ($row->expense_total ?? 0),
            ];
        });

        return view("pages.kantor-cabang.kas-cabang.index", [
            "branch" => $branch,
            "branches" => $branches,
            "canViewAllBranches" => $canViewAllBranches,
            "incomeSummary" => $incomeSummary,
            "expenseSummary" => $expenseSummary,
            "incomeBreakdown" => $incomeBreakdown,
            "expenseBreakdown" => $expenseBreakdown,
            "recentLogs" => $recentLogs,
            "trendSeries" => $trendSeries,
            "dummyExcessCustomerFunds" => $dummyExcessCustomerFunds,
            "netCashflow" => $netCashflow,
            "todayIncome" => $todayIncome,
            "todayExpense" => $todayExpense,
            "todayNet" => $todayNet,
            "todayIncomeDelta" => $todayIncomeDelta,
            "monthIncome" => $monthIncome,
            "monthExpense" => $monthExpense,
            "monthNet" => $monthNet,
            "transactionCount" => $transactionCount,
            "coverageRatio" => $coverageRatio,
            "visibleBranchBalance" => $visibleBranchBalance,
            "selectedBranchId" => $branchId,
            "filterStartDate" => $filterStartDate->toDateString(),
            "filterEndDate" => $filterEndDate->toDateString(),
            "filterNoSbg" => $filterNoSbg,
            "auctionProfit" => $auctionProfit,
            "selectedBranchLabel" => $branch?->name ?? ($canViewAllBranches ? "Semua Cabang" : ($userBranch?->name ?? "Cabang belum ditentukan")),
        ]);

    }

    public function uangKelebihan(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
        ]);

        $user = Auth::user();
        $canViewAllBranches = $user?->hasAnyRole(['Superadmin', 'Admin', 'Supervisor']) ?? false;
        $userBranch = $user?->branch_id ? Branch::find($user->branch_id) : null;
        $branchId = $canViewAllBranches && isset($validated['branch_id']) ? (int) $validated['branch_id'] : ($userBranch?->id ?? null);
        $selectedBranch = Branch::find($branchId);

        $excessCustomerFunds = TransactionLog::query()
            ->where('branch_id', $branchId)
            ->where('type', 'income')
            ->selectRaw("
                COALESCE(SUM(amount_kelebihan_nasabah), 0) as total
            ")
            ->first();

        $available = Branch::where('id', $branchId)->sum('kelebihan_nasabah');

        $frozen = AuctionProfit::whereHas('itemAuction', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->sum('amount_kelebihan');

        $dummyExcessCustomerFunds = [
            'available' => (int) ($available ?? 0),
            'frozen' => (int) ($frozen ?? 0),
            'total' => (int) ($excessCustomerFunds->total ?? 0) + (int) ($frozen ?? 0),
        ];

        $soldItems = AuctionProfit::query()
        ->whereHas('itemAuction', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId)
                ->where('status', 'terjual');
        })
        ->with(['itemAuction.pawnItem.item', 'itemAuction.auctionProfit'])
        ->get();

        foreach ($soldItems as $item) {


            $item->sisa_waktu = (int) Carbon::now()->diffInDays(Carbon::parse($item->itemAuction->auctionProfit->freeze_end), false);
        }


        return view('pages.kantor-cabang.kas-cabang.uang-kelebihan', [
            'branch' => $selectedBranch,
            'dummyExcessCustomerFunds' => $dummyExcessCustomerFunds,
            'soldItems' => $soldItems,
        ]);
    }

    public function alokasiUangKelebihan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'amount' => 'required',
            'notes' => 'nullable|string',
        ], [
            'branch_id.required' => 'Cabang wajib dipilih.',
            'branch_id.exists' => 'Cabang tidak ditemukan.',
            'amount.required' => 'Jumlah uang kelebihan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', $validator->errors()->first());
        }

        $amount = preg_replace('/[^0-9]/', '', $request->amount);
        $amount = (float) $amount;

        if ($amount <= 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jumlah uang kelebihan harus lebih dari 0.');
        }

        try {
            DB::beginTransaction();

            $branch = Branch::where('id', $request->branch_id)
                ->lockForUpdate()
                ->first();

            if (!$branch) {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->with('error', 'Cabang tidak ditemukan.');
            }

            $kelebihanNasabah = (float) $branch->kelebihan_nasabah;

            if ($amount > $kelebihanNasabah) {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Jumlah penarikan tidak boleh melebihi saldo kelebihan nasabah.');
            }

            $branch->kelebihan_nasabah = $kelebihanNasabah - $amount;
            $branch->save();

            FinancialApproval::create([
                'type' => 'alokasi_uang_kelebihan',
                'amount' => $amount,
                'from_branch_id' => $branch->id,
                'to_branch_id' => $branch->id,
                'auction_profit_id' => null,
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'notes' => $request->notes,
                'created_by' => Auth::check() ? Auth::id() : null,
                'updated_by' => Auth::check() ? Auth::id() : null,
            ]);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Pengajuan tarik uang kelebihan berhasil dibuat.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses penarikan uang kelebihan. ' . $th->getMessage());
        }
    }
}
