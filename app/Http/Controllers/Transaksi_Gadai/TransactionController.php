<?php

namespace App\Http\Controllers\Transaksi_Gadai;

use App\Events\TransactionApprovalRequested;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Branch;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerJob;
use App\Models\GoldItem;
use App\Models\Grade;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\PawnItem;
use App\Models\PawnItemImage;
use App\Models\PriceGold;
use App\Models\Province;
use App\Models\Subdistrict;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\TransactionApprovalAction;
use App\Models\TransactionLog;
use App\Models\TransactionPrintAudit;
use App\Models\VehicleItem;
use App\Models\Village;
use App\Services\FormulaService;
use App\Services\TransactionApprovalService;
use App\Support\NasabahInputValidator;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function create(Request $request)
    {
        $selectedCustomer = null;
        $revisionLoan = null;

        if ($request->filled('customer_id')) {
            $validated = $request->validate([
                'customer_id' => ['integer'],
            ]);

            $selectedCustomer = Customer::findOrFail($validated['customer_id']);
        }

        if ($request->filled('sbg') && $request->boolean('revision')) {
            $validated = $request->validate([
                'sbg' => ['required', 'string', 'max:255'],
                'customer_id' => ['required', 'integer', 'exists:customers,id'],
            ]);

            $revisionLoan = Loan::query()
                ->where('no_sbg', $validated['sbg'])
                ->where('customer_id', (int) $validated['customer_id'])
                ->with([
                    'customer.addressKtp.province',
                    'customer.addressKtp.city',
                    'customer.addressKtp.subdistrict',
                    'customer.addressKtp.village',
                    'customer.addressDomisili.province',
                    'customer.addressDomisili.city',
                    'customer.addressDomisili.subdistrict',
                    'customer.addressDomisili.village',
                    'pawnItem.grade',
                    'pawnItem.images',
                    'pawnItem.item.brand.category',
                    'pawnItem.goldItem.category',
                    'pawnItem.vehicleItem.category',
                    'transactions.approval',
                    'latestRejectedApproval',
                ])
                ->firstOrFail();

            $selectedCustomer = $revisionLoan->customer;

            if ($revisionLoan->status !== 'ditolak') {
                return redirect()
                    ->route('customer.show', ['customer' => $selectedCustomer->id])
                    ->with('error', 'Revisi hanya dapat dilakukan untuk pinjaman yang ditolak.');
            }

            if ($selectedCustomer->approval_status !== 'approved') {
                return redirect()
                    ->route('customer.show', ['customer' => $selectedCustomer->id])
                    ->with('error', 'Revisi hanya dapat dilakukan untuk customer aktif.');
            }
        }
        $user = Auth::user();

        $branch = Branch::where('id', $user->branch_id)->first();

        if (! $branch) {
            return abort(403);
        } elseif ($branch->status !== 'open') {
            if ($selectedCustomer) {
                return redirect()->route('customer.show', $selectedCustomer)->with('error', 'Branch is closed!');
            }

            return redirect()->route('customer.index')->with('error', 'Branch is closed!');
        }

        if ($revisionLoan) {
            session([
                'transaksi_gadai.step1' => $this->buildStep1PayloadFromCustomer($revisionLoan->customer),
                'transaksi_gadai.step2' => $this->buildStep2PayloadFromLoan($revisionLoan),
                'transaksi_gadai.revision' => [
                    'loan_id' => (int) $revisionLoan->id,
                    'no_sbg' => (string) $revisionLoan->no_sbg,
                    'rejection_reason' => $revisionLoan->latestRejectedApproval?->rejection_reason
                        ?: $revisionLoan->latestRejectedApproval?->notes,
                ],
            ]);
        } else {
            session()->forget([
                'transaksi_gadai.step2',
                'transaksi_gadai.review',
                'transaksi_gadai.revision',
            ]);
        }

        return view('pages.transaksi-gadai.input-data-transaksi.index', [
            'customer' => $selectedCustomer,
            'revisionLoan' => $revisionLoan,
            'revisionReason' => $revisionLoan
                ? ($revisionLoan->latestRejectedApproval?->rejection_reason
                    ?: $revisionLoan->latestRejectedApproval?->notes)
                : null,
        ]);
    }

    public function show(Request $request, string $sbg)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer'],
        ]);

        $loan = Loan::query()
            ->where('no_sbg', $sbg)
            ->with([
                'transactions.branch',
                'branch',
                'creator',
                'customer.kualitas',
                'pawnItem.images',
                'pawnItem.item.brand.category',
                'pawnItem.goldItem.category',
                'pawnItem.vehicleItem.category',
                'creator',
            ])
            ->firstOrFail();

        $canProcessLoan = (int) $loan->branch_id === (int) auth()->user()->branch_id;

        if (
            isset($validated['customer_id']) &&
            (int) $validated['customer_id'] !== (int) $loan->customer_id
        ) {
            abort(403);
        }

        $transactionSummary = [
            'principal' => (int) ($loan->principal_remaining ?? 0),
            'penalty' => (int) ($loan->penalty_amount ?? 0),
            'interest' => (int) ($loan->interest_amount ?? 0),
            'total' => (int) ($loan->total_amount ?? 0),
        ];

        $loanPayments = $loan ? $loan->loanPayments()->get() : collect();

        $paymentSummary = [
            'total_paid' => (int) $loanPayments->sum('amount'),
            'principal_paid' => (int) $loanPayments->sum('principal_paid'),
            'interest_paid' => (int) $loanPayments->sum('interest_paid'),
            'admin_paid' => (int) $loanPayments->sum('admin_fee_paid'),
            'penalty_paid' => (int) $loanPayments->sum('penalty_paid'),
        ];

        $simulationSchedule = [];

        if ($loan->tipe_perhitungan_bunga === 'frekuensi') {
            $principal = (int) ($loan->total_pinjaman ?? 0);
            $tenorDays = (int) ($loan->loan_period_days ?? 0);
            $frequencyDays = (int) ($loan->frequency_period_days ?? 0);
            $interestRate = (float) ($loan->rate_loan_interest ?? 0);

            $startDate = Carbon::parse($loan->created_at);

            $selisihHari = $tenorDays % $frequencyDays;

            $periodCount = (int) floor($tenorDays / $frequencyDays);

            $interestAmount = $loan['rate_frequency_interest']
                ? (int) round(
                    $loan->total_pinjaman *
                        ($loan->rate_frequency_interest / 100),
                )
                : 0;
            for ($i = 1; $i <= $periodCount; $i++) {
                $dueDate = $startDate->copy()->addDays($frequencyDays);

                $simulationSchedule[] = [
                    'period' => $i,
                    'bunga_frekuensi' => $loan->rate_frequency_interest ?? 0,
                    'period_days' => $frequencyDays,
                    'rate_loan_interest' => $interestRate,
                    'principal' => $principal,
                    'interest' => $interestAmount,
                    'total_interest' => $interestAmount * $i,
                    'repayment' => $principal + $interestAmount,
                    'start_date' => $startDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'is_past_start' => Carbon::today()->gt($startDate),
                ];

                $principal = $principal + $interestAmount;
                $startDate = $dueDate;
            }

            if ($selisihHari > 0) {
                $dueDate = $startDate->copy()->addDays($selisihHari);

                $simulationSchedule[] = [
                    'period' => $periodCount + 1,
                    'bunga_frekuensi' => $loan->rate_frequency_interest ?? 0,
                    'period_days' => $selisihHari,
                    'rate_loan_interest' => $interestRate,
                    'principal' => $principal,
                    'total_interest' => $interestAmount * ($periodCount + 1),
                    'interest' => $interestAmount,
                    'repayment' => $principal + $interestAmount,
                    'start_date' => $startDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'is_past_start' => Carbon::today()->gt($startDate),
                ];
            }
        }

        $pawnItem = $loan?->pawnItem;
        $item = $pawnItem?->item;
        $goldItem = $pawnItem?->goldItem;
        $vehicleItem = $pawnItem?->vehicleItem;

        $brandName = $item?->brand?->name ? ucwords($item->brand->name) : null;
        $vehicleBrandName = $vehicleItem?->brand ? ucwords($vehicleItem->brand) : null;

        $collateralName = $item
            ? trim(($brandName ? $brandName.' ' : '').$item->name)
            : ($goldItem
                ? $goldItem->name
                : ($vehicleItem
                    ? trim(($vehicleBrandName ? $vehicleBrandName.' ' : '').$vehicleItem->name)
                    : '-'));

        // Determine collateral category and prepare specific details
        $collateralCategory = 'unknown';
        $collateralDetails = null;

        if ($goldItem) {
            // Kategori Emas
            $weightGram = (float) (($pawnItem?->weight ?? 0) / 100);
            $rawCaratType = (string) ($pawnItem?->carat_type ?? '');
            $normalizedCaratType = str_replace(',', '.', $rawCaratType);
            $caratValue = (float) preg_replace('/[^0-9.]/', '', $normalizedCaratType);

            $goldPricePerGram = (int) ($pawnItem?->gold_price_per_gram ?? 0);

            $formulaBaseEstimate =
                $caratValue > 0 && $weightGram > 0 && $goldPricePerGram > 0
                    ? (int) round(($caratValue / 24) * $weightGram * $goldPricePerGram)
                    : 0;

            $collateralCategory = 'emas';
            $collateralDetails = [
                'name' => $goldItem->name ?? '-',
                'category' => $goldItem->category?->name ?? '-',
                'weight' => $pawnItem?->weight
                    ? number_format($pawnItem->weight / 100, 2, ',', '.').' gram'
                    : '-',
                'serial_number' => $pawnItem?->serial_number ?? '-',
                'weight_gram' => $weightGram,
                'carat_type' => $pawnItem?->carat_type ?? '-',
                'carat_value' => $caratValue,
                'gold_price_per_gram' => $goldPricePerGram,
                'formula_base_estimate' => $formulaBaseEstimate,
                'market_price_total' => (int) ($pawnItem?->price ?? 0),
                'nilai_taksiran' => (int) ($pawnItem?->nilai_taksiran ?? 0),
                'price' => (int) ($pawnItem?->price ?? 0),
                'description' => $pawnItem?->description ?? '-',
            ];
        } elseif ($item) {
            // Kategori Barang
            $collateralCategory = 'barang';
            $collateralDetails = [
                'name' => $item->name ?? '-',
                'category' => $item->brand?->category?->name ?? '-',
                'brand' => $item->brand?->name
                    ? ucwords($item->brand->name)
                    : '-',
                'serial_number' => $pawnItem?->serial_number ?? '-',
                'specification' => $item->specification ?? '-',
                'price' => (int) ($item->price ?? 0),
                'grade' => $pawnItem?->grade?->name ?? '-',
                'nilai_taksiran' => (int) ($pawnItem?->nilai_taksiran ?? 0),
                'description' => $pawnItem?->description ?? '-',
            ];
        } elseif ($vehicleItem) {
            $collateralCategory = 'kendaraan';
            $collateralDetails = [
                'name' => $vehicleItem->name ?? '-',
                'category' => $vehicleItem->category?->name ?? '-',
                'brand' => $vehicleItem->brand
                    ? ucwords($vehicleItem->brand)
                    : '-',
                'serial_number' => $pawnItem?->serial_number ?? '-',
                'price' => (int) ($vehicleItem->price ?? 0),
                'grade' => '-',
                'nilai_taksiran' => (int) ($pawnItem?->nilai_taksiran ?? 0),
                'description' => $pawnItem?->description ?? '-',
            ];
        }

        // Prepare pawn item images
        $pawnItemImages = $pawnItem?->images ?? collect();

        $transactions = Transaction::query()
            ->where('loan_id', $loan?->id)
            ->with('branch')
            ->orderBy('created_at')
            ->get()
            ->values();

        // Prepare transaction history with branch info and type distinction
        $transactionHistory = $transactions
            ->map(function ($trx) {
                $typeLabel = match ($trx->type) {
                    'pinjaman' => 'Pinjaman Baru',
                    'perpanjangan' => 'Perpanjangan',
                    default => ucfirst($trx->type ?? '-'),
                };

                return [
                    'id' => $trx->id,
                    'loan_id' => $trx->loan_id,
                    'number' => $trx->number ?? '-',
                    'type' => $trx->type ?? '-',
                    'type_label' => $typeLabel,
                    'invoice_date' => $trx->invoice_date?->format('d/m/Y') ?? '-',
                    'status_pinjaman' => $trx->status_pinjaman ?? '-',
                    'amount_topup' => (int) ($trx->amount_topup ?? 0),
                    'amount_denda' => (int) ($trx->amount_denda ?? 0),
                    'amount_admin' => (int) ($trx->amount_admin ?? 0),
                    'admin_payment_type_label' => $trx->adminPaymentTypeLabel(),
                    'disbursement_method' => $trx->disbursement_method,
                    'disbursement_method_label' => $trx->disbursementMethodLabel(),
                    'transfer_account_name' => $trx->transfer_account_name,
                    'transfer_account_number' => $trx->transfer_account_number,
                    'transfer_bank_name' => $trx->transfer_bank_name,
                    'amount_interest' => (int) ($trx->amount_interest ?? 0),
                    'amount_pinjaman' => (int) ($trx->amount_pinjaman ?? 0),
                    'rate_interest' => (float) ($trx->rate_interest ?? 0),
                    'total_pelunasan' => (int) ($trx->total_pelunasan ?? 0),
                    'total_bayar' => (int) ($trx->total_bayar ?? 0),
                    'branch_name' => $trx->branch?->name ?? '-',
                    'amount_setor' => (int) ($trx->amount_setor ?? 0),
                    'created_at' => $trx->created_at?->format('d/m/Y H:i') ?? '-',
                ];
            })
            ->all();

        $interestSummary = [
            'principal' => $loan->total_pinjaman ?? 0,
            'total_principal' => $transactions->sum('principal_amount'),
            'total_interest' => $transactions->sum('interest_amount'),
            'total_repayment' => $transactions->sum('total_amount'),
        ];

        // Prepare loan extension details
        $loanExtendDetails = null;
        if ($loan->loanExtends && $loan->loanExtends->count() > 0) {
            $loanExtendDetails = $loan->loanExtends
                ->map(function ($extend) {
                    return [
                        'id' => $extend->id,
                        'date' => $extend->created_at?->format('d/m/Y H:i') ?? '-',
                        'extend_period_days' => (int) ($extend->extend_period_days ?? 0),
                        'current_rate' => (float) ($extend->current_rate ?? 0),
                        'additional_rate' => (float) ($extend->additional_rate ?? 0),
                        'total_rate' => (float) ($extend->total_rate ?? 0),
                        'current_amount' => (int) ($extend->current_amount ?? 0),
                        'additional_amount' => (int) ($extend->additional_amount ?? 0),
                        'total_amount' => (int) ($extend->total_amount ?? 0),
                    ];
                })
                ->all();
        }

        $loanPayments = LoanPayment::query()
            ->where('loan_id', $loan?->id)
            ->orderBy('payment_date')
            ->get();

        $dueBadge = null;
        if ($loan?->jatuh_tempo) {
            $daysUntilDue = Carbon::today()->diffInDays(
                Carbon::parse($loan->jatuh_tempo),
                false,
            );
            if ($daysUntilDue < 0) {
                $dueBadge = ['color' => 'danger', 'label' => 'Terlambat'];
            } elseif ($daysUntilDue <= 3) {
                $dueBadge = [
                    'color' => 'warning',
                    'label' => 'Mendekati Jatuh Tempo',
                ];
            }
        }

        $goldPriceInfo = $goldItem ? $loan->goldPriceInfo() : null;

        return view('pages.transaksi-gadai.detail', [
            'loan' => $loan,
            'canProcessLoan' => $canProcessLoan,
            'collateralName' => $collateralName,
            'dueBadge' => $dueBadge,
            'interestSummary' => $interestSummary,
            'loanPayments' => $loanPayments,
            'transactionSummary' => $transactionSummary,
            'paymentSummary' => $paymentSummary,
            'simulationSchedule' => $simulationSchedule,
            'collateralCategory' => $collateralCategory,
            'collateralDetails' => $collateralDetails,
            'pawnItemImages' => $pawnItemImages,
            'transactionHistory' => $transactionHistory,
            'loanExtendDetails' => $loanExtendDetails,
            'goldPriceInfo' => $goldPriceInfo,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (isset($payload['payload']) && is_array($payload['payload'])) {
            $payload = $payload['payload'];
        } elseif (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        $validated = validator($payload, [
            'client_request_id' => ['required', 'uuid'],
            'revision_sbg' => ['nullable', 'string', 'max:255'],
            'step1' => ['required', 'array'],
            'step2' => ['required_without:step3', 'array'],
            'step3' => ['required_without:step2', 'array'],
        ])->validate();

        $clientRequestId = (string) $validated['client_request_id'];
        $revisionSbg = (string) ($validated['revision_sbg'] ?? '');
        $step1 = $validated['step1'];
        $step3 = $validated['step3'] ?? $validated['step2'];

        $step1 = $this->sanitizeStep1($step1);

        try {
            $this->validateStep1($step1);
            if ($revisionSbg === '') {
                $this->validateStep3($step3);
            }
        } catch (ValidationException $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ],
                422,
            );
        }

        $user = Auth::user();
        $branchId = (int) ($user->branch_id ?? 0);

        if ($revisionSbg !== '') {
            return $this->updateRejectedLoanRevision(
                $revisionSbg,
                $clientRequestId,
                $step1,
                $step3,
                $request,
            );
        }

        $existing = Transaction::query()
            ->with(['loan', 'approval'])
            ->where('client_request_id', $clientRequestId)
            ->where('created_by', (int) $user->id)
            ->first();

        if ($existing && $existing->loan) {
            Log::info('Idempotent transaksi gadai: request diulang.', [
                'client_request_id' => $clientRequestId,
                'transaction_id' => $existing->id,
                'transaction_number' => $existing->number,
                'loan_id' => $existing->loan_id,
                'no_sbg' => $existing->loan->no_sbg,
                'user_id' => (int) $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi sudah diproses sebelumnya.',
                'transaction_number' => $existing->number,
                'customer_id' => $existing->customer_id,
                'no_sbg' => $existing->loan->no_sbg,
                'redirect_url' => $existing->pinjamanApproval?->status === TransactionApproval::STATUS_PENDING
                    ? route('customer.show', ['customer' => $existing->customer_id])
                    : route('transaksi.sbg.step4', [
                        'no_sbg' => $existing->loan->no_sbg,
                    ]),
                'approval' => $existing->pinjamanApproval
                    ? [
                        'id' => (int) $existing->pinjamanApproval->id,
                        'status' => (string) $existing->pinjamanApproval->status,
                    ]
                    : null,
            ]);
        }

        if ($branchId <= 0) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Cabang user tidak ditemukan.',
                    'errors' => ['branch_id' => ['Cabang wajib terdaftar.']],
                ],
                422,
            );
        }

        $tempLocalPathsToDelete = [];
        $tempPublicPathsToDelete = [];
        $finalPublicPathsToDeleteOnRollback = [];
        $committed = false;
        $branchBalanceLogContext = null;

        try {
            DB::beginTransaction();

            $category = Category::query()->findOrFail($step3['category_id']);
            $pawnSchemeCode = $this->normalizePawnSchemeCode($step3, $category);

            $vehicleItem = null;

            if ((bool) $category->is_vehicle) {
                $vehicleBrand = trim((string) ($step3['vehicle_brand'] ?? ''));
                $vehicleName = trim((string) ($step3['vehicle_name'] ?? ''));
                $vehiclePrice = (float) ($step3['vehicle_price'] ?? 0);

                if ($vehicleBrand === '') {
                    throw ValidationException::withMessages([
                        'step3.vehicle_brand' => ['Brand kendaraan wajib diisi.'],
                    ]);
                }

                if ($vehicleName === '') {
                    throw ValidationException::withMessages([
                        'step3.vehicle_name' => ['Nama kendaraan wajib diisi.'],
                    ]);
                }

                if ($vehiclePrice <= 0) {
                    throw ValidationException::withMessages([
                        'step3.vehicle_price' => ['Harga kendaraan wajib lebih dari 0.'],
                    ]);
                }

                $vehicleItem = VehicleItem::create([
                    'brand' => $vehicleBrand,
                    'name' => $vehicleName,
                    'price' => (int) round($vehiclePrice),
                    'category_id' => (int) $category->id,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $nilaiTaksiran = ($category->patok_taksiran_max_percentage / 100) * $vehiclePrice;
                $maksimalPinjaman = $nilaiTaksiran * ($category->plafon_pinjaman_max_percentage / 100);
                $maksimalPinjaman = (int) round($maksimalPinjaman);

                $collateral = [
                    'grade_id' => null,
                    'gold_item_id' => null,
                    'item_id' => null,
                    'vehicle_item_id' => $vehicleItem->id,
                    'weight_stored' => null,
                    'carat_type' => null,
                    'harga_barang' => (int) round($vehiclePrice),
                    'harga_emas' => null,
                    'hps' => (int) round($vehiclePrice),
                    'grade_percentage' => 0,
                    'grade_amount' => 0,
                    'nilai_taksiran' => $nilaiTaksiran,
                    'maksimal_pinjaman' => $maksimalPinjaman,
                    'jumlah_pinjaman' => (float) ($step3['loan_amount_raw'] ?? 0),
                    'description' => $step3['description'] ?? null,
                ];
            } else {
                $collateral = $this->computeCollateralAndLoanFigures($step3, $category);
                $collateral['vehicle_item_id'] = null;
            }

            $loanDate = $this->parseDateFlexible(
                $step3['loan_date_raw'] ?? ($step3['tanggal_kredit'] ?? null),
            );
            $dueDate = $this->parseDateFlexible(
                $step3['due_date_raw'] ??
                    ($step3['tanggal_jatuh_tempo'] ?? null),
            );

            if (! $loanDate || ! $dueDate) {
                throw ValidationException::withMessages([
                    'step3.loan_date_raw' => ['Tanggal kredit tidak valid.'],
                    'step3.due_date_raw' => [
                        'Tanggal jatuh tempo tidak valid.',
                    ],
                ]);
            }

            $tanggalLelang = (clone $dueDate)->addDays(14);

            $customer = $this->firstOrCreateCustomerByNik(
                $step1,
                $tempLocalPathsToDelete,
                $tempPublicPathsToDelete,
                $finalPublicPathsToDeleteOnRollback,
            );

            // $collateral = $this->computeCollateralAndLoanFigures(
            //     $step3,
            //     $category,
            // );

            if ($collateral['maksimal_pinjaman'] <= 0) {
                throw ValidationException::withMessages([
                    'step3.maksimal_pinjaman' => [
                        'Maksimal pinjaman tidak valid.',
                    ],
                ]);
            }

            if ($collateral['jumlah_pinjaman'] <= 0) {
                throw ValidationException::withMessages([
                    'step3.jumlah_pinjaman' => [
                        'Jumlah pinjaman wajib lebih dari nol.',
                    ],
                ]);
            }

            if (
                $collateral['jumlah_pinjaman'] >
                $collateral['maksimal_pinjaman']
            ) {
                throw ValidationException::withMessages([
                    'step3.jumlah_pinjaman' => [
                        'Jumlah pinjaman melebihi maksimal pinjaman.',
                    ],
                ]);
            }

            if (! Branch::query()->whereKey($branchId)->exists()) {
                throw ValidationException::withMessages([
                    'branch_id' => ['Cabang user tidak ditemukan.'],
                ]);
            }

            $loanAmountInt = (int) round(
                (float) $collateral['jumlah_pinjaman'],
            );
            $disbursementMethod = Loan::normalizeDisbursementMethod($step3['disbursement_method'] ?? null);
            $transferPayload = $this->disbursementTransferPayload($step3, $disbursementMethod);
            $fundingBranch = $this->lockDisbursementFundingBranch($disbursementMethod, $branchId);

            $interest = $this->computeInterest(
                $step3,
                $collateral['jumlah_pinjaman'],
            );
            $adminAmount = max(0, (float) ($step3['biaya_admin'] ?? 0));
            $adminPaymentType = Loan::normalizeAdminPaymentType($step3['admin_payment_type'] ?? null);

            $serialNumber = $this->normalizeSerialNumber(
                $step3['serial_number'] ?? null,
            );

            $pawnItem = PawnItem::create([
                'grade_id' => $collateral['grade_id'],
                'branch_id' => $branchId,
                'gold_item_id' => $collateral['gold_item_id'],
                'item_id' => $collateral['item_id'],
                'vehicle_item_id' => $collateral['vehicle_item_id'] ?? null,
                'weight' => $collateral['weight_stored'],
                'serial_number' => $serialNumber,
                'carat_type' => $collateral['carat_type'],
                'price' => (bool) $category->is_vehicle
                    ? (int) $collateral['harga_barang']
                    : ($collateral['item_id']
                        ? $collateral['harga_barang']
                        : $collateral['harga_emas']),
                'hps' => (int) $collateral['hps'],
                'grade_percentage' => $collateral['grade_percentage'] ?? 0,
                'amount_grade' => (int) $collateral['grade_amount'] ?? 0,
                'nilai_taksiran' => (int) $collateral['nilai_taksiran'],
                'plafon_pinjaman' => (int) $collateral['maksimal_pinjaman'],
                'patok_taksiran_percentage' => $category['patok_taksiran_max_percentage'],
                'plafon_pinjaman_percentage' => $category['plafon_pinjaman_max_percentage'],
                'description' => $collateral['description'],
                'status' => 'disimpan',
            ]);

            $finalPhotoPaths = $this->finalizeCollateralPhotos(
                $step3['foto_barang'] ?? [],
                $pawnItem->id,
                $tempPublicPathsToDelete,
                $finalPublicPathsToDeleteOnRollback,
                $tempLocalPathsToDelete,
            );

            foreach ($finalPhotoPaths as $imagePath) {
                PawnItemImage::create([
                    'pawn_item_id' => $pawnItem->id,
                    'image' => $imagePath,
                ]);
            }

            $loan = Loan::create([
                'tanggal_pinjaman' => $loanDate->toDateString(),
                'jatuh_tempo' => $dueDate->toDateString(),
                'tanggal_lelang' => $tanggalLelang->toDateString(),
                'customer_id' => $customer->id,
                'branch_id' => $branchId,
                'pawn_item_id' => $pawnItem->id,
                'is_nego' => filter_var(
                    $step3['is_nego'] ?? false,
                    FILTER_VALIDATE_BOOLEAN,
                ),
                'rate_loan_interest' => $interest['interest_type'] === 'tenor'
                        ? $interest['total_rate']
                        : $interest['rate_frequency_interest'],
                'rate_frequency_interest' => $interest['rate_frequency_interest'],
                'loan_period_days' => $interest['loan_period_days'],
                'frequency_period_days' => $interest['frequency_period_days'],
                'total_pinjaman' => (int) round($collateral['jumlah_pinjaman']),
                'tipe_perhitungan_bunga' => $interest['interest_type'],
                'nilai_taksiran' => (int) round($collateral['nilai_taksiran']),
                'hps' => (int) round($collateral['hps']),
                'is_cash' => $disbursementMethod === Loan::DISBURSEMENT_METHOD_CASH,
                'disbursement_method' => $disbursementMethod,
                'transfer_account_name' => $transferPayload['transfer_account_name'],
                'transfer_account_number' => $transferPayload['transfer_account_number'],
                'transfer_bank_name' => $transferPayload['transfer_bank_name'],
                'patok_taksiran_percentage' => (float) $category->patok_taksiran_max_percentage,
                'plafon_pinjaman_percentage' => (float) $category->plafon_pinjaman_max_percentage,
                'biaya_admin' => $adminAmount,
                'admin_payment_type' => $adminPaymentType,
                'biaya_asuransi_percentage' => (float) $category->biaya_asuransi_percentage,
                'denda_keterlambatan_percentage' => (float) $category->denda_keterlambatan_percentage,
                'denda_keterlambatan_perpanjangan_percentage' => (float) $category->denda_keterlambatan_perpanjangan_percentage,
                'biaya_lelang_percentage' => (float) $category->biaya_lelang_percentage,
                'biaya_titip_percentage' => (float) $category->biaya_titip_percentage,
            ]);

            $transaction = Transaction::create([
                'branch_id' => $branchId,
                'customer_id' => $customer->id,
                'loan_id' => $loan->id,
                'invoice_date' => $loanDate->toDateString(),
                'type' => 'pinjaman',
                'status_pinjaman' => 'pending',
                'client_request_id' => $clientRequestId,
                'rate_interest' => $interest['interest_type'] === 'tenor'
                        ? $interest['total_rate']
                        : $interest['rate_frequency_interest'],
                'amount_admin' => (int) round($adminAmount),
                'admin_payment_type' => $adminPaymentType,
                'disbursement_method' => $disbursementMethod,
                'transfer_account_name' => $transferPayload['transfer_account_name'],
                'transfer_account_number' => $transferPayload['transfer_account_number'],
                'transfer_bank_name' => $transferPayload['transfer_bank_name'],
                'amount_pinjaman' => (int) round(
                    $collateral['jumlah_pinjaman'],
                ),
                'pawn_scheme_code' => $pawnSchemeCode,
            ]);

            TransactionLog::create([
                'transaction_id' => $transaction->id,
                'branch_id' => $branchId,
                'type' => 'expense',
                'amount_pinjaman' => (int) round($collateral['jumlah_pinjaman']),
            ]);

            $fundingLogContext = $this->deductDisbursementFunding(
                $fundingBranch,
                $disbursementMethod,
                $loanAmountInt,
            );

            $approvalService = new TransactionApprovalService;
            $approval = $approvalService->createForNewLoan(
                $transaction,
                $loan,
                $customer,
                $user,
            );

            if ($approval->status === 'pending') {
                DB::afterCommit(function () use ($approval) {
                    event(
                        new TransactionApprovalRequested((int) $approval->id),
                    );
                });
            }

            $branchBalanceLogContext = [
                'branch_id' => $branchId,
                'disbursement_method' => $disbursementMethod,
                'transaction_id' => $transaction->id,
                'transaction_number' => $transaction->number,
                'loan_id' => $loan->id,
                'user_id' => $user->id,
            ] + $fundingLogContext;

            DB::commit();
            $committed = true;

            $redirectUrl = $approval->status === TransactionApproval::STATUS_PENDING
                ? route('customer.show', ['customer' => $customer->id])
                : route('transaksi.sbg.step4', [
                    'no_sbg' => (string) $loan->no_sbg,
                ]);

            $result = [
                'transaction_number' => $transaction->number,
                'customer_id' => $customer->id,
                'no_sbg' => (string) $loan->no_sbg,
                'redirect_url' => $redirectUrl,
                'approval' => [
                    'id' => (int) $approval->id,
                    'status' => (string) $approval->status,
                ],
            ];
        } catch (QueryException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            $duplicateClientRequestId =
                str_contains((string) $e->getMessage(), 'client_request_id') ||
                str_contains(
                    (string) $e->getMessage(),
                    'transactions_client_request_id_unique',
                );

            if ($duplicateClientRequestId) {
                $existing = Transaction::query()
                    ->with(['loan', 'approval'])
                    ->where('client_request_id', $clientRequestId)
                    ->where('created_by', (int) $user->id)
                    ->first();

                if ($existing && $existing->loan) {
                    Log::info(
                        'Idempotent transaksi gadai: insert dibatalkan karena duplikasi client_request_id.',
                        [
                            'client_request_id' => $clientRequestId,
                            'transaction_id' => $existing->id,
                            'transaction_number' => $existing->number,
                            'loan_id' => $existing->loan_id,
                            'no_sbg' => $existing->loan->no_sbg,
                            'user_id' => (int) $user->id,
                        ],
                    );

                    return response()->json([
                        'success' => true,
                        'message' => 'Transaksi sudah diproses sebelumnya.',
                        'transaction_number' => $existing->number,
                        'customer_id' => $existing->customer_id,
                        'no_sbg' => $existing->loan->no_sbg,
                        'redirect_url' => $existing->pinjamanApproval?->status === TransactionApproval::STATUS_PENDING
                            ? route('customer.show', ['customer' => $existing->customer_id])
                            : route('transaksi.sbg.step4', [
                                'no_sbg' => $existing->loan->no_sbg,
                            ]),
                        'approval' => $existing->pinjamanApproval
                            ? [
                                'id' => (int) $existing->pinjamanApproval->id,
                                'status' => (string) $existing->pinjamanApproval->status,
                            ]
                            : null,
                    ]);
                }
            }

            Log::error('QueryException saat memproses transaksi gadai.', [
                'client_request_id' => $clientRequestId,
                'user_id' => (int) $user->id,
                'exception' => $e,
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memproses transaksi.',
                    'errors' => [
                        'server' => [
                            'Gagal memproses transaksi. Silakan coba lagi.',
                        ],
                    ],
                ],
                500,
            );
        } catch (ValidationException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ],
                422,
            );
        } catch (\Throwable $e) {
            Log::error('Store transaksi gadai gagal', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            report($e);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memproses transaksi.',
                    'errors' => [
                        'server' => [
                            config('app.debug')
                                ? $e->getMessage().' di '.basename($e->getFile()).':'.$e->getLine()
                                : 'Gagal memproses transaksi. Silakan coba lagi.',
                        ],
                    ],
                ],
                500,
            );
        } finally {
            if ($committed) {
                if (is_array($branchBalanceLogContext)) {
                    Log::info(
                        'Pengurangan kas cabang untuk transaksi gadai berhasil.',
                        $branchBalanceLogContext,
                    );
                }

                session()->forget([
                    'transaksi_gadai.step1',
                    'transaksi_gadai.step2',
                    'transaksi_gadai.review',
                ]);

                foreach ($tempLocalPathsToDelete as $path) {
                    if (! is_string($path) || $path === '') {
                        continue;
                    }

                    try {
                        Storage::disk('local')->delete($path);
                    } catch (\Throwable $e) {
                        Log::warning(
                            'Gagal menghapus file temp lokal setelah transaksi.',
                            [
                                'path' => $path,
                                'exception' => $e,
                            ],
                        );
                    }
                }

                foreach ($tempPublicPathsToDelete as $path) {
                    if (! is_string($path) || $path === '') {
                        continue;
                    }

                    try {
                        Storage::disk('public')->delete($path);
                    } catch (\Throwable $e) {
                        Log::warning(
                            'Gagal menghapus file temp public setelah transaksi.',
                            [
                                'path' => $path,
                                'exception' => $e,
                            ],
                        );
                    }
                }
            } else {
                foreach ($finalPublicPathsToDeleteOnRollback as $path) {
                    if (! is_string($path) || $path === '') {
                        continue;
                    }

                    try {
                        Storage::disk('public')->delete($path);
                    } catch (\Throwable $e) {
                        Log::warning(
                            'Gagal menghapus file final setelah rollback transaksi.',
                            [
                                'path' => $path,
                                'exception' => $e,
                            ],
                        );
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'transaction_number' => $result['transaction_number'],
            'customer_id' => $result['customer_id'] ?? null,
            'no_sbg' => $result['no_sbg'] ?? null,
            'redirect_url' => $result['redirect_url'],
            'approval' => $result['approval'] ?? null,
        ]);
    }

    public function privateFile(string $path)
    {
        $path = ltrim($path, '/');

        if (
            $path === '' ||
            str_contains($path, '..') ||
            ! str_starts_with($path, 'private/')
        ) {
            abort(404);
        }

        if (
            ! str_starts_with($path, 'private/temp/ktp/') &&
            ! str_starts_with($path, 'private/private/temp/ktp/')
        ) {
            abort(404);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION) ?: '');
        if (! in_array($ext, $allowedExtensions, true)) {
            abort(404);
        }

        $resolved = $this->resolveExistingLocalKtpPath($path);

        if (! $resolved) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($resolved);

        return response()->file($fullPath, [
            'Cache-Control' => 'private, max-age=60',
        ]);
    }

    private function buildStep1PayloadFromCustomer(Customer $customer): array
    {
        $customer->loadMissing([
            'addressKtp.province',
            'addressKtp.city',
            'addressKtp.subdistrict',
            'addressKtp.village',
            'addressDomisili.province',
            'addressDomisili.city',
            'addressDomisili.subdistrict',
            'addressDomisili.village',
        ]);

        $ktp = $customer->addressKtp;
        $domisili = $customer->addressDomisili;

        return [
            'customer_id' => (int) $customer->id,
            'name' => (string) $customer->name,
            'nik' => (string) $customer->nik,
            'phone' => (string) $customer->phone,
            'email' => $customer->email,
            'tanggal_lahir' => $customer->tanggal_lahir
                ? Carbon::parse($customer->tanggal_lahir)->toDateString()
                : null,
            'jenis_kelamin' => $customer->jenis_kelamin,
            'pekerjaan' => $customer->pekerjaan,
            'sumber_penghasilan' => $customer->sumber_penghasilan,
            'jabatan' => $customer->jabatan,
            'alamat_perusahaan' => $customer->alamat_perusahaan,
            'sektor_pekerjaan' => $customer->sektor_pekerjaan,
            'nama_perusahaan' => $customer->nama_perusahaan,
            'penghasilan' => $customer->penghasilan,
            'tujuan_gadai' => $customer->tujuan_gadai,
            'name_kontak_darurat' => $customer->name_kontak_darurat,
            'hubungan_kontak_darurat' => $customer->hubungan_kontak_darurat,
            'phone_kontak_darurat' => $customer->phone_kontak_darurat,
            'is_new' => (bool) $customer->is_new,
            'path_ktp' => $customer->path_ktp,
            'selected_ktp_province' => $ktp?->province?->code,
            'selected_ktp_city' => $ktp?->city?->code,
            'selected_ktp_subdistrict' => $ktp?->subdistrict?->code,
            'selected_ktp_village' => $ktp?->village?->code,
            'nomer_rumah_ktp' => $ktp?->nomer_rumah,
            'postal_code_ktp' => $ktp?->postal_code,
            'selected_domisili_province' => $domisili?->province?->code,
            'selected_domisili_city' => $domisili?->city?->code,
            'selected_domisili_subdistrict' => $domisili?->subdistrict?->code,
            'selected_domisili_village' => $domisili?->village?->code,
            'nomer_rumah_domisili' => $domisili?->nomer_rumah,
            'postal_code_domisili' => $domisili?->postal_code,
            'alamat_ktp' => $this->buildAddressStringFromAddress($ktp),
            'alamat_domisili' => $this->buildAddressStringFromAddress($domisili),
        ];
    }

    private function buildAddressStringFromAddress(?Address $address): string
    {
        if (! $address) {
            return '';
        }

        return implode(', ', array_filter([
            $address->nomer_rumah,
            $address->village?->name ? 'Kel. '.$address->village->name : null,
            $address->subdistrict?->name ? 'Kec. '.$address->subdistrict->name : null,
            $address->city?->name,
            $address->province?->name,
            $address->postal_code,
        ], fn ($value) => is_string($value) && trim($value) !== ''));
    }

    private function buildStep2PayloadFromLoan(Loan $loan): array
    {
        $pawnItem = $loan->pawnItem;
        $category = $pawnItem?->vehicleItem?->category
            ?: ($pawnItem?->goldItem?->category ?: $pawnItem?->item?->brand?->category);
        $schemeType = $pawnItem?->goldItem
            ? 'goldScheme'
            : ($pawnItem?->vehicleItem ? 'vehicleScheme' : 'hpsScheme');
        $loanDate = $loan->tanggal_pinjaman
            ? Carbon::parse($loan->tanggal_pinjaman)->format('d-m-Y')
            : Carbon::today()->format('d-m-Y');
        $dueDate = $loan->jatuh_tempo
            ? Carbon::parse($loan->jatuh_tempo)->format('d-m-Y')
            : Carbon::today()->addDays((int) $loan->loan_period_days)->format('d-m-Y');
        $interestType = (string) ($loan->tipe_perhitungan_bunga ?: 'tenor');
        $frequencyPayments = null;

        if ($interestType === 'frekuensi' && (int) $loan->frequency_period_days > 0) {
            $frequencyPayments = (int) ceil((int) $loan->loan_period_days / (int) $loan->frequency_period_days);
        }

        $rate = $interestType === 'frekuensi'
            ? (float) $loan->rate_frequency_interest
            : (float) $loan->rate_loan_interest;
        $interestAmount = FormulaService::calculateInterestAmount((float) $loan->total_pinjaman, $rate);
        $totalRepayment = FormulaService::calculateTotalRepaymentByTenorFrequency(
            (float) $loan->total_pinjaman,
            (float) $interestAmount,
            (int) $loan->loan_period_days,
            $interestType === 'frekuensi' ? (int) $loan->frequency_period_days : (int) $loan->loan_period_days,
            0,
        );

        return [
            'scheme_type' => $schemeType,
            'layout_state' => [
                'scheme' => $schemeType,
                'pawn_scheme_code' => $category?->pawn_scheme_code,
                'interest_type' => $interestType,
            ],
            'harga_barang' => $schemeType === 'goldScheme' ? null : (float) ($pawnItem?->price ?? 0),
            'harga_emas' => $schemeType === 'goldScheme' ? (float) ($pawnItem?->price ?? 0) : null,
            'berat_emas' => $pawnItem?->weight ? ((float) $pawnItem->weight / 100) : null,
            'selected_carat' => $pawnItem?->carat_type,
            'harga_taksiran' => (float) $loan->nilai_taksiran,
            'harga_taksiran_emas' => $schemeType === 'goldScheme' ? (float) $loan->nilai_taksiran : null,
            'maksimal_pinjaman' => (float) ($pawnItem?->plafon_pinjaman ?: $loan->total_pinjaman),
            'tanggal_kredit' => $loanDate,
            'jangka_waktu' => $interestType === 'frekuensi'
                ? $loan->loan_period_days.' hari ('.($frequencyPayments ?: 0).'x / '.$loan->frequency_period_days.' hari)'
                : $loan->loan_period_days.' hari',
            'tanggal_jatuh_tempo' => $dueDate,
            'serial_number' => $pawnItem?->serial_number,
            'gold_without_letter' => $schemeType === 'goldScheme' && $pawnItem?->serial_number === 'TANPA SURAT',
            'description' => $pawnItem?->description,
            'nama_barang' => $pawnItem?->goldItem?->name
                ?: ($pawnItem?->vehicleItem
                    ? trim(($pawnItem->vehicleItem->brand ?? '').' '.($pawnItem->vehicleItem->name ?? ''))
                    : $pawnItem?->item?->name),
            'kondisi_barang' => $pawnItem?->grade?->title,
            'jumlah_pinjaman' => (int) $loan->total_pinjaman,
            'is_nego' => (bool) $loan->is_nego,
            'nego_bunga_tenor_persen' => (bool) $loan->is_nego && $interestType === 'tenor' ? $rate : null,
            'nego_bunga_frekuensi_persen' => (bool) $loan->is_nego && $interestType === 'frekuensi' ? $rate : null,
            'bunga_pinjaman_persen' => $rate,
            'biaya_bunga' => $interestAmount,
            'biaya_admin' => (float) $loan->biaya_admin,
            'admin_payment_type' => Loan::normalizeAdminPaymentType($loan->admin_payment_type),
            'admin_payment_type_label' => $loan->adminPaymentTypeLabel(),
            'disbursement_method' => Loan::normalizeDisbursementMethod($loan->disbursement_method),
            'disbursement_method_label' => $loan->disbursementMethodLabel(),
            'transfer_account_name' => $loan->transfer_account_name,
            'transfer_account_number' => $loan->transfer_account_number,
            'transfer_bank_name' => $loan->transfer_bank_name,
            'net_disbursement' => $loan->netDisbursementAmount(),
            'total_pengembalian' => $totalRepayment,
            'category_id' => $category?->id,
            'brand_id' => $pawnItem?->item?->brand_id,
            'item_id' => $pawnItem?->item_id,
            'gold_item_id' => $pawnItem?->gold_item_id,
            'vehicle_brand' => $pawnItem?->vehicleItem?->brand,
            'vehicle_name' => $pawnItem?->vehicleItem?->name,
            'vehicle_price' => $pawnItem?->vehicleItem?->price,
            'grade_id' => $pawnItem?->grade_id,
            'interest_type' => $interestType,
            'tenor_total_hari' => (int) $loan->loan_period_days,
            'frekuensi_hari' => $interestType === 'frekuensi' ? (int) $loan->frequency_period_days : null,
            'frekuensi_jumlah_pembayaran' => $frequencyPayments,
            'loan_amount_raw' => (int) $loan->total_pinjaman,
            'loan_date_raw' => $loanDate,
            'due_date_raw' => $dueDate,
            'category_name' => $category?->name,
            'brand_name' => $pawnItem?->vehicleItem?->brand ?: $pawnItem?->item?->brand?->name,
            'foto_barang' => $pawnItem?->images?->pluck('image')->values()->all() ?? [],
        ];
    }

    private function syncRevisionCollateralPhotos(
        PawnItem $pawnItem,
        array $rawPhotos,
        array &$finalPublicPathsToDeleteOnRollback,
    ): void {
        $paths = [];

        foreach ($rawPhotos as $photo) {
            $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;

            if (! is_string($path) || $path === '') {
                continue;
            }

            if (str_starts_with($path, 'livewire-tmp')) {
                $final = 'pawn-items/'.$pawnItem->id.'/'.basename($path);
                if (! Storage::disk('public')->copy($path, $final)) {
                    throw ValidationException::withMessages([
                        'step3.foto_barang' => ['Gagal menyimpan foto barang jaminan.'],
                    ]);
                }

                $finalPublicPathsToDeleteOnRollback[] = $final;
                $paths[] = $final;

                continue;
            }

            $paths[] = $path;
        }

        if (count($paths) === 0) {
            throw ValidationException::withMessages([
                'step3.foto_barang' => ['Foto barang jaminan tidak ditemukan.'],
            ]);
        }

        $existingPaths = $pawnItem->images()->pluck('image')->all();

        foreach (array_diff($existingPaths, $paths) as $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $pawnItem->images()->delete();

        foreach (array_values(array_unique($paths)) as $path) {
            PawnItemImage::create([
                'pawn_item_id' => $pawnItem->id,
                'image' => $path,
            ]);
        }
    }

    private function updateRejectedLoanRevision(
        string $noSbg,
        string $clientRequestId,
        array $step1,
        array $step3,
        Request $request,
    ): JsonResponse {
        $user = Auth::user();
        $branchId = (int) ($user->branch_id ?? 0);

        if ($branchId <= 0) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Cabang user tidak ditemukan.',
                    'errors' => ['branch_id' => ['Cabang wajib terdaftar.']],
                ],
                422,
            );
        }

        $finalPublicPathsToDeleteOnRollback = [];
        $committed = false;

        try {
            DB::beginTransaction();

            $loan = Loan::query()
                ->where('no_sbg', $noSbg)
                ->with([
                    'customer',
                    'pawnItem.images',
                    'pawnItem.vehicleItem',
                    'transactions.approval',
                ])
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'ditolak') {
                throw ValidationException::withMessages([
                    'revision_sbg' => ['Revisi hanya dapat dilakukan untuk pinjaman yang ditolak.'],
                ]);
            }

            if ($loan->customer?->approval_status !== 'approved') {
                throw ValidationException::withMessages([
                    'step1.customer_id' => ['Revisi hanya dapat dilakukan untuk customer aktif.'],
                ]);
            }

            if (! empty($step1['customer_id']) && (int) $step1['customer_id'] !== (int) $loan->customer_id) {
                throw ValidationException::withMessages([
                    'step1.customer_id' => ['Customer tidak sesuai dengan SBG yang direvisi.'],
                ]);
            }

            $this->validateStep3($step3, (int) $loan->id);

            $transaction = $loan->transactions()
                ->with('approval')
                ->where('type', 'pinjaman')
                ->latest('id')
                ->firstOrFail();

            if (! $transaction->pinjamanApproval || $transaction->pinjamanApproval->status !== TransactionApproval::STATUS_REJECTED) {
                throw ValidationException::withMessages([
                    'revision_sbg' => ['Transaksi ini tidak dalam status rejected.'],
                ]);
            }

            $category = Category::query()->findOrFail($step3['category_id']);
            $pawnSchemeCode = $this->normalizePawnSchemeCode($step3, $category);

            if ((bool) $category->is_vehicle) {
                $vehiclePrice = (float) ($step3['vehicle_price'] ?? 0);
                if ($vehiclePrice <= 0) {
                    throw ValidationException::withMessages([
                        'step3.vehicle_price' => ['Harga kendaraan wajib lebih dari 0.'],
                    ]);
                }

                $vehicleItem = $loan->pawnItem?->vehicleItem ?: new VehicleItem;
                $vehicleItem->fill([
                    'brand' => trim((string) ($step3['vehicle_brand'] ?? '')),
                    'name' => trim((string) ($step3['vehicle_name'] ?? '')),
                    'price' => (int) round($vehiclePrice),
                    'category_id' => (int) $category->id,
                    'updated_by' => Auth::id(),
                ]);
                if (! $vehicleItem->exists) {
                    $vehicleItem->created_by = Auth::id();
                }
                $vehicleItem->save();

                $nilaiTaksiran = ((float) $category->patok_taksiran_max_percentage / 100) * $vehiclePrice;
                $maksimalPinjaman = $nilaiTaksiran * ((float) $category->plafon_pinjaman_max_percentage / 100);

                $collateral = [
                    'grade_id' => null,
                    'gold_item_id' => null,
                    'item_id' => null,
                    'vehicle_item_id' => $vehicleItem->id,
                    'weight_stored' => null,
                    'carat_type' => null,
                    'harga_barang' => (int) round($vehiclePrice),
                    'harga_emas' => null,
                    'hps' => (int) round($vehiclePrice),
                    'grade_percentage' => 0,
                    'grade_amount' => 0,
                    'nilai_taksiran' => $nilaiTaksiran,
                    'maksimal_pinjaman' => (int) round($maksimalPinjaman),
                    'jumlah_pinjaman' => (float) ($step3['loan_amount_raw'] ?? 0),
                    'description' => $step3['description'] ?? null,
                ];
            } else {
                $collateral = $this->computeCollateralAndLoanFigures($step3, $category);
                $collateral['vehicle_item_id'] = null;
            }

            if ($collateral['jumlah_pinjaman'] <= 0) {
                throw ValidationException::withMessages([
                    'step3.jumlah_pinjaman' => ['Jumlah pinjaman wajib lebih dari nol.'],
                ]);
            }

            if ($collateral['jumlah_pinjaman'] > $collateral['maksimal_pinjaman']) {
                throw ValidationException::withMessages([
                    'step3.jumlah_pinjaman' => ['Jumlah pinjaman melebihi maksimal pinjaman.'],
                ]);
            }

            $loanDate = $this->parseDateFlexible($step3['loan_date_raw'] ?? ($step3['tanggal_kredit'] ?? null));
            $dueDate = $this->parseDateFlexible($step3['due_date_raw'] ?? ($step3['tanggal_jatuh_tempo'] ?? null));

            if (! $loanDate || ! $dueDate) {
                throw ValidationException::withMessages([
                    'step3.loan_date_raw' => ['Tanggal kredit tidak valid.'],
                    'step3.due_date_raw' => ['Tanggal jatuh tempo tidak valid.'],
                ]);
            }

            $interest = $this->computeInterest($step3, $collateral['jumlah_pinjaman']);
            $loanAmountInt = (int) round((float) $collateral['jumlah_pinjaman']);
            $adminAmount = max(0, (float) ($step3['biaya_admin'] ?? 0));
            $adminPaymentType = Loan::normalizeAdminPaymentType($step3['admin_payment_type'] ?? null);
            $disbursementMethod = Loan::normalizeDisbursementMethod($step3['disbursement_method'] ?? null);
            $transferPayload = $this->disbursementTransferPayload($step3, $disbursementMethod);

            if (! Branch::query()->whereKey($branchId)->exists()) {
                throw ValidationException::withMessages([
                    'branch_id' => ['Cabang user tidak ditemukan.'],
                ]);
            }

            $fundingBranch = $this->lockDisbursementFundingBranch($disbursementMethod, $branchId);

            $pawnItem = $loan->pawnItem ?: new PawnItem;
            $pawnItem->fill([
                'grade_id' => $collateral['grade_id'],
                'branch_id' => $branchId,
                'gold_item_id' => $collateral['gold_item_id'],
                'item_id' => $collateral['item_id'],
                'vehicle_item_id' => $collateral['vehicle_item_id'] ?? null,
                'weight' => $collateral['weight_stored'],
                'serial_number' => $this->normalizeSerialNumber($step3['serial_number'] ?? null),
                'carat_type' => $collateral['carat_type'],
                'price' => (bool) $category->is_vehicle
                    ? (int) $collateral['harga_barang']
                    : ($collateral['item_id']
                        ? $collateral['harga_barang']
                        : $collateral['harga_emas']),
                'hps' => (int) $collateral['hps'],
                'grade_percentage' => $collateral['grade_percentage'] ?? 0,
                'amount_grade' => (int) ($collateral['grade_amount'] ?? 0),
                'nilai_taksiran' => (int) $collateral['nilai_taksiran'],
                'plafon_pinjaman' => (int) $collateral['maksimal_pinjaman'],
                'patok_taksiran_percentage' => $category['patok_taksiran_max_percentage'],
                'plafon_pinjaman_percentage' => $category['plafon_pinjaman_max_percentage'],
                'description' => $collateral['description'],
                'status' => 'disimpan',
            ]);
            $pawnItem->save();

            if ((int) $loan->pawn_item_id !== (int) $pawnItem->id) {
                $loan->pawn_item_id = $pawnItem->id;
            }

            $this->syncRevisionCollateralPhotos(
                $pawnItem,
                $step3['foto_barang'] ?? [],
                $finalPublicPathsToDeleteOnRollback,
            );

            $loan->fill([
                'tanggal_pinjaman' => $loanDate->toDateString(),
                'jatuh_tempo' => $dueDate->toDateString(),
                'tanggal_lelang' => (clone $dueDate)->addDays(14)->toDateString(),
                'branch_id' => $branchId,
                'is_nego' => filter_var($step3['is_nego'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'rate_loan_interest' => $interest['interest_type'] === 'tenor'
                    ? $interest['total_rate']
                    : $interest['rate_frequency_interest'],
                'rate_frequency_interest' => $interest['rate_frequency_interest'],
                'loan_period_days' => $interest['loan_period_days'],
                'frequency_period_days' => $interest['frequency_period_days'],
                'total_pinjaman' => $loanAmountInt,
                'total_awal_pinjaman' => $loanAmountInt,
                'tipe_perhitungan_bunga' => $interest['interest_type'],
                'nilai_taksiran' => (int) round($collateral['nilai_taksiran']),
                'hps' => (int) round($collateral['hps']),
                'is_cash' => $disbursementMethod === Loan::DISBURSEMENT_METHOD_CASH,
                'disbursement_method' => $disbursementMethod,
                'transfer_account_name' => $transferPayload['transfer_account_name'],
                'transfer_account_number' => $transferPayload['transfer_account_number'],
                'transfer_bank_name' => $transferPayload['transfer_bank_name'],
                'patok_taksiran_percentage' => (float) $category->patok_taksiran_max_percentage,
                'plafon_pinjaman_percentage' => (float) $category->plafon_pinjaman_max_percentage,
                'biaya_admin' => $adminAmount,
                'admin_payment_type' => $adminPaymentType,
                'biaya_asuransi_percentage' => (float) $category->biaya_asuransi_percentage,
                'denda_keterlambatan_percentage' => (float) $category->denda_keterlambatan_percentage,
                'denda_keterlambatan_perpanjangan_percentage' => (float) $category->denda_keterlambatan_perpanjangan_percentage,
                'biaya_lelang_percentage' => (float) $category->biaya_lelang_percentage,
                'biaya_titip_percentage' => (float) $category->biaya_titip_percentage,
                'approved_at' => null,
                'status' => 'pending',
            ]);
            $loan->save();
            $loan->sisa_pelunasan = $loan->total_pelunasan;
            $loan->save();

            $transaction->fill([
                'branch_id' => $branchId,
                'customer_id' => $loan->customer_id,
                'invoice_date' => $loanDate->toDateString(),
                'status_pinjaman' => 'pending',
                'client_request_id' => $clientRequestId,
                'rate_interest' => $interest['interest_type'] === 'tenor'
                    ? $interest['total_rate']
                    : $interest['rate_frequency_interest'],
                'amount_admin' => (int) round($adminAmount),
                'admin_payment_type' => $adminPaymentType,
                'disbursement_method' => $disbursementMethod,
                'transfer_account_name' => $transferPayload['transfer_account_name'],
                'transfer_account_number' => $transferPayload['transfer_account_number'],
                'transfer_bank_name' => $transferPayload['transfer_bank_name'],
                'amount_pinjaman' => $loanAmountInt,
                'pawn_scheme_code' => $pawnSchemeCode,
            ]);
            $transaction->save();

            TransactionLog::updateOrCreate(
                [
                    'transaction_id' => $transaction->id,
                    'type' => 'expense',
                ],
                [
                    'branch_id' => $branchId,
                    'amount_pinjaman' => $loanAmountInt,
                ],
            );

            $approvalService = new TransactionApprovalService;
            $isNewCustomer = (bool) ($loan->customer?->is_new ?? false);
            $approvalRule = $approvalService->resolveRequiredRoleRuleForAmount($loanAmountInt);
            $requiresApproval = $isNewCustomer && $approvalRule !== null;
            $requiredRole = $approvalRule ? trim((string) $approvalRule->required_role) : null;

            $approval = $transaction->pinjamanApproval;
            $approval->fill([
                'branch_id' => $branchId,
                'type' => 'pinjaman',
                'status' => $requiresApproval
                    ? TransactionApproval::STATUS_PENDING
                    : TransactionApproval::STATUS_APPROVED,
                'required_role' => $requiresApproval ? $requiredRole : null,
                'requested_by' => $user->id,
                'approved_by' => $requiresApproval ? null : $user->id,
                'approved_at' => $requiresApproval ? null : now(),
                'rejected_by' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
                'notes' => $requiresApproval
                    ? 'Revisi transaksi rejected diajukan ulang dan membutuhkan approval '.$requiredRole.'.'
                    : 'Auto-approve karena customer tidak baru atau tidak ada rule approval dengan required_role.',
            ]);
            $approval->save();

            TransactionApprovalAction::create([
                'transaction_approval_id' => $approval->id,
                'actor_user_id' => $user->id,
                'action' => 'requested',
                'notes' => $requiresApproval
                    ? 'Revisi transaksi rejected diajukan ulang dan membutuhkan approval '.$requiredRole.'.'
                    : 'Revisi transaksi rejected diajukan ulang dan auto-approved.',
                'meta' => [
                    'loan_amount' => $loanAmountInt,
                    'revision_sbg' => $noSbg,
                ],
            ]);

            $this->deductDisbursementFunding(
                $fundingBranch,
                $disbursementMethod,
                $loanAmountInt,
            );

            if (! $requiresApproval) {
                TransactionApprovalAction::create([
                    'transaction_approval_id' => $approval->id,
                    'actor_user_id' => $user->id,
                    'action' => 'approved',
                    'notes' => 'Auto-approve karena customer tidak baru atau tidak ada rule approval dengan required_role.',
                ]);

                $loan->approved_at = now();
                $loan->status = 'aktif';
                $loan->save();

                $transaction->status_pinjaman = 'aktif';
                $transaction->save();

                $loan->customer?->update([
                    'approval_status' => 'approved',
                    'is_new' => false,
                    'rejection_reason' => null,
                ]);

                TransactionLog::recordAdminFee($transaction, $loan);
            }

            if ($requiresApproval) {
                DB::afterCommit(function () use ($approval) {
                    event(new TransactionApprovalRequested((int) $approval->id));
                });
            }

            DB::commit();
            $committed = true;

            session()->forget([
                'transaksi_gadai.step1',
                'transaksi_gadai.step2',
                'transaksi_gadai.review',
                'transaksi_gadai.revision',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Revisi transaksi berhasil diajukan.',
                'transaction_number' => $transaction->number,
                'customer_id' => $loan->customer_id,
                'no_sbg' => $loan->no_sbg,
                'redirect_url' => $approval->status === TransactionApproval::STATUS_PENDING
                    ? route('customer.show', ['customer' => $loan->customer_id])
                    : route('transaksi.sbg.step4', ['no_sbg' => $loan->no_sbg]),
                'approval' => [
                    'id' => (int) $approval->id,
                    'status' => (string) $approval->status,
                ],
            ]);
        } catch (ValidationException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ],
                422,
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (! $committed) {
                foreach ($finalPublicPathsToDeleteOnRollback as $path) {
                    Storage::disk('public')->delete($path);
                }
            }

            Log::error('Gagal memproses revisi transaksi rejected.', [
                'no_sbg' => $noSbg,
                'user_id' => (int) ($user->id ?? 0),
                'exception' => $e,
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memproses revisi transaksi.',
                    'errors' => [
                        'server' => ['Gagal memproses revisi. Silakan coba lagi.'],
                    ],
                ],
                500,
            );
        }
    }

    private function sanitizeStep1(array $step1): array
    {
        $step1['name'] = isset($step1['name'])
            ? NasabahInputValidator::sanitizeName((string) $step1['name'])
            : '';
        $step1['nik'] = isset($step1['nik'])
            ? NasabahInputValidator::sanitizeNik((string) $step1['nik'])
            : '';
        $step1['phone'] = isset($step1['phone'])
            ? NasabahInputValidator::normalizePhone((string) $step1['phone'])
            : '';

        if (array_key_exists('phone_kontak_darurat', $step1)) {
            $step1[
                'phone_kontak_darurat'
            ] = NasabahInputValidator::normalizePhone(
                (string) ($step1['phone_kontak_darurat'] ?? ''),
            );
        }

        return $step1;
    }

    private function validateStep1(array $step1): void
    {
        $today = Carbon::today();

        $pekerjaanOptions = CustomerJob::pluck('name')->toArray();

        $rules = [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16'],
            'phone' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'email' => ['nullable', 'email'],
            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:'.$today->toDateString(),
            ],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pekerjaan' => [
                'required',
                'in:'.implode(',', $pekerjaanOptions),
            ],
            'sektor_pekerjaan' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'alamat_perusahaan' => ['required', 'string'],
            'sumber_penghasilan' => ['required', 'string', 'max:255'],
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'penghasilan' => [
                'required',
                'in:< 10 Juta,10 Juta - 50 Juta,50 Juta - 100 Juta,> 100 Juta',
            ],
            'tujuan_gadai' => ['required', 'string'],
            'alamat_ktp' => ['required', 'string'],
            'alamat_domisili' => ['required', 'string'],
            'selected_ktp_province' => [
                'required',
                'string',
                'exists:provinces,code',
            ],
            'selected_ktp_city' => ['required', 'string', 'exists:cities,code'],
            'selected_ktp_subdistrict' => [
                'required',
                'string',
                'exists:subdistricts,code',
            ],
            'selected_ktp_village' => [
                'required',
                'string',
                'exists:villages,code',
            ],
            'nomer_rumah_ktp' => ['required', 'string', 'max:255'],
            'postal_code_ktp' => ['required', 'string', 'max:20'],
            'selected_domisili_province' => [
                'required',
                'string',
                'exists:provinces,code',
            ],
            'selected_domisili_city' => [
                'required',
                'string',
                'exists:cities,code',
            ],
            'selected_domisili_subdistrict' => [
                'required',
                'string',
                'exists:subdistricts,code',
            ],
            'selected_domisili_village' => [
                'required',
                'string',
                'exists:villages,code',
            ],
            'nomer_rumah_domisili' => ['required', 'string', 'max:255'],
            'postal_code_domisili' => ['required', 'string', 'max:20'],
            'name_kontak_darurat' => ['required', 'string', 'max:255'],
            'hubungan_kontak_darurat' => [
                'required',
                'in:Orang Tua,Pasangan (Suami/Istri),Saudara,Teman,Lainnya',
            ],
            'phone_kontak_darurat' => [
                'nullable',
                'string',
                'regex:/^62[0-9]{8,13}$/',
            ],
            'path_ktp' => ['required', 'string'],
        ];

        validator($step1, $rules, [
            'nik.size' => 'NIK harus terdiri dari 16 digit.',
            'phone.regex' => 'No. telp harus diawali 62 dan berisi 8-13 digit angka.',
            'phone_kontak_darurat.regex' => 'No. telp kontak darurat harus diawali 62 dan berisi 8-13 digit angka.',
        ])->validate();

        $pathKtp = (string) ($step1['path_ktp'] ?? '');

        $pathKtp = $this->normalizeKtpPathInput($pathKtp);

        if (! $this->ktpPathExistsWithRetry($pathKtp)) {
            $this->logKtpMissingContext($pathKtp);
            throw ValidationException::withMessages([
                'step1.path_ktp' => [
                    'File foto KTP tidak ditemukan di server.',
                ],
            ]);
        }

        if (! empty($step1['customer_id'])) {
            $existing = Customer::query()->find($step1['customer_id']);
            if ($existing && $existing->nik !== $step1['nik']) {
                throw ValidationException::withMessages([
                    'step1.nik' => [
                        'NIK tidak sesuai dengan customer yang dipilih.',
                    ],
                ]);
            }
        }
    }

    private function validateStep3(array $step3, ?int $ignoreLoanId = null): void
    {
        $schemeType = $step3['scheme_type'] ?? null;
        $categoryId =
            isset($step3['category_id']) && is_numeric($step3['category_id'])
                ? (int) $step3['category_id']
                : null;

        $rules = [
            'scheme_type' => ['required', 'in:hpsScheme,goldScheme,vehicleScheme'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'item_id' => ['nullable', 'integer', 'exists:items,id'],
            'gold_item_id' => ['nullable', 'integer', 'exists:gold_items,id'],
            'grade_id' => ['nullable', 'integer', 'exists:grades,id'],
            'serial_number' => ['required', 'string', 'max:255'],
            'loan_amount_raw' => ['required'],
            'loan_date_raw' => ['required', 'string'],
            'due_date_raw' => ['required', 'string'],
            'interest_type' => ['required', 'in:tenor,frekuensi'],
            'tenor_total_hari' => ['nullable', 'integer', 'min:1'],
            'frekuensi_hari' => ['nullable', 'integer', 'min:1'],
            'frekuensi_jumlah_pembayaran' => ['nullable', 'integer', 'min:1'],
            'is_nego' => ['nullable', 'boolean'],
            'nego_bunga_tenor_persen' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
            'nego_bunga_frekuensi_persen' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
            'bunga_pinjaman_persen' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'biaya_admin' => ['required', 'numeric', 'min:0'],
            'admin_payment_type' => ['required', 'in:paid_direct,deducted_from_loan'],
            'disbursement_method' => ['required', 'in:cash,transfer'],
            'transfer_account_name' => ['nullable', 'required_if:disbursement_method,transfer', 'string', 'max:255'],
            'transfer_account_number' => ['nullable', 'required_if:disbursement_method,transfer', 'string', 'max:100'],
            'transfer_bank_name' => ['nullable', 'required_if:disbursement_method,transfer', 'string', 'max:255'],
            'foto_barang' => ['required', 'array', 'min:1'],
            'foto_barang.*' => ['required'],
        ];

        if ($schemeType === 'goldScheme') {
            $rules['gold_item_id'] = ['required', 'integer', 'exists:gold_items,id'];
            $rules['selected_carat'] = ['required', 'string', 'max:50'];
            $rules['berat_emas'] = ['required', 'numeric', 'min:0.1'];
        }

        if ($schemeType === 'vehicleScheme') {
            $rules['vehicle_brand'] = ['required', 'string', 'max:255'];
            $rules['vehicle_name'] = ['required', 'string', 'max:255'];
            $rules['vehicle_price'] = ['required', 'numeric', 'min:1'];
        }

        if ($schemeType === 'hpsScheme') {
            $rules['item_id'] = ['required', 'integer', 'exists:items,id'];

            $categoryHasGrades = $categoryId
                ? Grade::query()->where('category_id', $categoryId)->exists()
                : false;

            if ($categoryHasGrades) {
                $rules['grade_id'] = [
                    'required',
                    'integer',
                    'exists:grades,id',
                ];
            } else {
                $rules['grade_id'] = [
                    'nullable',
                    'integer',
                    'exists:grades,id',
                ];
            }
        }

        validator($step3, $rules)->validate();

        $serialNumber = $this->normalizeSerialNumber(
            $step3['serial_number'] ?? null,
        );

        if (! $serialNumber) {
            throw ValidationException::withMessages([
                'step3.serial_number' => ['Serial number wajib diisi.'],
            ]);
        }

        $skipSerialDuplicateCheck = $schemeType === 'goldScheme' && $serialNumber === 'TANPA SURAT';
        $blockingLoan = $skipSerialDuplicateCheck
            ? null
            : $this->findBlockingLoanBySerialNumber($serialNumber, $ignoreLoanId);

        if ($blockingLoan) {
            $message = 'Serial number sudah terdaftar pada barang gadai';

            if ($blockingLoan->no_sbg) {
                $message .= " dengan nomor SBG {$blockingLoan->no_sbg}";
            }

            $message .= " dan status pinjamannya {$blockingLoan->status}. Barang harus dilunasi terlebih dahulu sebelum digadai kembali.";

            throw ValidationException::withMessages([
                'step3.serial_number' => [$message],
            ]);
        }

        $isNego = filter_var(
            $step3['is_nego'] ?? false,
            FILTER_VALIDATE_BOOLEAN,
        );
        $interestType = (string) ($step3['interest_type'] ?? '');

        if ($isNego) {
            if ($interestType === 'tenor') {
                $negoRate = $step3['nego_bunga_tenor_persen'] ?? null;
                if ($negoRate === null || $negoRate === '') {
                    throw ValidationException::withMessages([
                        'step3.nego_bunga_tenor_persen' => [
                            'Persentase bunga tenor hasil negosiasi wajib diisi.',
                        ],
                    ]);
                }
            } elseif ($interestType === 'frekuensi') {
                $negoRate = $step3['nego_bunga_frekuensi_persen'] ?? null;
                if ($negoRate === null || $negoRate === '') {
                    throw ValidationException::withMessages([
                        'step3.nego_bunga_frekuensi_persen' => [
                            'Persentase bunga frekuensi hasil negosiasi wajib diisi.',
                        ],
                    ]);
                }
            }
        }

        $photos = $step3['foto_barang'] ?? [];
        foreach ($photos as $photo) {
            $path = null;
            if (is_string($photo)) {
                $path = $photo;
            } elseif (is_array($photo)) {
                $path = $photo['path'] ?? null;
            }

            if (! is_string($path) || $path === '') {
                throw ValidationException::withMessages([
                    'step3.foto_barang' => ['Format foto barang tidak valid.'],
                ]);
            }

            if (! str_starts_with($path, 'livewire-tmp') && ! str_starts_with($path, 'pawn-items/')) {
                throw ValidationException::withMessages([
                    'step3.foto_barang' => ['Path foto barang tidak valid.'],
                ]);
            }

            if (! Storage::disk('public')->exists($path)) {
                throw ValidationException::withMessages([
                    'step3.foto_barang' => [
                        'File foto barang tidak ditemukan di server.',
                    ],
                ]);
            }
        }
    }

    private function normalizeSerialNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim($value));

        if (! is_string($normalized) || $normalized === '') {
            return null;
        }

        return mb_strtoupper($normalized);
    }

    private function normalizeTransferField(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim((string) $value));

        if (! is_string($normalized) || $normalized === '') {
            return null;
        }

        return $normalized;
    }

    private function disbursementTransferPayload(array $step3, string $method): array
    {
        if ($method !== Loan::DISBURSEMENT_METHOD_TRANSFER) {
            return [
                'transfer_account_name' => null,
                'transfer_account_number' => null,
                'transfer_bank_name' => null,
            ];
        }

        $payload = [
            'transfer_account_name' => $this->normalizeTransferField($step3['transfer_account_name'] ?? null),
            'transfer_account_number' => $this->normalizeTransferField($step3['transfer_account_number'] ?? null),
            'transfer_bank_name' => $this->normalizeTransferField($step3['transfer_bank_name'] ?? null),
        ];

        $missing = [];
        if (! $payload['transfer_account_name']) {
            $missing['step3.transfer_account_name'] = ['Nama rekening wajib diisi untuk pencairan transfer.'];
        }
        if (! $payload['transfer_account_number']) {
            $missing['step3.transfer_account_number'] = ['Nomor rekening wajib diisi untuk pencairan transfer.'];
        }
        if (! $payload['transfer_bank_name']) {
            $missing['step3.transfer_bank_name'] = ['Nama bank wajib diisi untuk pencairan transfer.'];
        }

        if (! empty($missing)) {
            throw ValidationException::withMessages($missing);
        }

        return $payload;
    }

    private function lockDisbursementFundingBranch(string $method, int $branchId): Branch
    {
        if ($method === Loan::DISBURSEMENT_METHOD_TRANSFER) {
            $headOffice = Branch::query()
                ->where('is_head_office', true)
                ->lockForUpdate()
                ->first();

            if (! $headOffice) {
                throw ValidationException::withMessages([
                    'branch_balance' => ['Cabang head office tidak ditemukan untuk pencairan transfer.'],
                ]);
            }

            return $headOffice;
        }

        $branch = Branch::query()
            ->whereKey($branchId)
            ->lockForUpdate()
            ->first();

        if (! $branch) {
            throw ValidationException::withMessages([
                'branch_id' => ['Cabang user tidak ditemukan.'],
            ]);
        }

        return $branch;
    }

    private function disbursementFundingBalance(Branch $branch, string $method): int
    {
        return (int) (
            $method === Loan::DISBURSEMENT_METHOD_TRANSFER
                ? $branch->kas_cabang
                : $branch->balance
        );
    }

    private function disbursementFundingColumn(string $method): string
    {
        return $method === Loan::DISBURSEMENT_METHOD_TRANSFER
            ? 'kas_cabang'
            : 'balance';
    }

    private function disbursementFundingLabel(string $method): string
    {
        return $method === Loan::DISBURSEMENT_METHOD_TRANSFER
            ? 'kas cabang head office'
            : 'saldo kas cabang';
    }

    private function deductDisbursementFunding(Branch $branch, string $method, int $amount): array
    {
        $column = $this->disbursementFundingColumn($method);
        $before = $this->disbursementFundingBalance($branch, $method);

        if ($before < $amount) {
            throw ValidationException::withMessages([
                'branch_balance' => [
                    ucfirst($this->disbursementFundingLabel($method)).
                    ' tidak mencukupi untuk pencairan pinjaman. Tersedia Rp '.
                    number_format($before, 0, ',', '.').
                    ' dan jumlah pinjaman Rp '.
                    number_format($amount, 0, ',', '.').
                    '.',
                ],
            ]);
        }

        $branch->{$column} = $before - $amount;
        $branch->save();

        return [
            'source_branch_id' => (int) $branch->id,
            'source_column' => $column,
            'balance_before' => $before,
            'deducted_amount' => $amount,
            'balance_after' => (int) $branch->{$column},
        ];
    }

    private function findBlockingLoanBySerialNumber(?string $serialNumber, ?int $ignoreLoanId = null): ?Loan
    {
        if (! $serialNumber) {
            return null;
        }

        $pawnItem = PawnItem::query()
            ->whereRaw('LOWER(TRIM(serial_number)) = ?', [
                mb_strtolower($serialNumber),
            ])
            ->whereHas('loans', function ($query) use ($ignoreLoanId) {
                $query->whereIn('status', ['aktif', 'diperpanjang']);
                if ($ignoreLoanId) {
                    $query->where('id', '!=', $ignoreLoanId);
                }
            })
            ->with([
                'loans' => function ($query) use ($ignoreLoanId) {
                    $query
                        ->whereIn('status', ['aktif', 'diperpanjang']);
                    if ($ignoreLoanId) {
                        $query->where('id', '!=', $ignoreLoanId);
                    }
                    $query
                        ->latest('id');
                },
            ])
            ->first();

        return $pawnItem?->loans->first();
    }

    private function normalizePawnSchemeCode(
        array $step3,
        Category $category,
    ): ?string {
        $fromPayload = $step3['layout_state']['pawn_scheme_code'] ?? null;

        $code =
            is_string($fromPayload) && $fromPayload !== ''
                ? $fromPayload
                : $category->pawn_scheme_code;

        if ($code === 'gold_weight_banding') {
            $code = 'gold_weight_based';
        }

        return $code;
    }

    private function parseDateFlexible(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $value = trim($value);
        $formats = ['d-m-Y', 'Y-m-d'];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->startOfDay();
            } catch (\Throwable $e) {
            }
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function firstOrCreateCustomerByNik(
        array $step1,
        array &$tempLocalPathsToDelete,
        array &$tempPublicPathsToDelete,
        array &$finalPublicPathsToDeleteOnRollback,
    ): Customer {
        if (! empty($step1['customer_id'])) {
            $existingById = Customer::query()->find(
                (int) $step1['customer_id'],
            );
            if ($existingById) {
                return $existingById;
            }
        }

        $nik = (string) $step1['nik'];

        $existing = Customer::query()->where('nik', $nik)->first();

        if ($existing) {
            return $existing;
        }

        $pathKtp = (string) $step1['path_ktp'];
        $finalKtpPath = $this->finalizeKtpPath(
            $pathKtp,
            $tempLocalPathsToDelete,
            $tempPublicPathsToDelete,
            $finalPublicPathsToDeleteOnRollback,
        );

        $ktpAddressData = [
            'province_id' => (int) Province::where(
                'code',
                (string) $step1['selected_ktp_province'],
            )->value('id'),
            'city_id' => (int) City::where(
                'code',
                (string) $step1['selected_ktp_city'],
            )->value('id'),
            'subdistrict_id' => (int) Subdistrict::where(
                'code',
                (string) $step1['selected_ktp_subdistrict'],
            )->value('id'),
            'village_id' => (int) Village::where(
                'code',
                (string) $step1['selected_ktp_village'],
            )->value('id'),
            'nomer_rumah' => (string) $step1['nomer_rumah_ktp'],
            'postal_code' => (string) $step1['postal_code_ktp'],
        ];

        $domisiliAddressData = [
            'province_id' => (int) Province::where(
                'code',
                (string) $step1['selected_domisili_province'],
            )->value('id'),
            'city_id' => (int) City::where(
                'code',
                (string) $step1['selected_domisili_city'],
            )->value('id'),
            'subdistrict_id' => (int) Subdistrict::where(
                'code',
                (string) $step1['selected_domisili_subdistrict'],
            )->value('id'),
            'village_id' => (int) Village::where(
                'code',
                (string) $step1['selected_domisili_village'],
            )->value('id'),
            'nomer_rumah' => (string) $step1['nomer_rumah_domisili'],
            'postal_code' => (string) $step1['postal_code_domisili'],
        ];

        $addressKtp = Address::create($ktpAddressData);
        $addressDomisili =
            $domisiliAddressData === $ktpAddressData
                ? $addressKtp
                : Address::create($domisiliAddressData);

        return Customer::create([
            'name' => (string) $step1['name'],
            'phone' => (string) $step1['phone'],
            'nik' => $nik,
            'address_ktp_id' => $addressKtp->id,
            'address_domisili_id' => $addressDomisili->id,
            'path_ktp' => $finalKtpPath,
            'tanggal_lahir' => (string) $step1['tanggal_lahir'],
            'jenis_kelamin' => (string) $step1['jenis_kelamin'],
            'tujuan_gadai' => (string) ($step1['tujuan_gadai'] ?? ''),
            'email' => $step1['email'] ?? null,
            'jabatan' => (string) ($step1['jabatan'] ?? ''),
            'alamat_perusahaan' => (string) ($step1['alamat_perusahaan'] ?? ''),
            'sumber_penghasilan' => (string) ($step1['sumber_penghasilan'] ?? ''),
            'pekerjaan' => (string) ($step1['pekerjaan'] ?? ''),
            'sektor_pekerjaan' => (string) ($step1['sektor_pekerjaan'] ?? ''),
            'nama_perusahaan' => (string) ($step1['nama_perusahaan'] ?? ''),
            'penghasilan' => (string) ($step1['penghasilan'] ?? ''),
            'name_kontak_darurat' => (string) $step1['name_kontak_darurat'],
            'hubungan_kontak_darurat' => (string) $step1['hubungan_kontak_darurat'],
            'phone_kontak_darurat' => (string) ($step1['phone_kontak_darurat'] ?? ''),
            'is_new' => true,
        ]);
    }

    private function ktpPathExists(string $path): bool
    {
        $path = $this->normalizeKtpPathInput($path);

        if ($path === '') {
            return false;
        }

        if (str_starts_with($path, 'private/')) {
            if (Storage::disk('local')->exists($path)) {
                return true;
            }

            $legacy = 'private/'.$path;

            return Storage::disk('local')->exists($legacy);
        }

        return Storage::disk('public')->exists($path);
    }

    private function ktpPathExistsWithRetry(string $path): bool
    {
        $attempts = 3;
        for ($i = 0; $i < $attempts; $i++) {
            if ($this->ktpPathExists($path)) {
                return true;
            }

            if ($i < $attempts - 1) {
                usleep(150000);
            }
        }

        return false;
    }

    private function normalizeKtpPathInput(string $path): string
    {
        $path = trim($path);

        if ($path === '') {
            return '';
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if (str_starts_with($path, 'app/')) {
            $path = substr($path, strlen('app/'));
        }

        return $path;
    }

    private function resolveExistingLocalKtpPath(string $path): ?string
    {
        $path = $this->normalizeKtpPathInput($path);

        if ($path === '' || ! str_starts_with($path, 'private/')) {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return $path;
        }

        $legacy = 'private/'.$path;
        if (Storage::disk('local')->exists($legacy)) {
            return $legacy;
        }

        return null;
    }

    private function logKtpMissingContext(string $path): void
    {
        $path = $this->normalizeKtpPathInput($path);

        $context = [
            'path' => $path,
            'starts_with_private' => str_starts_with($path, 'private/'),
        ];

        if (str_starts_with($path, 'private/')) {
            $candidateA = $path;
            $candidateB = 'private/'.$path;

            $context['local_exists_candidate_a'] = Storage::disk(
                'local',
            )->exists($candidateA);
            $context['local_exists_candidate_b'] = Storage::disk(
                'local',
            )->exists($candidateB);

            try {
                $absoluteA = Storage::disk('local')->path($candidateA);
                $absoluteB = Storage::disk('local')->path($candidateB);

                $context['local_absolute_a'] = $absoluteA;
                $context['local_absolute_b'] = $absoluteB;

                $parentA = dirname($absoluteA);
                $context['parent_a_is_dir'] = is_dir($parentA);
                $context['parent_a_is_readable'] = is_readable($parentA);
                $context['parent_a_is_writable'] = is_writable($parentA);

                if (file_exists($absoluteA)) {
                    $context['file_a_is_readable'] = is_readable($absoluteA);
                    $context['file_a_perms'] = substr(
                        sprintf('%o', fileperms($absoluteA)),
                        -4,
                    );
                }

                if (file_exists($absoluteB)) {
                    $context['file_b_is_readable'] = is_readable($absoluteB);
                    $context['file_b_perms'] = substr(
                        sprintf('%o', fileperms($absoluteB)),
                        -4,
                    );
                }
            } catch (\Throwable $e) {
                $context['path_resolve_error'] = $e->getMessage();
            }
        } else {
            $context['public_exists'] = Storage::disk('public')->exists($path);

            try {
                $absolute = Storage::disk('public')->path($path);
                $context['public_absolute'] = $absolute;
                $parent = dirname($absolute);
                $context['parent_is_dir'] = is_dir($parent);
                $context['parent_is_readable'] = is_readable($parent);
                $context['parent_is_writable'] = is_writable($parent);
            } catch (\Throwable $e) {
                $context['path_resolve_error'] = $e->getMessage();
            }
        }

    }

    private function finalizeKtpPath(
        string $path,
        array &$tempLocalPathsToDelete,
        array &$tempPublicPathsToDelete,
        array &$finalPublicPathsToDeleteOnRollback,
    ): string {
        $path = $this->normalizeKtpPathInput($path);

        if ($path === '') {
            throw ValidationException::withMessages([
                'step1.path_ktp' => ['Path foto KTP tidak valid.'],
            ]);
        }

        if (! Storage::disk('public')->exists($path)) {
            throw ValidationException::withMessages([
                'step1.path_ktp' => [
                    'File foto KTP tidak ditemukan di server.',
                ],
            ]);
        }

        $read = Storage::disk('public')->readStream($path);

        if ($read === false) {
            throw ValidationException::withMessages([
                'step1.path_ktp' => ['Gagal membaca file foto KTP.'],
            ]);
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $ext = $ext ? strtolower($ext) : 'jpg';
        $final = 'ktp/'.Str::uuid()->toString().'.'.$ext;

        $written = Storage::disk('public')->writeStream($final, $read);
        if (is_resource($read)) {
            fclose($read);
        }
        if (! $written) {
            throw ValidationException::withMessages([
                'step1.path_ktp' => ['Gagal menyimpan file foto KTP.'],
            ]);
        }

        $finalPublicPathsToDeleteOnRollback[] = $final;
        $tempPublicPathsToDelete[] = $path;

        return $final;
    }

    private function computeCollateralAndLoanFigures(
        array $step3,
        Category $category,
    ): array {
        $schemeType = (string) $step3['scheme_type'];
        $loanAmount = $this->parseCurrencyNumber($step3['loan_amount_raw']);
        $loanAmount = (float) $loanAmount;
        $gradeAmount = null;
        $gradePercentage = null;

        if ($schemeType === 'goldScheme') {
            $goldItemId = $step3['gold_item_id'] ?? null;

            if ($goldItemId) {
                $goldItem = GoldItem::query()->findOrFail($goldItemId);

                if ((int) $goldItem->category_id !== (int) $category->id) {
                    throw ValidationException::withMessages([
                        'step3.gold_item_id' => [
                            'Item emas tidak sesuai dengan kategori yang dipilih.',
                        ],
                    ]);
                }
            }

            $selectedCarat = (string) ($step3['selected_carat'] ?? '');
            $weight = (float) ($step3['berat_emas'] ?? 0);

            $gold = PriceGold::query()
                ->where('carat_type', $selectedCarat)
                ->first();
            if (! $gold) {
                throw ValidationException::withMessages([
                    'step3.selected_carat' => [
                        'Rate emas tidak ditemukan untuk karat yang dipilih.',
                    ],
                ]);
            }

            $nilaiTaksiran = (float) FormulaService::calculateGoldEstimate(
                0,
                (float) $gold->price_per_gram,
                $weight,
            );
            $maksimalPinjaman = (float) FormulaService::calculateMaxLoan(
                $nilaiTaksiran,
                (float) $category->plafon_pinjaman_max_percentage,
            );
            $maksimalPinjaman = (float) FormulaService::roundDownToBase(
                $maksimalPinjaman,
                10000,
            );

            return [
                'scheme_type' => $schemeType,
                'grade_id' => null,
                'item_id' => null,
                'gold_item_id' => $goldItemId ? (int) $goldItemId : null,
                'weight_stored' => (int) round($weight * 100),
                'carat_type' => $selectedCarat,
                'hps' => (float) $gold->price_per_gram * $weight,
                'nilai_taksiran' => $nilaiTaksiran,
                'maksimal_pinjaman' => $maksimalPinjaman,
                'jumlah_pinjaman' => $loanAmount,
                'harga_emas' => (float) $gold->price_per_gram * $weight,
                'description' => $step3['description'] ?? null,
                'grade_percentage' => 0,
                'grade_amount' => 0,
            ];
        }

        $itemId = (int) $step3['item_id'];
        $gradeId = $step3['grade_id'] ?? null;
        $gradeId = is_numeric($gradeId) ? (int) $gradeId : null;

        $item = Item::query()->with('brand')->findOrFail($itemId);

        if ((int) ($item->brand->category_id ?? 0) !== (int) $category->id) {
            throw ValidationException::withMessages([
                'step3.item_id' => [
                    'Item tidak sesuai dengan kategori yang dipilih.',
                ],
            ]);
        }

        $hps = (float) $item->price;
        $hpsAfterGrade = $hps;
        $selectedGradeId = null;

        $categoryHasGrades = $category->grades()->exists();

        if ($gradeId !== null) {
            $grade = Grade::query()->findOrFail($gradeId);

            if ((int) ($grade->category_id ?? 0) !== (int) $category->id) {
                throw ValidationException::withMessages([
                    'step3.grade_id' => [
                        'Grade tidak sesuai dengan kategori yang dipilih.',
                    ],
                ]);
            }

            $gradePercentage = (float) $grade->hps_percentage;
            $gradeAmount = (int) round(
                $hps * ((float) $grade->hps_percentage / 100),
            );

            $adjustment = $hps * ((float) $grade->hps_percentage / 100);
            $hpsAfterGrade = $hps + $adjustment;
            $selectedGradeId = $gradeId;
        } elseif ($categoryHasGrades) {
            throw ValidationException::withMessages([
                'step3.grade_id' => [
                    'Grade wajib dipilih untuk kategori yang dipilih.',
                ],
            ]);
        }

        $nilaiTaksiran = (float) FormulaService::calculateTaksiran(
            $hpsAfterGrade,
            (float) $category->patok_taksiran_max_percentage,
        );
        $maksimalPinjaman = (float) FormulaService::calculateMaxLoan(
            $nilaiTaksiran,
            (float) $category->plafon_pinjaman_max_percentage,
        );
        $maksimalPinjaman = (float) FormulaService::roundDownToBase(
            $maksimalPinjaman,
            10000,
        );

        return [
            'scheme_type' => $schemeType,
            'grade_id' => $selectedGradeId,
            'item_id' => $itemId,
            'gold_item_id' => null,
            'weight_stored' => null,
            'carat_type' => null,
            'harga_barang' => $item->price,
            'grade_percentage' => $gradePercentage,
            'grade_amount' => $gradeAmount,
            'hps' => $hpsAfterGrade,
            'nilai_taksiran' => $nilaiTaksiran,
            'maksimal_pinjaman' => $maksimalPinjaman,
            'jumlah_pinjaman' => $loanAmount,
            'description' => $step3['description'] ?? null,
        ];
    }

    private function computeInterest(array $step3, float $principal): array
    {
        $interestType = (string) ($step3['interest_type'] ?? 'tenor');
        $rate = (float) ($step3['bunga_pinjaman_persen'] ?? 0);

        if ($interestType === 'frekuensi') {
            $paymentsCount = (int) ($step3['frekuensi_jumlah_pembayaran'] ?? 0);
            $frequencyDays = (int) ($step3['frekuensi_hari'] ?? 0);
            $periodDays = (int) ($step3['tenor_total_hari'] ?? 0);

            if (
                $paymentsCount <= 0 ||
                $frequencyDays <= 0 ||
                $periodDays <= 0
            ) {
                throw ValidationException::withMessages([
                    'step3.frekuensi_jumlah_pembayaran' => [
                        'Konfigurasi frekuensi bunga tidak valid.',
                    ],
                ]);
            }

            $totalRate = $paymentsCount * $rate;
            $totalInterest = (float) FormulaService::calculateInterestAmount(
                $principal,
                $totalRate,
            );

            return [
                'interest_type' => 'frekuensi',
                'total_rate' => $totalRate,
                'rate_frequency_interest' => $rate,
                'loan_period_days' => $periodDays,
                'frequency_period_days' => $frequencyDays,
                'total_interest_amount' => $totalInterest,
            ];
        }

        $periodDays = (int) ($step3['tenor_total_hari'] ?? 0);
        if ($periodDays <= 0) {
            throw ValidationException::withMessages([
                'step3.tenor_total_hari' => ['Tenor pinjaman tidak valid.'],
            ]);
        }

        $totalRate = $rate;
        $totalInterest = (float) FormulaService::calculateInterestAmount(
            $principal,
            $totalRate,
        );

        return [
            'interest_type' => 'tenor',
            'total_rate' => $totalRate,
            'rate_frequency_interest' => null,
            'loan_period_days' => $periodDays,
            'frequency_period_days' => null,
            'total_interest_amount' => $totalInterest,
        ];
    }

    private function parseCurrencyNumber(mixed $value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (! is_string($value)) {
            return 0.0;
        }

        $clean = preg_replace('/[^0-9.,]/', '', $value);
        if ($clean === null || $clean === '') {
            return 0.0;
        }

        $clean = str_replace('.', '', $clean);
        $clean = str_replace(',', '.', $clean);

        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    private function extractCaratValue(string $caratType): int
    {
        preg_match("/\d+/", $caratType, $matches);

        return isset($matches[0]) ? (int) $matches[0] : 0;
    }

    private function finalizeCollateralPhotos(
        array $rawPhotos,
        int $pawnItemId,
        array &$tempPublicPathsToDelete,
        array &$finalPublicPathsToDeleteOnRollback,
        &$tempLocalPathsToDelete,
    ): array {
        $paths = [];

        foreach ($rawPhotos as $photo) {
            $filename = basename($photo);
            $final = 'pawn-items/'.$pawnItemId.'/'.$filename;
            $copied = Storage::disk('public')->copy($photo, $final);

            if (! $copied) {
                throw ValidationException::withMessages([
                    'step3.foto_barang' => [
                        'Gagal menyimpan foto barang jaminan.',
                    ],
                ]);
            }

            $finalPublicPathsToDeleteOnRollback[] = $final;
            $tempPublicPathsToDelete[] = $photo;
            $tempLocalPathsToDelete[] = $photo;
            $tempLocalPathsToDelete[] = $photo.'.json';
            $paths[] = $final;
        }

        if (count($paths) === 0) {
            throw ValidationException::withMessages([
                'step3.foto_barang' => ['Foto barang jaminan tidak ditemukan.'],
            ]);
        }

        return $paths;
    }

    public function loanPayment(Request $request, string $sbg): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer'],
            'payment_type' => ['required', 'in:full,partial,topup'],
            'payment_method' => ['required', 'in:cash,transfer'],
            'transfer_book' => [
                'required_if:payment_method,transfer',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'topup_admin_amount' => ['nullable', 'numeric', 'min:0'],
            'cicil_emas_type' => ['nullable', 'in:tidak_perpanjang,perpanjang_tempo'],
            'notes' => ['nullable', 'string'],
        ]);

        $loan = Loan::with([
            'pawnItem.goldItem.category',
        ])->where('no_sbg', $sbg)->first();

        if (! $loan) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan.',
                ],
                404,
            );
        }

        if (! $loan) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Data pinjaman tidak ditemukan.',
                ],
                404,
            );
        }

        if (
            isset($validated['customer_id']) &&
            (int) $validated['customer_id'] !== (int) $loan->customer_id
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Akses ditolak.',
                ],
                403,
            );
        }

        $paymentType = $validated['payment_type'];
        $paymentMethod = $validated['payment_method'];
        $topUpAdminAmount = max(0, (int) round((float) ($validated['topup_admin_amount'] ?? 0)));
        $paymentDate = Carbon::today();
        $isLate = $loan->status === 'tenggang'
            && $loan->jatuh_tempo
            && $loan->jatuh_tempo->lt(Carbon::today());
        $goldPriceInfo = $loan->goldPriceInfo();
        $transferBookPath = null;
        $databaseTransactionStarted = false;

        if ($loan->isGoldCollateral() && ! data_get($goldPriceInfo, 'is_updated', false)) {
            return response()->json([
                'success' => false,
                'message' => 'Harga emas belum terupdate. Pembayaran belum dapat diproses.',
            ], 422);
        }

        $abortPayment = function (string $message, int $status = 200) use (
            &$databaseTransactionStarted,
            &$transferBookPath
        ): JsonResponse {
            if ($databaseTransactionStarted) {
                DB::rollBack();
                $databaseTransactionStarted = false;
            }

            if ($transferBookPath) {
                Storage::disk('public')->delete($transferBookPath);
                $transferBookPath = null;
            }

            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        };

        try {
            DB::beginTransaction();
            $databaseTransactionStarted = true;

            if ($request->hasFile('transfer_book')) {
                $transferBookPath = $request
                    ->file('transfer_book')
                    ->store('transfer-books', 'public');
            }

            $totalRepayment = $isLate
                ? $loan->minAmountPaymentDendaPelunasan()
                : $loan->totalPelunasan();
            $amount = 0;

            if ($paymentType === 'full') {
                $amount = $totalRepayment;

                $loan->update([
                    'status' => 'lunas',
                    'sisa_pelunasan' => 0,
                ]);

                $latestTransaction = $loan->transactions()->whereIn('status_pinjaman', ['jatuh tempo', 'tenggang', 'aktif', 'diperpanjang', 'pending'])->latest()->firstOrFail();

                if ($latestTransaction->status_pinjaman == 'pending') {
                    return $abortPayment('Masih ada perpanjangan pending. Menentukan perpanjangan sebelumnya terlebih dahulu.');
                }

                if ($latestTransaction) {
                    $latestTransaction->update([
                        'amount_denda' => ($isLate && !$loan->denda_dihapus) ? ($loan->total_pinjaman * $loan->denda_keterlambatan_percentage / 100) : 0,
                        'amount_setor' => 0,
                        'status_pinjaman' => 'lunas',
                        'total_bayar' => $amount,
                        'transfer_book' => $transferBookPath,
                    ]);
                }

                LoanPayment::create([
                    'loan_id' => $loan->id,
                    'transaction_id' => $latestTransaction->id,
                    'payment_type' => $paymentType,
                    'payment_method' => $paymentMethod,
                    'transfer_book' => $transferBookPath,
                    'amount' => $amount,
                    'payment_date' => $paymentDate->toDateString(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                $loan->pawnItem()->update([
                    'status' => 'dikembalikan',
                ]);

                TransactionLog::create([
                    'transaction_id' => $latestTransaction->id,
                    'branch_id' => $loan->branch_id,
                    'type' => 'income',
                    'amount_pinjaman' => (int) $latestTransaction->amount_pinjaman,
                    'amount_bunga' => (int) $latestTransaction->amount_interest,
                    'amount_admin' => 0,
                    'amount_asuransi' => (int) $latestTransaction->amount_asuransi,
                    'amount_setor' => (int) $latestTransaction->amount_setor,
                    'amount_denda' => (int) $latestTransaction->amount_denda,
                ]);

                Branch::incrementGadaiPaymentReceipt(
                    $paymentMethod,
                    (int) Auth::user()->branch_id,
                    (int) $amount,
                );

            } elseif ($paymentType === 'partial') {
                $minimumAmount = $isLate ? $loan->minAmountPaymentDendaPerpanjangan() : $loan->minAmountPaymentPerpanjangan();

                $partialPaymentType = $loan->isGoldCollateral()
                    ? ($validated['cicil_emas_type'] ?? 'tidak_perpanjang')
                    : 'perpanjang_tempo';

                $remainingPrincipal = $loan->sisa_pelunasan;
                $amount = $validated['amount'];

                if ($minimumAmount > $amount) {
                    return $abortPayment(
                        'Jumlah pembayaran perpanjangan minimal Rp '.
                        number_format($minimumAmount, 0, ',', '.')
                    );
                }

                if ($remainingPrincipal > 0) {

                    $latestTransaction = $loan
                        ->transactions()
                        ->whereIn('status_pinjaman', ['jatuh tempo', 'tenggang', 'aktif', 'diperpanjang', 'pending'])
                        ->latest()
                        ->firstOrFail();

                    if ($latestTransaction) {

                        if ($latestTransaction->status_pinjaman == 'pending') {
                            return $abortPayment('Masih ada perpanjangan pending. Menentukan perpanjangan sebelumnya terlebih dahulu.');
                        }

                        $latestTransaction->update([
                            'total_bayar' => $amount,
                            'amount_denda' => ($isLate && !$loan->denda_dihapus) ? ($loan->total_pinjaman * $loan->denda_keterlambatan_perpanjangan_percentage / 100) : 0,
                            'amount_setor' => $loan->isGoldCollateral() ? $loan->goldShortfallAmount($isLate) : 0,
                        ]);
                    }

                    $extensionChargeAmount = $loan->extensionChargesAmount($isLate);
                    $goldShortfallAmount = $loan->isGoldCollateral()
                        ? $loan->goldShortfallAmount($isLate)
                        : 0;
                    $principalPaymentAmount = max(
                        0,
                        (int) $amount - (int) $extensionChargeAmount - (int) $goldShortfallAmount
                    );
                    $updatedPrincipalAmount = max(
                        0,
                        (int) $loan->total_pinjaman - $principalPaymentAmount
                    );

                    $transaction = Transaction::create([
                        'branch_id' => $loan->branch_id,
                        'type' => 'perpanjangan',
                        'customer_id' => $loan->customer_id,
                        'loan_id' => $loan->id,
                        'amount_setor' => $goldShortfallAmount,
                        'invoice_date' => now(),
                        'rate_interest' => $loan->tipe_perhitungan_bunga == 'frekuensi' ? $loan->rate_frequency_interest : $loan->rate_loan_interest,
                        'amount_admin' => 0,
                        'amount_pinjaman' => $updatedPrincipalAmount,
                        'total_bayar' => 0,
                        'pawn_scheme_code' => $latestTransaction->pawn_scheme_code,
                        'transfer_book' => $transferBookPath,
                        'partial_payment_type' => $partialPaymentType,
                    ]);

                    $ta = TransactionApproval::create([
                        'transaction_id' => $transaction->id,
                        'branch_id' => $transaction->branch_id,
                        'type' => 'perpanjang',
                        'required_role' => 'Supervisor',
                        'requested_by' => Auth::user()->id,
                        'notes' => 'Permintaan perpanjangan pinjaman',
                    ]);

                    TransactionApprovalAction::create([
                        'transaction_approval_id' => $ta->id,
                        'actor_user_id' => Auth::user()->id,
                        'action' => 'requested',
                    ]);

                }
            } else {
                if (! $loan->isGoldCollateral()) {
                    return $abortPayment('Top up pinjaman hanya tersedia untuk jaminan emas.', 422);
                }

                $topUpBaseAmount = $loan->goldTopUpBaseAmount();
                $topUpChargeAmount = $loan->extensionChargesAmount($isLate) + $topUpAdminAmount;

                if ($topUpBaseAmount <= 0) {
                    return $abortPayment('Top up pinjaman tidak tersedia untuk kondisi harga emas saat ini.', 422);
                }

                if ($topUpBaseAmount < $topUpChargeAmount) {
                    return $abortPayment('Top up pinjaman belum dapat diproses karena total kenaikan emas lebih kecil dari bunga, biaya admin, dan denda yang wajib dibayar terlebih dahulu.', 422);
                }

                $latestTransaction = $loan
                    ->transactions()
                    ->whereIn('status_pinjaman', ['jatuh tempo', 'tenggang', 'aktif', 'diperpanjang', 'pending'])
                    ->latest()
                    ->firstOrFail();

                if ($latestTransaction->status_pinjaman == 'pending') {
                    return $abortPayment('Masih ada perpanjangan pending. Menentukan perpanjangan sebelumnya terlebih dahulu.');
                }

                $latestTransaction->update([
                    'total_bayar' => $topUpChargeAmount,
                ]);

                $transaction = Transaction::create([
                    'branch_id' => $loan->branch_id,
                    'type' => $topUpBaseAmount > 0 ? 'topup' : 'perpanjangan',
                    'customer_id' => $loan->customer_id,
                    'loan_id' => $loan->id,
                    'amount_topup' => $topUpBaseAmount,
                    'invoice_date' => now(),
                    'rate_interest' => $loan->tipe_perhitungan_bunga == 'frekuensi' ? $loan->rate_frequency_interest : $loan->rate_loan_interest,
                    'amount_admin' => $topUpAdminAmount,
                    'amount_pinjaman' => $loan->total_pinjaman + $topUpBaseAmount,
                    'amount_denda' => ($isLate && !$loan->denda_dihapus) ? $loan->extensionLateFineAmount() : 0,
                    'total_bayar' => $topUpChargeAmount,
                    'pawn_scheme_code' => $latestTransaction->pawn_scheme_code,
                    'transfer_book' => $transferBookPath,
                    'partial_payment_type' => $validated['cicil_emas_type'] ?? 'tidak_perpanjang',
                ]);

                $ta = TransactionApproval::create([
                    'transaction_id' => $transaction->id,
                    'branch_id' => $transaction->branch_id,
                    'type' => 'topup',
                    'required_role' => 'Supervisor',
                    'requested_by' => Auth::user()->id,
                    'notes' => 'Permintaan top up pinjaman emas',
                ]);

                TransactionApprovalAction::create([
                    'transaction_approval_id' => $ta->id,
                    'actor_user_id' => Auth::user()->id,
                    'action' => 'requested',
                ]);
            }

            DB::commit();
            $databaseTransactionStarted = false;

            return response()->json([
                'success' => true,
                'message' => $paymentType === 'full'
                        ? 'Pelunasan berhasil.'
                        : ($paymentType === 'topup' ? 'Top up pinjaman berhasil diajukan.' : 'Perpanjangan berhasil diajukan.'),
            ]);
        } catch (\Throwable $e) {
            if ($databaseTransactionStarted) {
                DB::rollBack();
            }

            if ($transferBookPath) {
                Storage::disk('public')->delete($transferBookPath);
            }

            Log::error($e->getMessage());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memproses pembayaran.',
                ],
                500,
            );
        }
    }

    public function history(Request $request)
    {
        $query = Transaction::with([
            'loan.pawnItem',
            'loan',
            'customer.addressDomisili.province',
            'customer.addressDomisili.city',
            'customer.addressDomisili.subdistrict',
            'customer.addressDomisili.village',
            'branch',
            'approval',
        ])->whereHas('loan');

        $transactions = $query->latest()->paginate(20);

        return view(
            'pages.transaksi-gadai.history-transaksi-gadai.index',
            compact('transactions'),
        );
    }

    public function printReceipt(Transaction $transaction)
    {
        // Catat audit print
        TransactionPrintAudit::create([
            'transaction_id' => $transaction->id,
        ]);

        // Load relasi loan + semua detail
        $transaction->load([
            'loan.customer',
            'loan.pawnItem.item.brand.category',
            'loan.pawnItem.goldItem.category',
            'loan.pawnItem.vehicleItem.category',
            'branch',
            'loan.loanPayments',
        ]);

        $loan = $transaction->loan;
        $item = $loan->pawnItem?->item;
        $goldItem = $loan->pawnItem?->goldItem;
        $vehicleItem = $loan->pawnItem?->vehicleItem;

        // Tentukan nama agunan
        $collateralName = $item
            ? trim(($item->brand?->name ? $item->brand->name.' ' : '').$item->name)
            : ($goldItem
                ? $goldItem->name
                : ($vehicleItem
                    ? trim(($vehicleItem->brand ? $vehicleItem->brand.' ' : '').$vehicleItem->name)
                    : '-'));

        // Hitung jumlah print untuk transaksi ini
        $printCount = TransactionPrintAudit::where('transaction_id', $transaction->id)->count();

        return view('pages.transaksi-gadai.receipt', [
            'loan' => $loan,
            'transaction' => $transaction,
            'collateralName' => $collateralName,
            'printCount' => $printCount,
            'loanPayments' => $loan->loanPayments,
        ]);
    }

    public function printRenewalReceipt(Transaction $transaction)
    {
        // Catat audit print
        TransactionPrintAudit::create([
            'transaction_id' => $transaction->id,
        ]);

        // Load relasi loan + semua detail
        $transaction->load([
            'loan.customer',
            'loan.pawnItem.item.brand.category',
            'loan.pawnItem.goldItem.category',
            'loan.pawnItem.vehicleItem.category',
            'branch',
            'loan.loanPayments',
        ]);

        $loan = $transaction->loan;
        $item = $loan->pawnItem?->item;
        $goldItem = $loan->pawnItem?->goldItem;
        $vehicleItem = $loan->pawnItem?->vehicleItem;

        // Tentukan nama agunan
        $collateralName = $item
            ? trim(($item->brand?->name ? $item->brand->name.' ' : '').$item->name)
            : ($goldItem
                ? $goldItem->name
                : ($vehicleItem
                    ? trim(($vehicleItem->brand ? $vehicleItem->brand.' ' : '').$vehicleItem->name)
                    : '-'));

        // Hitung jumlah print untuk transaksi ini
        $printCount = TransactionPrintAudit::where('transaction_id', $transaction->id)->count();

        return view('pages.transaksi-gadai.renewal-receipt', [
            'loan' => $loan,
            'transaction' => $transaction,
            'collateralName' => $collateralName,
            'printCount' => $printCount,
            'loanPayments' => $loan->loanPayments,
        ]);
    }

    public function landingPage(Request $request)
    {
        $loan = null;
        $simulationSchedule = [];

        if ($request->filled('no_sbg')) {
            $loan = Loan::with(['branch', 'customer'])
                ->where('no_sbg', $request->no_sbg)
                ->first();

            if (! $loan) {
                return view('pages.landing.index', [
                    'loan' => null,
                    'simulationSchedule' => [],
                    'notFound' => true,
                ]);
            }

            if ($loan->tipe_perhitungan_bunga === 'frekuensi') {
                $principal = (int) ($loan->total_pinjaman ?? 0);
                $tenorDays = (int) ($loan->loan_period_days ?? 0);
                $frequencyDays = (int) ($loan->frequency_period_days ?? 0);
                $interestRate = (float) ($loan->rate_loan_interest ?? 0);

                $startDate = Carbon::parse($loan->created_at);

                if ($frequencyDays > 0 && $tenorDays > 0) {
                    $selisihHari = $tenorDays % $frequencyDays;
                    $periodCount = (int) floor($tenorDays / $frequencyDays);

                    $interestAmount = $loan->rate_frequency_interest
                        ? (int) round($loan->total_pinjaman * ($loan->rate_frequency_interest / 100))
                        : 0;

                    for ($i = 1; $i <= $periodCount; $i++) {
                        $dueDate = $startDate->copy()->addDays($frequencyDays);

                        $simulationSchedule[] = [
                            'period' => $i,
                            'bunga_frekuensi' => $loan->rate_frequency_interest ?? 0,
                            'period_days' => $frequencyDays,
                            'rate_loan_interest' => $interestRate,
                            'principal' => $principal,
                            'interest' => $interestAmount,
                            'total_interest' => $interestAmount * $i,
                            'repayment' => $principal + $interestAmount,
                            'start_date' => $startDate->toDateString(),
                            'due_date' => $dueDate->toDateString(),
                            'is_past_start' => Carbon::today()->gt($startDate),
                        ];

                        $principal = $principal + $interestAmount;
                        $startDate = $dueDate;
                    }

                    if ($selisihHari > 0) {
                        $dueDate = $startDate->copy()->addDays($selisihHari);

                        $simulationSchedule[] = [
                            'period' => $periodCount + 1,
                            'bunga_frekuensi' => $loan->rate_frequency_interest ?? 0,
                            'period_days' => $selisihHari,
                            'rate_loan_interest' => $interestRate,
                            'principal' => $principal,
                            'total_interest' => $interestAmount * ($periodCount + 1),
                            'interest' => $interestAmount,
                            'repayment' => $principal + $interestAmount,
                            'start_date' => $startDate->toDateString(),
                            'due_date' => $dueDate->toDateString(),
                            'is_past_start' => Carbon::today()->gt($startDate),
                        ];
                    }
                }
            }
        }

        return view('pages.landing.index', compact('loan', 'simulationSchedule'));
    }
}
