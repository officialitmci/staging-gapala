<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\BranchLog;
use App\Models\Location;
use App\Models\BankNote;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with(["location", "headBranch"])->get();
        $locations = Location::all();

        $headBranches = User::role("Kepala Cabang")->get();

        return view(
            "pages.kantor-cabang.index",
            compact("branches", "locations", "headBranches"),
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "address" => "required|string|max:255",
            "location_id" => "required|exists:locations,id",
            "latitude" => "required|numeric",
            "longitude" => "required|numeric",
            "phone" => "required|string|max:20",
            "head_branch_id" => "nullable|exists:users,id",
        ]);

        Branch::create($validated);

        return response()->json([
            "status" => "success",
            "message" => "Cabang berhasil ditambahkan",
        ]);
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "address" => "required|string|max:255",
            "location_id" => "required|exists:locations,id",
            "latitude" => "required|numeric",
            "longitude" => "required|numeric",
            "phone" => "required|string|max:20",
            "head_branch_id" => "nullable|exists:users,id",
        ]);

        $branch->update($validated);

        return response()->json([
            "status" => "success",
            "message" => "Cabang berhasil diupdate",
        ]);
    }

    public function destroy(Branch $branch)
    {
        try {
            $branch->delete();

            return response()->json([
                "status" => "success",
                "message" => "Cabang berhasil dihapus",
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

    public function show(Branch $branch)
    {
        $branch->load(["location", "creator", "updater"]);
        $branchLogs = BranchLog::with([
            "branch",
            "bankNotes",
            "openingApprovedBy",
            "closingApprovedBy",
            "creator",
            "updater",
        ])
            ->where("branch_id", $branch->id)
            ->orderBy("log_date", "desc")
            ->orderBy("created_at", "desc")
            ->get();

        return view(
            "pages.kantor-cabang.detail",
            compact("branch", "branchLogs"),
        );
    }

    public function close(Request $request)
    {
        $user = Auth::user();

        if (!$user->branch) {
            abort(403, "User tidak memiliki cabang");
        }

        $branch = $user->branch;

        try {
            DB::transaction(function () use ($request, $branch, $user) {
                $branchLog = BranchLog::firstOrCreate(
                    [
                        "branch_id" => $branch->id,
                        "log_date" => Carbon::today(),
                    ],
                    [
                        "created_by" => $user->id,
                        "updated_by" => $user->id,
                    ],
                );

                $branchLog->update([
                    "status_closing" => "waiting",
                    "closing_at" => Carbon::now(),
                    "closing_system_balance" => $branch->balance,
                    "updated_by" => $user->id,
                ]);

                $branchLog->bankNotes()->detach();

                $totalFisik = 0;

                foreach ($request->bank_notes ?? [] as $bankNoteId => $amount) {
                    if ((int) $amount <= 0) {
                        continue;
                    }

                    $bankNote = BankNote::findOrFail($bankNoteId);

                    $subtotal = $bankNote->denomination * (int) $amount;
                    $totalFisik += $subtotal;

                    $branchLog->bankNotes()->attach($bankNoteId, [
                        "amount" => (int) $amount,
                        "total" => $subtotal,
                        "created_by" => $user->id,
                        "updated_by" => $user->id,
                    ]);
                }

                if ($totalFisik != $branch->balance) {
                    $selisih = $totalFisik - $branch->balance;

                    $formattedSelisih =
                        ($selisih > 0 ? "+" : "") .
                        number_format($selisih, 0, ",", ".");

                    throw new \DomainException(
                        "Total kas fisik tidak sesuai saldo sistem (Rp. {$formattedSelisih})",
                    );
                }

                $branchLog->update([
                    "closing_balance" => $totalFisik,
                    "updated_by" => $user->id,
                ]);

                $branch->update([
                    "balance" => 0,
                    "updated_by" => $user->id,
                ]);
            });
        } catch (\DomainException $e) {
            return back()->with("error", $e->getMessage());
        } catch (\Throwable $e) {
            // optional: log error sistem
            Log::error("Close branch error", [
                "error" => $e->getMessage(),
            ]);

            return back()->with(
                "error",
                "Terjadi kesalahan sistem, silakan coba lagi",
            );
        }

        return back()->with(
            "success",
            "Permintaan tutup cabang berhasil diajukan",
        );
    }

    public function open()
    {
        $user = Auth::user();

        if (!$user->branch) {
            abort(403, "User tidak memiliki cabang");
        }

        $branch = $user->branch;

        if ($branch->status === "open") {
            return back()->with("warning", "Cabang sudah dalam kondisi buka");
        }

        DB::transaction(function () use ($branch, $user) {
            $lastClosingLog = BranchLog::with("bankNotes")
                ->where("branch_id", $branch->id)
                ->where("status_closing", "approved")
                ->whereNotNull("closing_balance")
                ->orderByDesc("closing_at")
                ->lockForUpdate()
                ->first();

            if (!$lastClosingLog) {
                throw new \Exception("Tidak ditemukan data penutupan terakhir");
            }

            $branchLog = BranchLog::firstOrCreate(
                [
                    "branch_id" => $branch->id,
                    "log_date" => Carbon::today(),
                ],
                [
                    "created_by" => $user->id,
                    "updated_by" => $user->id,
                ],
            );

            $branchLog->update([
                "status_opening" => "waiting",
                "opening_at" => Carbon::now(),
                "opening_balance" => $lastClosingLog->closing_balance,
                "updated_by" => $user->id,
            ]);

            $branchLog->bankNotes()->detach();

            foreach ($lastClosingLog->bankNotes as $bankNote) {
                $branchLog->bankNotes()->attach($bankNote->id, [
                    "amount" => $bankNote->pivot->amount,
                    "total" => $bankNote->pivot->total,
                    "created_by" => $user->id,
                    "updated_by" => $user->id,
                ]);
            }
        });

        return back()->with(
            "success",
            "Permintaan buka cabang berhasil diajukan",
        );
    }

    public function openManual(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            "branch_id" => "required|exists:branches,id",
            "opening_balance" => "required|numeric|min:0",
        ]);

        $branch = Branch::findOrFail($validated["branch_id"]);

        if ($branch->status === "open") {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Cabang sudah dalam kondisi buka",
                ],
                400,
            );
        }

        // Get head office kas_cabang
        $headOffice = Branch::where("is_head_office", 1)->first();

        if (!$headOffice) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Kantor pusat tidak ditemukan",
                ],
                404,
            );
        }

        // Validate opening balance doesn't exceed head office kas_cabang
        if ((int) $request->opening_balance > $headOffice->kas_cabang) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Saldo kasir melebihi kas kantor pusat yang tersedia",
                ],
                400,
            );
        }

        try {
            DB::transaction(function () use ($request, $branch, $user) {
                $branchLog = BranchLog::firstOrCreate(
                    [
                        "branch_id" => $branch->id,
                        "log_date" => Carbon::today(),
                    ],
                    [
                        "created_by" => $user->id,
                        "updated_by" => $user->id,
                    ],
                );

                $branchLog->update([
                    "status_opening" => "waiting",
                    "opening_at" => Carbon::now(),
                    "opening_balance" => (int) $request->opening_balance,
                    "updated_by" => $user->id,
                ]);

                // Clear existing bank notes for manual opening
                $branchLog->bankNotes()->detach();
            });

            return response()->json([
                "status" => "success",
                "message" => "Permintaan buka cabang berhasil diajukan",
            ]);
        } catch (\Throwable $e) {
            Log::error("Open branch manual error", [
                "error" => $e->getMessage(),
            ]);

            return response()->json(
                [
                    "status" => "error",
                    "message" => "Terjadi kesalahan sistem, silakan coba lagi",
                ],
                500,
            );
        }
    }

    public function approvalIndex()
    {
        $branchLogs = BranchLog::with("branch")
            ->where("status_closing", "waiting")
            ->orderBy("log_date", "desc")
            ->get();

        return view("pages.kantor-cabang.approval", compact("branchLogs"));
    }

    public function approvalOpeningIndex()
    {
        $user = Auth::user();

        // Ambil branch user
        $userBranchId = $user->branch_id;

        // Ambil branchLogs hanya untuk cabang user yang login
        $branchLogs = BranchLog::with("branch")
            ->where("status_opening", "waiting")
            ->when($userBranchId, function ($query, $branchId) {
                $query->where("branch_id", $branchId);
            })
            ->orderBy("log_date", "desc")
            ->get();

        return view("pages.kantor-cabang.approval-buka", compact("branchLogs"));
    }

    public function approveOpening($id)
    {
        $user = Auth::user();
        $branchLog = BranchLog::with("branch")->findOrFail($id);

        if ($branchLog->status_opening !== "waiting") {
            return back()->with("error", "Status tidak valid untuk approval");
        }

        DB::transaction(function () use ($branchLog, $user) {
            // ambil HO & lock
            $headOffice = Branch::where("is_head_office", 1)
                ->lockForUpdate()
                ->first();

            if (!$headOffice) {
                throw new \Exception("Kantor pusat tidak ditemukan");
            }

            // validasi kas HO cukup
            if ($headOffice->kas_cabang < $branchLog->opening_balance) {
                throw new \DomainException(
                    "Kas kantor pusat tidak mencukupi untuk opening cabang",
                );
            }

            // approve opening
            $branchLog->update([
                "status_opening" => "approved",
                "opening_approved_by" => $user->id,
                "updated_by" => $user->id,
            ]);

            // kurangi kas HO
            $headOffice->update([
                "kas_cabang" =>
                    $headOffice->kas_cabang - $branchLog->opening_balance,
                "updated_by" => $user->id,
            ]);

            // buka cabang + isi balance kasir
            $branchLog->branch->update([
                "status" => "open",
                "balance" => $branchLog->opening_balance,
                "updated_by" => $user->id,
            ]);
        });

        return back()->with(
            "success",
            "Permintaan buka cabang berhasil disetujui",
        );
    }

    public function rejectOpening($id)
    {
        $user = Auth::user();
        $branchLog = BranchLog::findOrFail($id);

        if ($branchLog->status_opening !== "waiting") {
            return back()->with("error", "Status tidak valid untuk rejection");
        }

        $branchLog->update([
            "status_opening" => "rejected",
            "updated_by" => $user->id,
        ]);

        return back()->with(
            "success",
            "Permintaan buka cabang berhasil ditolak",
        );
    }

    public function approveClosing($id)
    {
        $user = Auth::user();
        $branchLog = BranchLog::with("branch")->findOrFail($id);

        if ($branchLog->status_closing !== "waiting") {
            return back()->with("error", "Status tidak valid untuk approval");
        }

        DB::transaction(function () use ($branchLog, $user) {
            // ambil HO & lock
            $headOffice = Branch::where("is_head_office", 1)
                ->lockForUpdate()
                ->first();

            if (!$headOffice) {
                throw new \Exception("Kantor pusat tidak ditemukan");
            }

            // update log
            $branchLog->update([
                "status_closing" => "approved",
                "closing_approved_by" => $user->id,
                "updated_by" => $user->id,
            ]);

            // tambahkan kas ke HO
            $headOffice->update([
                "kas_cabang" =>
                    $headOffice->kas_cabang + $branchLog->closing_balance,
                "updated_by" => $user->id,
            ]);

            // tutup cabang
            $branchLog->branch->update([
                "status" => "close",
                "updated_by" => $user->id,
            ]);
        });

        return back()->with(
            "success",
            "Permintaan tutup cabang berhasil disetujui",
        );
    }

    public function rejectClosing($id)
    {
        $user = Auth::user();
        $branchLog = BranchLog::findOrFail($id);

        if ($branchLog->status_closing !== "waiting") {
            return back()->with("error", "Status tidak valid untuk rejection");
        }

        if ($branchLog->closing_system_balance === null) {
            return back()->with(
                "error",
                "Data closing tidak lengkap, saldo awal tidak ditemukan",
            );
        }

        DB::transaction(function () use ($branchLog, $user) {
            $branchLog->update([
                "status_closing" => "rejected",
                "updated_by" => $user->id,
            ]);

            $branchLog->branch->update([
                "balance" => $branchLog->closing_system_balance,
                "updated_by" => $user->id,
            ]);
        });

        return back()->with(
            "success",
            "Permintaan tutup cabang berhasil ditolak",
        );
    }
}
