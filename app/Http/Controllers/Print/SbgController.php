<?php

namespace App\Http\Controllers\Print;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\PolicySbg;
use App\Models\SbgPrintAudit;
use App\Models\SbgQuotaTopup;
use App\Models\TransactionLog;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\Browsershot\Browsershot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SbgController extends Controller
{
    public function step4(Request $request, string $no_sbg)
    {
        $loan = Loan::whereIn('status', ['pending', 'aktif', 'diperpanjang'])
        ->with([
            "customer.addressKtp",
            "branch",
            "pawnItem.item.brand.category",
            "sbgAudits.printerBy",
            "sbgQuotaTopups.creator",
        ])
            ->where("no_sbg", $no_sbg)
            ->firstOrFail();

        $sbgAudits = $loan->sbgAudits
            ? $loan->sbgAudits->sortByDesc("printed_at")->values()
            : collect();

        $quotaTopups = $loan->sbgQuotaTopups
            ? $loan->sbgQuotaTopups->sortByDesc("id")->values()
            : collect();

        return view("pages.transaksi-gadai.cetak-sbg.index", [
            "loan" => $loan,
            "sbgAudits" => $sbgAudits,
            "quotaTopups" => $quotaTopups,
        ]);
    }


    private function getPolicy() {
        $perhatian = PolicySbg::firstOrCreate(['name' => 'perhatian'])->load([
            'points' => fn ($query) => $query->orderBy('id'),
        ]);
        $pengaduan = PolicySbg::firstOrCreate(['name' => 'pengaduan'])->load([
            'points' => fn ($query) => $query->orderBy('id'),
        ]);
        $perjanjian = PolicySbg::firstOrCreate(['name' => 'perjanjian'])->load([
            'points' => fn ($query) => $query->orderBy('id'),
        ]);

        return [
            'perhatian' => $perhatian,
            'pengaduan' => $pengaduan,
            'perjanjian' => $perjanjian,
        ];
    }

    public function preview(Request $request, string $no_sbg)
    {
        $loan = Loan::whereIn('status', ['aktif', 'diperpanjang'])
        ->with([
            "customer.addressKtp",
            "branch",
            "pawnItem.item.brand.category",
        ])
            ->where("no_sbg", $no_sbg)
            ->first();

        [
            "perhatian" => $perhatian,
            "pengaduan" => $pengaduan,
            "perjanjian" => $perjanjian,
        ] = $this->getPolicy();

        [$borderBase64, $logoBase64] = $this->buildAssetsBase64();

        $noSbg = $loan ? $loan->no_sbg : "SBG000123";

        $fileName = "surat-bukti-gadai-preview-" . $noSbg . ".pdf";

        return Pdf::view("pages.SBG.index", [
            "loan" => $loan,
            "border" => $borderBase64,
            "logo" => $logoBase64,
            "perhatian" => $perhatian,
            "pengaduan" => $pengaduan,
            "perjanjian" => $perjanjian,
            "sbgAuditNumber" => "( Nomer Cetak )",
            "isPreview" => true,
            "printedByName" => (string) (Auth::user()?->name ?? ""),
            "printedAt" => now(),
        ])
            ->format("A4")
            ->withBrowsershot(function (Browsershot $browsershot) {
                $browsershot
                    ->setNodeBinary(env("NODE_BINARY"))
                    ->setNpmBinary(env("NPM_BINARY"))
                    ->setContentUrl(config("app.url"))
                    ->timeout(120)
                    ->setOption("args", ["--no-sandbox"]);
            })
            ->inline($fileName);
    }

    public function print(Request $request, string $no_sbg)
    {
        return $this->renderPdfWithQuotaConsume(
            request: $request,
            noSbg: $no_sbg,
            disposition: "inline",
        );
    }

    public function download(Request $request, string $no_sbg)
    {
        return $this->renderPdfWithQuotaConsume(
            request: $request,
            noSbg: $no_sbg,
            disposition: "download",
        );
    }

    public function topupQuota(Request $request, string $no_sbg)
    {
        $user = Auth::user();
        $branchId = (int) ($user->branch_id ?? 0);

        if ($branchId <= 0) {
            throw ValidationException::withMessages([
                "branch_id" => ["Cabang user tidak ditemukan."],
            ]);
        }

        $validated = $request->validate([
            "payment_method" => ["required", "in:cash,transfer"],
            "transfer_book" => [
                "required_if:payment_method,transfer",
                "nullable",
                "image",
                "max:5120",
            ],
        ]);

        $paymentMethod = (string) $validated["payment_method"];
        $transferBookPath = null;

        try {
            DB::beginTransaction();

            $loan = Loan::query()
                ->where("no_sbg", $no_sbg)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $loan->quota_print_sbg !== 0) {
                throw ValidationException::withMessages([
                    "quota_print_sbg" => [
                        "Top-up hanya bisa dilakukan saat kuota cetak = 0.",
                    ],
                ]);
            }

            if ($paymentMethod === "transfer") {
                $transferBookPath = $request
                    ->file("transfer_book")
                    ->store("sbg-topup-proofs", "public");
            }

            $topup = SbgQuotaTopup::create([
                "loan_id" => $loan->id,
                "branch_id" => $branchId,
                "payment_method" => $paymentMethod,
                "status" => "paid",
                "amount" => 10000,
                "quota_added" => 1,
                "transfer_book" => $transferBookPath,
                "proof_path" => $transferBookPath,
                "ip_address" => $request->ip(),
                "user_agent" => $request->userAgent()
                    ? mb_substr((string) $request->userAgent(), 0, 512)
                    : null,
                "confirmed_at" => now(),
                "confirmed_by" =>
                    (int) $user->id,
            ]);

            TransactionLog::create([
                "transaction_id" => $loan->transactions()->latest()->first()->id ?? null,
                "branch_id" => $branchId,
                "type" => "income",
                "amount_cetak_sbg" => 10000,
            ]);

            $loan->quota_print_sbg = (int) $loan->quota_print_sbg + 1;
            $loan->save();

            $receiptBranch = Branch::incrementGadaiPaymentReceipt(
                $paymentMethod,
                $branchId,
                10000,
            );

            if ($paymentMethod === "cash") {
                Log::info("Top-up kuota SBG cash berhasil.", [
                    "no_sbg" => $no_sbg,
                    "loan_id" => $loan->id,
                    "topup_id" => $topup->id,
                    "branch_id" => $branchId,
                    "user_id" => (int) $user->id,
                    "amount" => 10000,
                    "quota_added" => 1,
                    "branch_balance_after" => (int) $receiptBranch->balance,
                    "loan_quota_after" => (int) $loan->quota_print_sbg,
                ]);
            } else {
                Log::info("Top-up kuota SBG transfer berhasil.", [
                    "no_sbg" => $no_sbg,
                    "loan_id" => $loan->id,
                    "topup_id" => $topup->id,
                    "branch_id" => $branchId,
                    "user_id" => (int) $user->id,
                    "amount" => 10000,
                    "quota_added" => 1,
                    "transfer_book" => $transferBookPath,
                    "head_office_branch_id" => $receiptBranch->id,
                    "head_office_kas_cabang_after" => (int) $receiptBranch->kas_cabang,
                    "loan_quota_after" => (int) $loan->quota_print_sbg,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (is_string($transferBookPath) && $transferBookPath !== "") {
                try {
                    Storage::disk("public")->delete($transferBookPath);
                } catch (\Throwable $deleteException) {
                }
            }

            throw $e;
        }

        return redirect()
            ->route("transaksi.sbg.step4", ["no_sbg" => $no_sbg])
            ->with(
                "success",
                $paymentMethod === "cash"
                    ? "Top-up kuota berhasil. Kuota bertambah 1."
                    : "Top-up transfer berhasil. Kuota bertambah 1.",
            );
    }


    private function renderPdfWithQuotaConsume(
        Request $request,
        string $noSbg,
        string $disposition,
    ) {
        $loan = null;

        try {
            DB::beginTransaction();

            $loan = Loan::query()
                ->with([
                    "customer.addressKtp",
                    "branch",
                    "pawnItem.item.brand.category",
                ])
                ->whereIn("status", ["aktif", "diperpanjang"])
                ->where("no_sbg", $noSbg)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $loan->quota_print_sbg <= 0) {
                DB::rollBack();

                if ($request->expectsJson()) {
                    return response()->json(
                        [
                            "message" =>
                                "Kuota cetak SBG sudah habis. Silakan hubungi admin untuk penambahan kuota.",
                        ],
                        400,
                    );
                }

                return response()
                    ->view(
                        "pages.transaksi-gadai.cetak-sbg.error",
                        [
                            "title" => "Kuota Cetak SBG Habis",
                            "message" =>
                                "Kuota cetak SBG sudah habis. Silakan hubungi admin untuk penambahan kuota.",
                            "backUrl" => route("transaksi.sbg.step4", [
                                "no_sbg" => $noSbg,
                            ]),
                        ],
                        400,
                    )
                    ->header("Cache-Control", "no-store");
            }

            $sbgAudit = SbgPrintAudit::create([
                "loan_id" => $loan->id,
                "ip_address" => $request->ip(),
                "user_agent" => $request->userAgent()
                    ? mb_substr((string) $request->userAgent(), 0, 512)
                    : null,
            ]);

            $loan->quota_print_sbg = (int) $loan->quota_print_sbg - 1;
            $loan->save();

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::error("Gagal memproses cetak SBG.", [
                "no_sbg" => $noSbg,
                "user_id" => (int) (Auth::id() ?? 0),
                "exception" => $e,
            ]);

            if ($request->expectsJson()) {
                return response()->json(
                    [
                        "message" =>
                            "Terjadi kesalahan saat memproses cetak SBG.",
                    ],
                    500,
                );
            }

            return response()
                ->view(
                    "pages.transaksi-gadai.cetak-sbg.error",
                    [
                        "title" => "Gagal Mencetak SBG",
                        "message" =>
                            "Terjadi kesalahan saat memproses cetak SBG. Silakan coba lagi.",
                        "backUrl" => route("transaksi.sbg.step4", [
                            "no_sbg" => $noSbg,
                        ]),
                    ],
                    500,
                )
                ->header("Cache-Control", "no-store");
        }

        if (!$loan) {
            abort(404);
        }

        [$borderBase64, $logoBase64] = $this->buildAssetsBase64();

        $fileName = "surat-bukti-gadai-" . $loan->no_sbg . ".pdf";

        [
            "perhatian" => $perhatian,
            "pengaduan" => $pengaduan,
            "perjanjian" => $perjanjian,
        ] = $this->getPolicy();

        $builder = Pdf::view("pages.SBG.index", [
            "loan" => $loan,
            "border" => $borderBase64,
            "logo" => $logoBase64,
            "sbgAuditNumber" => $sbgAudit->number,
            "isPreview" => false,
            "printedByName" => (string) (Auth::user()?->name ?? ""),
            "printedAt" => now(),
            "perhatian" => $perhatian,
            "pengaduan" => $pengaduan,
            "perjanjian" => $perjanjian,
        ])
            ->format("A4")
            ->withBrowsershot(function (Browsershot $browsershot) {
                $browsershot
                    ->setNodeBinary(env("NODE_BINARY"))
                    ->setNpmBinary(env("NPM_BINARY"))
                    ->setContentUrl(config("app.url"))
                    ->timeout(120)
                    ->setOption("args", ["--no-sandbox"]);
            });

        return $disposition === "inline"
            ? $builder->inline($fileName)
            : $builder->download($fileName);
    }

    private function buildAssetsBase64(): array
    {
        $borderPath = public_path("assets/images/border.png");
        $logoPath = public_path("assets/images/logo/gapala-logo.png");

        $borderBase64 =
            "data:image/png;base64," .
            base64_encode(file_get_contents($borderPath));
        $logoBase64 =
            "data:image/png;base64," .
            base64_encode(file_get_contents($logoPath));

        return [$borderBase64, $logoBase64];
    }
}
