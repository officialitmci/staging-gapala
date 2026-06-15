<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\FinancialLog;
use App\Models\FinancialApproval;
use App\Models\AuctionProfit;
use App\Models\AlokasiUangKelebihan;
use Illuminate\Http\Request;
use App\Models\TransactionLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FinancialApprovalController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            "type" => "required|in:topup,setor",
            "amount" => "required|numeric|min:1",
            "notes" => "nullable|string|max:500",
            "branch_id" => "nullable|exists:branches,id",
        ]);

        $user = auth()->user();
        $amount = (float) $request->amount;

        $headOffice = Branch::where("is_head_office", true)->first();
        if (!$headOffice) {
            return redirect()
                ->back()
                ->with("error", "Kantor pusat tidak ditemukan.");
        }

        if ($request->type === "topup") {
            if (!$request->branch_id) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with("error", "Cabang tujuan tidak ditentukan.");
            }

            $toBranch = Branch::findOrFail($request->branch_id);


            if ((float) $headOffice->kas_cabang < $amount) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        "error",
                        "Topup gagal: saldo kas kantor pusat tidak mencukupi.",
                    );
            }

            FinancialApproval::create([
                "type" => $request->type,
                "amount" => $amount,
                "from_branch_id" => $headOffice->id,
                "to_branch_id" => $toBranch->id,
                "status" => "pending",
                "notes" => $request->notes,
            ]);

            return redirect()
                ->back()
                ->with(
                    "success",
                    "Permintaan topup ke cabang " .
                        $toBranch->name .
                        " berhasil dikirim dan menunggu persetujuan.",
                );
        }

        $fromBranch = $user->branch;

        if (!$fromBranch) {
            return redirect()
                ->back()
                ->with("error", "Anda tidak memiliki cabang terkait.");
        }

        if ((float) $fromBranch->balance < $amount) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "Setor gagal: saldo Kas tidak mencukupi.");
        }

        FinancialApproval::create([
            "type" => $request->type,
            "amount" => $amount,
            "from_branch_id" => $fromBranch->id,
            "to_branch_id" => $headOffice->id,
            "status" => "pending",
            "notes" => $request->notes,
        ]);

        return redirect()
            ->back()
            ->with(
                "success",
                "Permintaan setor berhasil dikirim dan menunggu persetujuan.",
            );
    }

    public function approve($id)
    {
        DB::beginTransaction();

        $today = Carbon::today();

        try {
            $approval = FinancialApproval::where("id", $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($approval->status !== "pending") {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->with("error", "Permintaan ini sudah diproses.");
            }

            $fromBranch = Branch::where("id", $approval->from_branch_id)
                ->lockForUpdate()
                ->firstOrFail();

            $toBranch = Branch::where("id", $approval->to_branch_id)
                ->lockForUpdate()
                ->firstOrFail();

            $amount = (float) $approval->amount;

            if ($approval->type === "setor") {
                if ((float) $fromBranch->balance < $amount) {
                    throw new \Exception(
                        "Saldo cabang tidak mencukupi untuk setor."
                    );
                }

                $updated = Branch::where("id", $fromBranch->id)
                    ->where("balance", ">=", $amount)
                    ->decrement("balance", $amount);

                if ($updated === 0) {
                    throw new \Exception(
                        "Saldo cabang berubah, tidak mencukupi untuk setor."
                    );
                }

                $toBranch->increment("kas_cabang", $amount);

            } elseif ($approval->type === "auction") {
                $toBranch->increment("balance_auction_branch", $amount);
                $toBranch->increment("balance", $amount);

            } elseif ($approval->type === "penarikan_uang_kelebihan") {
                $auctionProfit = AuctionProfit::where('id', $approval->auction_profit_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($auctionProfit->status !== 'waiting') {
                    throw new \Exception("Status uang kelebihan bukan waiting.");
                }

                $auctionProfit->update([
                    'kelebihan_released_at' => $today,
                    'status' => 'taken',
                ]);

            } elseif ($approval->type === "alokasi_uang_kelebihan") {
                Log::info('APPROVE TYPE ALOKASI UANG KELEBIHAN START', [
                    'approval_id' => $approval->id,
                    'branch_id' => $approval->from_branch_id,
                    'amount' => $amount,
                    'notes' => $approval->notes,
                ]);

                $alokasi = AlokasiUangKelebihan::create([
                    'branch_id' => $approval->from_branch_id,
                    'jumlah_uang' => $amount,
                    'keterangan' => $approval->notes,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'created_at' => now(),
                    'created_by' => auth()->id(),
                ]);

                Log::info('ALOKASI UANG KELEBIHAN CREATED', [
                    'approval_id' => $approval->id,
                    'alokasi_uang_kelebihan_id' => $alokasi->id,
                    'branch_id' => $alokasi->branch_id,
                    'jumlah_uang' => $alokasi->jumlah_uang,
                ]);

            } else {
                if ((float) $fromBranch->kas_cabang < $amount) {
                    throw new \Exception(
                        "Saldo kas cabang kantor pusat tidak mencukupi untuk topup."
                    );
                }

                $updated = Branch::where("id", $fromBranch->id)
                    ->where("kas_cabang", ">=", $amount)
                    ->decrement("kas_cabang", $amount);

                if ($updated === 0) {
                    throw new \Exception(
                        "Saldo kantor pusat berubah, tidak mencukupi untuk topup."
                    );
                }

                $toBranch->increment("balance", $amount);
            }

            $approval->update([
                "status" => "approved",
                "approved_by" => auth()->id(),
                "approved_at" => now(),
            ]);

            DB::commit();

            return redirect()
                ->back()
                ->with("success", "Permintaan berhasil disetujui.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with(
                    "error",
                    "Gagal menyetujui permintaan: " . $e->getMessage()
                );
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            "rejection_reason" => "nullable|string|max:500",
        ]);

        $approval = FinancialApproval::findOrFail($id);

        if ($approval->status !== "pending") {
            return redirect()
                ->back()
                ->with("error", "Permintaan ini sudah diproses.");
        }

        $approval->status = "rejected";
        $approval->notes =
            $approval->notes .
            "\n\nDitolak dengan alasan: " .
            ($request->rejection_reason ?: "Tidak ada alasan");
        $approval->approved_by = auth()->id();
        $approval->approved_at = now();

        if ($approval->type === "auction") {
            $fromBranch = Branch::findOrFail($approval->from_branch_id);
            $fromBranch->increment('balance_auction_head_office', $approval->amount);

        } elseif ($approval->type === "penarikan_uang_kelebihan") {
            $auctionProfit = AuctionProfit::findOrFail($approval->auction_profit_id);
            $auctionProfit->status = 'frozen';
            $auctionProfit->save();
        }

        $approval->save();

        return redirect()
        ->back()
        ->with("success_reject", "Data telah ditolak dengan alasan: " . ($request->rejection_reason ?: "Tidak ada alasan"));
    }

    public function index()
    {
        $user = Auth::user();

        $query = FinancialApproval::with([
            "fromBranch",
            "toBranch",
            "creator",
            "approvedBy",
        ])->orderBy("created_at", "desc");

        /*
    |--------------------------------------------------------------------------
    | SUPERADMIN
    |--------------------------------------------------------------------------
    */
        if ($user->hasRole("Superadmin")) {

            $query->whereIn("type", ["setor", "penarikan_uang_kelebihan", "alokasi_uang_kelebihan"]);
        }
        /*
    |--------------------------------------------------------------------------
    | SUPERVISOR
    |--------------------------------------------------------------------------
    */ elseif (
            $user->hasRole("Supervisor")
        ) {
            // Hanya setor
            $query->whereIn("type", ["setor", "penarikan_uang_kelebihan", "alokasi_uang_kelebihan"]);

            // Jika supervisor punya branch relasi
            // if ($user->branch_id) {
            //     $query->where("to_branch_id", $user->branch_id);
            // }
        }
        /*
    |--------------------------------------------------------------------------
    | ROLE CABANG
    |--------------------------------------------------------------------------
    */ else {
            // Tidak boleh lihat setor
            $query->whereNotIn("type", ["setor", "penarikan_uang_kelebihan", "alokasi_uang_kelebihan"]);

            // Hanya approval milik cabangnya sendiri
            if ($user->branch_id) {
                $query->where("to_branch_id", $user->branch_id);
            }
        }

        $approvals = $query->get();

        return view("pages.approval-keuangan.index", compact("approvals"));
    }

    /**
     * Show cash details for a branch
     */
    public function detailKas(Request $request)
    {
        $user = Auth::user();
        $branchId = $request->query("branch_id");

        // Get the head office
        $headOffice = Branch::where("is_head_office", true)->first();
        if (!$headOffice) {
            return redirect()
                ->back()
                ->with("error", "Kantor pusat tidak ditemukan.");
        }

        $financialLogs = TransactionLog::with([
            'transaction.loan.pawnItem',
            'transaction.loan.branch',
            'transaction.loanPayments',
        ])
        ->where('type', 'income')
        ->latest()
        ->get();

        $headOfficeCash = $headOffice->kas_cabang;

        // Determine which branch to show details for
        if ($user->hasanyrole("Superadmin|Supervisor")) {
            // Superadmin/Supervisor can view any branch or head office
            if ($branchId) {
                $branch = Branch::findOrFail($branchId);
            } else {
                $branch = $headOffice;
            }
        } else {
            // Regular users can only view their own branch
            $branch = $user->branch;
            if (!$branch) {
                return redirect()
                    ->back()
                    ->with("error", "Anda tidak memiliki cabang terkait.");
            }
        }

        // Get financial approvals related to this branch
        $approvals = FinancialApproval::with([
            "fromBranch",
            "toBranch",
            "creator",
            "approvedBy",
        ])
            ->where(function ($query) use ($branch) {
                $query
                    ->where("from_branch_id", $branch->id)
                    ->orWhere("to_branch_id", $branch->id);
            })
            ->orderBy("created_at", "desc")
            ->get();

        // Calculate statistics
        $totalTopupIn = $approvals
            ->where("type", "topup")
            ->where("to_branch_id", $branch->id)
            ->where("status", "approved")
            ->sum("amount");

        $totalSetorOut = $approvals
            ->where("type", "setor")
            ->where("from_branch_id", $branch->id)
            ->where("status", "approved")
            ->sum("amount");

        $totalTopupOut = $approvals
            ->where("type", "topup")
            ->where("from_branch_id", $branch->id)
            ->where("status", "approved")
            ->sum("amount");

        $totalSetorIn = $approvals
            ->where("type", "setor")
            ->where("to_branch_id", $branch->id)
            ->where("status", "approved")
            ->sum("amount");

        $pendingApprovals = $approvals->where("status", "pending");
        $approvedApprovals = $approvals->where("status", "approved");
        $rejectedApprovals = $approvals->where("status", "rejected");

        return view(
            "pages.financials.detail-kas",
            compact(
                "branch",
                "headOffice",
                "headOfficeCash",
                "approvals",
                "totalTopupIn",
                "totalSetorOut",
                "totalTopupOut",
                "totalSetorIn",
                "pendingApprovals",
                "approvedApprovals",
                "rejectedApprovals",
                "financialLogs",
            ),
        );
    }


    public function addIncomeHead(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'source' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
        ]);

        try {
            $headOffice = Branch::where('is_head_office', true)->firstOrFail();

            \DB::beginTransaction();

            FinancialLog::create([
                'branch_id' => $headOffice->id,
                'amount' => $request->amount,
                'source' => $request->source,
            ]);

            $headOffice->increment('kas_cabang', $request->amount);

            \DB::commit();

            return redirect()->back()->with('success', 'Pemasukan berhasil ditambahkan.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan pemasukan: '.$e->getMessage());
        }
    }
}
