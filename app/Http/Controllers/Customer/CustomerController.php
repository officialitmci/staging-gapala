<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerJob;
use App\Models\Province;
use App\Models\City;
use App\Models\Subdistrict;
use App\Models\Village;
use App\Models\Address;
use App\Models\Loan;
use App\Models\Transaction;
use App\Models\CustomerKualitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $reminderDays = (int) $request->query("reminder_days", 3);
        $reminderDays = min(max($reminderDays, 1), 90);
        $loanReminder = (string) $request->query("loan_reminder", "");

        $filters = [
            "q" => trim((string) $request->query("q", "")),
            "name" => trim((string) $request->query("name", "")),
            "cif" => trim((string) $request->query("cif", "")),
            "nik" => trim((string) $request->query("nik", "")),
            "loan_reminder" => $loanReminder === "due" ? "tenggang" : $loanReminder,
            "reminder_days" => $reminderDays,
        ];

        $today = Carbon::today();
        $reminderLimit = $today->copy()->addDays($reminderDays);

        $customers = Customer::query()
            ->with([
                "loans" => function ($query) use ($today, $reminderLimit) {
                    $query
                        ->select([
                            "id",
                            "customer_id",
                            "no_sbg",
                            "status",
                            "jatuh_tempo",
                            "tanggal_lelang",
                            "total_pelunasan",
                        ])
                        ->where(function ($loanQuery) use ($today, $reminderLimit) {
                            $loanQuery
                                ->whereDate("jatuh_tempo", "<=", $today)
                                ->orWhereBetween("jatuh_tempo", [
                                    $today->copy()->addDay()->toDateString(),
                                    $reminderLimit->toDateString(),
                                ])
                                ->orWhereDate("tanggal_lelang", "<=", $today)
                                ->orWhereBetween("tanggal_lelang", [
                                    $today->copy()->addDay()->toDateString(),
                                    $reminderLimit->toDateString(),
                                ]);
                        })
                        ->orderBy("jatuh_tempo")
                        ->orderBy("tanggal_lelang");
                },
            ])
            ->when($filters["q"] !== "", function ($query) use ($filters) {
                $search = $filters["q"];

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where("name", "like", "%{$search}%")
                        ->orWhere("cif", "like", "%{$search}%")
                        ->orWhere("nik", "like", "%{$search}%")
                        ->orWhereHas("loans", function ($loanQuery) use ($search) {
                            $loanQuery->where("no_sbg", "like", "%{$search}%");
                        });
                });
            })
            ->when($filters["name"] !== "", function ($query) use ($filters) {
                $query->where("name", "like", "%" . $filters["name"] . "%");
            })
            ->when($filters["cif"] !== "", function ($query) use ($filters) {
                $query->where("cif", "like", "%" . $filters["cif"] . "%");
            })
            ->when($filters["nik"] !== "", function ($query) use ($filters) {
                $query->where("nik", "like", "%" . $filters["nik"] . "%");
            })
            ->when($filters["loan_reminder"] !== "", function ($query) use ($filters, $today, $reminderLimit) {
                $query->whereHas("loans", function ($loanQuery) use ($filters, $today, $reminderLimit) {
                    $this->applyLoanReminderFilter(
                        $loanQuery,
                        $filters["loan_reminder"],
                        $today,
                        $reminderLimit,
                    );
                });
            })
            ->orderBy("created_at", "desc")
            ->paginate(10)
            ->withQueryString();

        // Get current user's branch status
        $branchStatus = "open";
        if (Auth::check() && Auth::user()->branch) {
            $branchStatus = Auth::user()->branch->status;
        }

        return view(
            "pages.customer.index",
            compact("customers", "branchStatus", "filters"),
        );
    }

    private function applyLoanReminderFilter($query, string $filter, Carbon $today, Carbon $reminderLimit): void
    {
        match ($filter) {
            "due_soon" => $query
                ->whereIn("status", ["aktif", "diperpanjang"])
                ->whereBetween("jatuh_tempo", [
                    $today->copy()->addDay()->toDateString(),
                    $reminderLimit->toDateString(),
                ]),
            "tenggang" => $query
                ->where("status", "tenggang")
                ->whereDate("jatuh_tempo", "<", $today),
            "auction_soon" => $query->whereBetween("tanggal_lelang", [
                $today->copy()->addDay()->toDateString(),
                $reminderLimit->toDateString(),
            ]),
            "auction_due" => $query->where(function ($subQuery) use ($today) {
                $subQuery
                    ->whereDate("tanggal_lelang", "<=", $today)
                    ->orWhereIn("status", ["lelang", "dilelang"]);
            }),
            default => null,
        };
    }

    public function show(Request $request, Customer $customer)
    {
        $customer = Customer::with([
            "addressKtp.province",
            "addressKtp.city",
            "addressKtp.subdistrict",
            "addressKtp.village",
            "addressDomisili.province",
            "addressDomisili.city",
            "addressDomisili.subdistrict",
            "addressDomisili.village",
            "creator",
            "updater",
            "pekerjaan",
            "kualitas.loan:id,no_sbg",
            "kualitas.rewritenBy:id,name",
            "customerKualitas" => function ($query) {
                $query->with([
                    "loan:id,no_sbg",
                    "rewritenBy:id,name",
                ])->latest();
            },
        ])->findOrFail($customer->id);

        $allowedSorts = ["tanggal_pinjaman", "status", "total_amount"];
        $sort = $request->query("sort", "tanggal_pinjaman");
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = "tanggal_pinjaman";
        }

        $direction = strtolower((string) $request->query("direction", "desc"));
        if (!in_array($direction, ["asc", "desc"], true)) {
            $direction = "desc";
        }

        $loans = Loan::query()
            ->select([
                "id",
                "status",
                "no_sbg",
                "tanggal_pinjaman",
                "jatuh_tempo",
                "tanggal_lelang",
                "loan_period_days",
                "total_pinjaman",
                "total_pelunasan",
                "pawn_item_id",
                "is_cash",
                'total_awal_pinjaman'
            ])
            ->where("customer_id", $customer->id)
            ->with([
                "pawnItem.item.brand",
                "pawnItem.goldItem.category",
                "pawnItem.vehicleItem",
                "loanBankNotes.bankNote",
                "sbgAudits.printerBy",
                "latestRejectedApproval:transaction_approvals.id,transaction_approvals.transaction_id,transaction_approvals.rejection_reason,transaction_approvals.notes,transaction_approvals.rejected_at",
            ])
            ->orderBy($sort, $direction)
            ->orderBy("id", "desc")
            ->paginate(20)
            ->withQueryString();

        $totalTransaksi = Transaction::where(
            "customer_id",
            $customer->id,
        )->count();

        $totalPinjamanAktif = Loan::where("customer_id", $customer->id)
            ->where("status", "!=", "aktif")
            ->sum("total_pelunasan");

        $branchStatus = "open";
        if (Auth::check() && Auth::user()->branch) {
            $branchStatus = Auth::user()->branch->status;
        }

        $customerJobs = CustomerJob::orderBy("name")->get();
        $provinces = Province::orderBy("name")->get();

        $sumberPenghasilanOptions = Customer::query()
            ->select("sumber_penghasilan")
            ->whereNotNull("sumber_penghasilan")
            ->where("sumber_penghasilan", "!=", "")
            ->distinct()
            ->orderBy("sumber_penghasilan")
            ->pluck("sumber_penghasilan")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $penghasilanOptions = Customer::query()
            ->select("penghasilan")
            ->whereNotNull("penghasilan")
            ->where("penghasilan", "!=", "")
            ->distinct()
            ->orderBy("penghasilan")
            ->pluck("penghasilan")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $tujuanGadaiOptions = Customer::query()
            ->select("tujuan_gadai")
            ->whereNotNull("tujuan_gadai")
            ->where("tujuan_gadai", "!=", "")
            ->distinct()
            ->orderBy("tujuan_gadai")
            ->pluck("tujuan_gadai")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $cities = collect();
        $subdistricts = collect();
        $villages = collect();

        if ($customer->addressKtp) {
            $ktpProvinceCode = Province::where(
                "id",
                $customer->addressKtp->province_id,
            )->value("code");

            if ($ktpProvinceCode) {
                $cities = City::where("province_code", $ktpProvinceCode)
                    ->orderBy("name")
                    ->get();
            }

            $cityCode = City::where(
                "id",
                $customer->addressKtp->city_id,
            )->value("code");

            if ($cityCode) {
                $subdistricts = Subdistrict::where("city_code", $cityCode)
                    ->orderBy("name")
                    ->get();
            }

            $subdistrictCode = Subdistrict::where(
                "id",
                $customer->addressKtp->subdistrict_id,
            )->value("code");

            if ($subdistrictCode) {
                $villages = Village::where("subdistrict_code", $subdistrictCode)
                    ->orderBy("name")
                    ->get();
            }
        }

        $domCities = collect();
        $domSubdistricts = collect();
        $domVillages = collect();

        if ($customer->addressDomisili) {
            $domProvinceCode = optional($customer->addressDomisili->province)
                ->code;

            if ($domProvinceCode) {
                $domCities = City::where("province_code", $domProvinceCode)
                    ->orderBy("name")
                    ->get();
            }

            $domCityCode = City::where(
                "id",
                $customer->addressDomisili->city_id,
            )->value("code");

            if ($domCityCode) {
                $domSubdistricts = Subdistrict::where("city_code", $domCityCode)
                    ->orderBy("name")
                    ->get();
            }

            $domSubdistrictCode = Subdistrict::where(
                "id",
                $customer->addressDomisili->subdistrict_id,
            )->value("code");

            if ($domSubdistrictCode) {
                $domVillages = Village::where(
                    "subdistrict_code",
                    $domSubdistrictCode,
                )
                    ->orderBy("name")
                    ->get();
            }
        }

        return view("pages.customer.detail", [
            "customer" => $customer,
            "loans" => $loans,
            "totalTransaksi" => $totalTransaksi,
            "totalPinjamanAktif" => $totalPinjamanAktif,
            "branchStatus" => $branchStatus,
            "customerJobs" => $customerJobs,
            "provinces" => $provinces,

            "sumberPenghasilanOptions" => $sumberPenghasilanOptions,
            "penghasilanOptions" => $penghasilanOptions,
            "tujuanGadaiOptions" => $tujuanGadaiOptions,
            "cities" => $cities,
            "subdistricts" => $subdistricts,
            "villages" => $villages,
            "domCities" => $domCities,
            "domSubdistricts" => $domSubdistricts,
            "domVillages" => $domVillages,
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            // Customer basic fields
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
            'ktp_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal_lahir' => 'required|date',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'penghasilan' => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|string|max:255',
            'tujuan_gadai' => 'nullable|string|max:255',
            'sumber_penghasilan' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'sektor_pekerjaan' => 'nullable|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'name_kontak_darurat' => 'nullable|string|max:255',
            'phone_kontak_darurat' => 'nullable|string|max:255',
            'hubungan_kontak_darurat' => 'nullable|string|max:255',

            // KTP Address fields
            'address_ktp_province_id' => 'nullable|integer|exists:provinces,id',
            'address_ktp_city_id' => 'nullable|integer|exists:cities,id',
            'address_ktp_subdistrict_id' => 'nullable|integer|exists:subdistricts,id',
            'address_ktp_village_id' => 'nullable|integer|exists:villages,id',
            'address_ktp_house_number' => 'nullable|string|max:255',
            'address_ktp_postal_code' => 'nullable|string|max:10',

            // Domisili Address fields
            'address_domisili_province_id' => 'nullable|integer|exists:provinces,id',
            'address_domisili_city_id' => 'nullable|integer|exists:cities,id',
            'address_domisili_subdistrict_id' => 'nullable|integer|exists:subdistricts,id',
            'address_domisili_village_id' => 'nullable|integer|exists:villages,id',
            'address_domisili_house_number' => 'nullable|string|max:255',
            'address_domisili_postal_code' => 'nullable|string|max:10',

            // Checkbox
            'same_as_ktp' => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($request, $customer, $validated) {
            // Cegah submit perubahan baru kalau masih ada perubahan yang menunggu approval
            if ($customer->approval_status === 'pending' && !empty($customer->pending_data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer ini masih memiliki perubahan yang menunggu approval.',
                ], 422);
            }

            // === same_as_ktp logic (tetap dipertahankan) ===
            $sameAs = (bool) ($validated['same_as_ktp'] ?? false);

            if ($sameAs) {
                $validated['address_domisili_province_id'] = $validated['address_ktp_province_id'] ?? null;
                $validated['address_domisili_city_id'] = $validated['address_ktp_city_id'] ?? null;
                $validated['address_domisili_subdistrict_id'] = $validated['address_ktp_subdistrict_id'] ?? null;
                $validated['address_domisili_village_id'] = $validated['address_ktp_village_id'] ?? null;
                $validated['address_domisili_house_number'] = $validated['address_ktp_house_number'] ?? '';
                $validated['address_domisili_postal_code'] = $validated['address_ktp_postal_code'] ?? '';
            }

            // === Upload KTP file ke pending_path_ktp, bukan path_ktp utama ===
            $pendingKtpPath = $customer->pending_path_ktp;

            if ($request->hasFile('ktp_file')) {
                $file = $request->file('ktp_file');

                // hapus pending file lama kalau ada
                if (!empty($customer->pending_path_ktp)) {
                    Storage::disk('public')->delete($customer->pending_path_ktp);
                }

                $filename = 'pending_ktp_' . $customer->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $pendingKtpPath = $file->storeAs('ktp/pending', $filename, 'public');
            }

            // === Simpan semua perubahan ke pending_data ===
            $pendingData = [
                'customer' => [
                    'name' => $validated['name'],
                    'nik' => $validated['nik'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'] ?? null,
                    'pekerjaan' => $validated['pekerjaan'] ?? null,
                    'penghasilan' => $validated['penghasilan'] ?? null,
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'tujuan_gadai' => $validated['tujuan_gadai'] ?? null,
                    'sumber_penghasilan' => $validated['sumber_penghasilan'] ?? null,
                    'jabatan' => $validated['jabatan'] ?? '',
                    'sektor_pekerjaan' => $validated['sektor_pekerjaan'] ?? '',
                    'nama_perusahaan' => $validated['nama_perusahaan'] ?? '',
                    'alamat_perusahaan' => $validated['alamat_perusahaan'] ?? '',
                    'name_kontak_darurat' => $validated['name_kontak_darurat'] ?? '',
                    'phone_kontak_darurat' => $validated['phone_kontak_darurat'] ?? '',
                    'hubungan_kontak_darurat' => $validated['hubungan_kontak_darurat'] ?? 'Lainnya',
                ],
                'address_ktp' => [
                    'province_id' => $validated['address_ktp_province_id'] ?? null,
                    'city_id' => $validated['address_ktp_city_id'] ?? null,
                    'subdistrict_id' => $validated['address_ktp_subdistrict_id'] ?? null,
                    'village_id' => $validated['address_ktp_village_id'] ?? null,
                    'nomer_rumah' => $validated['address_ktp_house_number'] ?? '',
                    'postal_code' => $validated['address_ktp_postal_code'] ?? '',
                ],
                'address_domisili' => [
                    'province_id' => $validated['address_domisili_province_id'] ?? null,
                    'city_id' => $validated['address_domisili_city_id'] ?? null,
                    'subdistrict_id' => $validated['address_domisili_subdistrict_id'] ?? null,
                    'village_id' => $validated['address_domisili_village_id'] ?? null,
                    'nomer_rumah' => $validated['address_domisili_house_number'] ?? '',
                    'postal_code' => $validated['address_domisili_postal_code'] ?? '',
                ],
                'same_as_ktp' => $sameAs,
            ];

            // === Update hanya status approval + pending data ===
            $customer->update([
                'approval_status' => 'pending',
                'approved_at' => null,
                'approved_by' => null,
                'rejection_reason' => null,
                'pending_data' => $pendingData,
                'pending_path_ktp' => $pendingKtpPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Perubahan data customer berhasil diajukan dan menunggu persetujuan.',
            ]);
        });
    }

    public function updateKualitas(Request $request, Customer $customer)
    {
        if (! Auth::user()?->hasAnyRole(["Superadmin", "Admin"])) {
            return response()->json([
                "success" => false,
                "message" => "Anda tidak memiliki hak untuk mengubah kualitas customer.",
            ], 403);
        }

        $validated = $request->validate([
            "kualitas" => [
                "required",
                "string",
                "in:Lancar,Dalam Perhatian Khusus,Kurang Lancar,Diragukan,Macet",
            ],
        ]);

        return DB::transaction(function () use ($customer, $validated) {
            CustomerKualitas::create([
                "customer_id" => $customer->id,
                "loan_id" => null,
                "rewriten_by" => Auth::id(),
                "kualitas" => $validated["kualitas"],
            ]);

            Loan::where("customer_id", $customer->id)->update([
                "is_rewriten_kualitas" => true,
            ]);

            return response()->json([
                "success" => true,
                "message" => "Kualitas customer berhasil diperbarui.",
            ]);
        });
    }

    public function cities(Request $request)
    {
        $provinceId = (int) $request->query("province_id");
        if (!$provinceId) {
            return response()->json([]);
        }

        $provinceCode = Province::where("id", $provinceId)->value("code");
        if (!$provinceCode) {
            return response()->json([]);
        }

        $cities = City::where("province_code", $provinceCode)
            ->orderBy("name")
            ->get(["id", "name"]);

        return response()->json($cities);
    }

    public function subdistricts(Request $request)
    {
        $cityId = (int) $request->query("city_id");
        if (!$cityId) {
            return response()->json([]);
        }

        $cityCode = City::where("id", $cityId)->value("code");
        if (!$cityCode) {
            return response()->json([]);
        }

        $subs = Subdistrict::where("city_code", $cityCode)
            ->orderBy("name")
            ->get(["id", "name"]);

        return response()->json($subs);
    }

    public function villages(Request $request)
    {
        $subdistrictId = (int) $request->query("subdistrict_id");
        if (!$subdistrictId) {
            return response()->json([]);
        }

        $subdistrictCode = Subdistrict::where("id", $subdistrictId)->value(
            "code",
        );
        if (!$subdistrictCode) {
            return response()->json([]);
        }

        $villages = Village::where("subdistrict_code", $subdistrictCode)
            ->orderBy("name")
            ->get(["id", "name"]);

        return response()->json($villages);
    }

    public function waitingIndex(Request $request)
    {
        $filters = [
            'status' => $request->get('status', 'pending'),
            'q' => $request->get('q', ''),
            'date_from' => $request->get('date_from', ''),
            'date_to' => $request->get('date_to', ''),
        ];

        $query = Customer::with([
            'creator',
            'updater',
        ])->whereNotNull('pending_data');

        if ($filters['status'] !== 'all') {
            $query->where('approval_status', $filters['status']);
        }

        if (!empty($filters['q'])) {
            $q = $filters['q'];

            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('name', 'like', '%' . $q . '%')
                    ->orWhere('cif', 'like', '%' . $q . '%')
                    ->orWhere('nik', 'like', '%' . $q . '%')
                    ->orWhere('phone', 'like', '%' . $q . '%');
            });
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('updated_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('updated_at', '<=', $filters['date_to']);
        }

        $approvals = $query
            ->orderByDesc('updated_at')
            ->paginate(10);

        // siapkan data pending agar gampang dipakai di blade
        $approvals->getCollection()->transform(function ($item) {
            $pendingCustomer = data_get($item->pending_data, 'customer', []);

            $item->pending_customer_name = $pendingCustomer['name'] ?? $item->name;
            $item->pending_customer_nik = $pendingCustomer['nik'] ?? $item->nik;
            $item->pending_customer_phone = $pendingCustomer['phone'] ?? $item->phone;
            $item->pending_customer_email = $pendingCustomer['email'] ?? $item->email;

            return $item;
        });

        return view('pages.customer.approval.index', compact('approvals', 'filters'));
    }

    public function waitingShow(Request $request, Customer $customer)
    {
        $customer = Customer::with([
            "addressKtp.province",
            "addressKtp.city",
            "addressKtp.subdistrict",
            "addressKtp.village",
            "addressDomisili.province",
            "addressDomisili.city",
            "addressDomisili.subdistrict",
            "addressDomisili.village",
            "creator",
            "updater",
            "pekerjaan",
            "kualitas",
        ])
            ->whereNotNull("pending_data")
            ->findOrFail($customer->id);

        $allowedSorts = ["tanggal_pinjaman", "status", "total_amount"];
        $sort = $request->query("sort", "tanggal_pinjaman");
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = "tanggal_pinjaman";
        }

        $direction = strtolower((string) $request->query("direction", "desc"));
        if (!in_array($direction, ["asc", "desc"], true)) {
            $direction = "desc";
        }

        $loans = Loan::query()
            ->select([
                "id",
                "status",
                "no_sbg",
                "tanggal_pinjaman",
                "jatuh_tempo",
                "total_pinjaman",
                "total_pelunasan",
                "pawn_item_id",
                "is_cash",
                "total_awal_pinjaman",
            ])
            ->where("customer_id", $customer->id)
            ->with([
                "pawnItem.item.brand",
                "pawnItem.goldItem.category",
                "loanBankNotes.bankNote",
                "sbgAudits.printerBy",
            ])
            ->orderBy($sort, $direction)
            ->orderBy("id", "desc")
            ->paginate(20)
            ->withQueryString();

        $totalTransaksi = Transaction::where("customer_id", $customer->id)->count();

        $totalPinjamanAktif = Loan::where("customer_id", $customer->id)
            ->where("status", "!=", "aktif")
            ->sum("total_pelunasan");

        $branchStatus = "open";
        if (Auth::check() && Auth::user()->branch) {
            $branchStatus = Auth::user()->branch->status;
        }

        $customerJobs = CustomerJob::orderBy("name")->get();
        $provinces = Province::orderBy("name")->get();

        $sumberPenghasilanOptions = Customer::query()
            ->select("sumber_penghasilan")
            ->whereNotNull("sumber_penghasilan")
            ->where("sumber_penghasilan", "!=", "")
            ->distinct()
            ->orderBy("sumber_penghasilan")
            ->pluck("sumber_penghasilan")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $penghasilanOptions = Customer::query()
            ->select("penghasilan")
            ->whereNotNull("penghasilan")
            ->where("penghasilan", "!=", "")
            ->distinct()
            ->orderBy("penghasilan")
            ->pluck("penghasilan")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $tujuanGadaiOptions = Customer::query()
            ->select("tujuan_gadai")
            ->whereNotNull("tujuan_gadai")
            ->where("tujuan_gadai", "!=", "")
            ->distinct()
            ->orderBy("tujuan_gadai")
            ->pluck("tujuan_gadai")
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== "")
            ->values();

        $cities = collect();
        $subdistricts = collect();
        $villages = collect();

        if ($customer->addressKtp) {
            $ktpProvinceCode = Province::where(
                "id",
                $customer->addressKtp->province_id,
            )->value("code");

            if ($ktpProvinceCode) {
                $cities = City::where("province_code", $ktpProvinceCode)
                    ->orderBy("name")
                    ->get();
            }

            $cityCode = City::where(
                "id",
                $customer->addressKtp->city_id,
            )->value("code");

            if ($cityCode) {
                $subdistricts = Subdistrict::where("city_code", $cityCode)
                    ->orderBy("name")
                    ->get();
            }

            $subdistrictCode = Subdistrict::where(
                "id",
                $customer->addressKtp->subdistrict_id,
            )->value("code");

            if ($subdistrictCode) {
                $villages = Village::where("subdistrict_code", $subdistrictCode)
                    ->orderBy("name")
                    ->get();
            }
        }

        $domCities = collect();
        $domSubdistricts = collect();
        $domVillages = collect();

        if ($customer->addressDomisili) {
            $domProvinceCode = optional($customer->addressDomisili->province)->code;

            if ($domProvinceCode) {
                $domCities = City::where("province_code", $domProvinceCode)
                    ->orderBy("name")
                    ->get();
            }

            $domCityCode = City::where(
                "id",
                $customer->addressDomisili->city_id,
            )->value("code");

            if ($domCityCode) {
                $domSubdistricts = Subdistrict::where("city_code", $domCityCode)
                    ->orderBy("name")
                    ->get();
            }

            $domSubdistrictCode = Subdistrict::where(
                "id",
                $customer->addressDomisili->subdistrict_id,
            )->value("code");

            if ($domSubdistrictCode) {
                $domVillages = Village::where(
                    "subdistrict_code",
                    $domSubdistrictCode,
                )
                    ->orderBy("name")
                    ->get();
            }
        }

        $pendingCustomer = data_get($customer->pending_data, "customer", []);
        $pendingAddressKtp = data_get($customer->pending_data, "address_ktp", []);
        $pendingAddressDomisili = data_get($customer->pending_data, "address_domisili", []);
        $sameAsKtp = (bool) data_get($customer->pending_data, "same_as_ktp", false);

        return view("pages.customer.approval.detail", [
            "customer" => $customer,
            "loans" => $loans,
            "totalTransaksi" => $totalTransaksi,
            "totalPinjamanAktif" => $totalPinjamanAktif,
            "branchStatus" => $branchStatus,
            "customerJobs" => $customerJobs,
            "provinces" => $provinces,

            "sumberPenghasilanOptions" => $sumberPenghasilanOptions,
            "penghasilanOptions" => $penghasilanOptions,
            "tujuanGadaiOptions" => $tujuanGadaiOptions,
            "cities" => $cities,
            "subdistricts" => $subdistricts,
            "villages" => $villages,
            "domCities" => $domCities,
            "domSubdistricts" => $domSubdistricts,
            "domVillages" => $domVillages,

            "pendingCustomer" => $pendingCustomer,
            "pendingAddressKtp" => $pendingAddressKtp,
            "pendingAddressDomisili" => $pendingAddressDomisili,
            "sameAsKtp" => $sameAsKtp,
        ]);
    }

    public function approve(Customer $customer)
    {
        if ($customer->approval_status !== 'pending' || empty($customer->pending_data)) {
            return redirect()
                ->route('customer-approval.index')
                ->with('error', 'Data approval tidak ditemukan atau sudah diproses.');
        }

        DB::beginTransaction();

        try {
            $pendingData = $customer->pending_data;

            // update data utama customer
            $customerData = data_get($pendingData, 'customer', []);

            $customer->update([
                'name' => $customerData['name'] ?? $customer->name,
                'nik' => $customerData['nik'] ?? $customer->nik,
                'tanggal_lahir' => $customerData['tanggal_lahir'] ?? $customer->tanggal_lahir,
                'phone' => $customerData['phone'] ?? $customer->phone,
                'email' => $customerData['email'] ?? $customer->email,
                'pekerjaan' => $customerData['pekerjaan'] ?? $customer->pekerjaan,
                'penghasilan' => $customerData['penghasilan'] ?? $customer->penghasilan,
                'jenis_kelamin' => $customerData['jenis_kelamin'] ?? $customer->jenis_kelamin,
                'tujuan_gadai' => $customerData['tujuan_gadai'] ?? $customer->tujuan_gadai,
                'sumber_penghasilan' => $customerData['sumber_penghasilan'] ?? $customer->sumber_penghasilan,
                'jabatan' => $customerData['jabatan'] ?? $customer->jabatan,
                'sektor_pekerjaan' => $customerData['sektor_pekerjaan'] ?? $customer->sektor_pekerjaan,
                'nama_perusahaan' => $customerData['nama_perusahaan'] ?? $customer->nama_perusahaan,
                'alamat_perusahaan' => $customerData['alamat_perusahaan'] ?? $customer->alamat_perusahaan,
                'name_kontak_darurat' => $customerData['name_kontak_darurat'] ?? $customer->name_kontak_darurat,
                'phone_kontak_darurat' => $customerData['phone_kontak_darurat'] ?? $customer->phone_kontak_darurat,
                'hubungan_kontak_darurat' => $customerData['hubungan_kontak_darurat'] ?? $customer->hubungan_kontak_darurat,
                'is_new' => false,
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'rejection_reason' => null,
            ]);

            // update file KTP jika ada pending file
            if (!empty($customer->pending_path_ktp)) {
                if (!empty($customer->path_ktp)) {
                    Storage::disk('public')->delete($customer->path_ktp);
                }

                $customer->update([
                    'path_ktp' => $customer->pending_path_ktp,
                ]);
            }

            // update alamat KTP
            $pendingAddressKtp = data_get($pendingData, 'address_ktp', []);
            if ($customer->addressKtp && !empty($pendingAddressKtp)) {
                $customer->addressKtp->update([
                    'province_id' => $pendingAddressKtp['province_id'] ?? null,
                    'city_id' => $pendingAddressKtp['city_id'] ?? null,
                    'subdistrict_id' => $pendingAddressKtp['subdistrict_id'] ?? null,
                    'village_id' => $pendingAddressKtp['village_id'] ?? null,
                    'nomer_rumah' => $pendingAddressKtp['nomer_rumah'] ?? '',
                    'postal_code' => $pendingAddressKtp['postal_code'] ?? '',
                ]);
            }

            // guard: kalau address_ktp_id dan address_domisili_id sama, pecah dulu
            if ($customer->addressKtp && $customer->addressDomisili) {
                if ((int) $customer->address_ktp_id === (int) $customer->address_domisili_id) {
                    $newDom = $customer->addressDomisili->replicate();
                    $newDom->save();

                    $customer->update([
                        'address_domisili_id' => $newDom->id,
                    ]);

                    $customer->refresh();
                }
            }

            // update alamat domisili
            $pendingAddressDomisili = data_get($pendingData, 'address_domisili', []);
            if ($customer->addressDomisili && !empty($pendingAddressDomisili)) {
                $customer->addressDomisili->update([
                    'province_id' => $pendingAddressDomisili['province_id'] ?? null,
                    'city_id' => $pendingAddressDomisili['city_id'] ?? null,
                    'subdistrict_id' => $pendingAddressDomisili['subdistrict_id'] ?? null,
                    'village_id' => $pendingAddressDomisili['village_id'] ?? null,
                    'nomer_rumah' => $pendingAddressDomisili['nomer_rumah'] ?? '',
                    'postal_code' => $pendingAddressDomisili['postal_code'] ?? '',
                ]);
            }

            // bersihkan pending
            $customer->update([
                'pending_data' => null,
                'pending_path_ktp' => null,
            ]);

            DB::commit();

            return redirect()
                ->route('customer-approval.index')
                ->with('success', 'Perubahan data customer berhasil disetujui.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()
                ->route('customer-approval.index')
                ->with('error', 'Gagal menyetujui perubahan customer: ' . $th->getMessage());
        }
    }

    public function reject(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($customer->approval_status !== 'pending' || empty($customer->pending_data)) {
            return redirect()
                ->route('customer-approval.index')
                ->with('error', 'Data approval tidak ditemukan atau sudah diproses.');
        }

        try {
            if (!empty($customer->pending_path_ktp)) {
                Storage::disk('public')->delete($customer->pending_path_ktp);
            }

            $customer->update([
                'approval_status' => 'rejected',
                'approved_at' => null,
                'approved_by' => auth()->id(),
                'rejection_reason' => $validated['rejection_reason'],
                'pending_data' => null,
                'pending_path_ktp' => null,
            ]);

            return redirect()
                ->route('customer-approval.index')
                ->with('success', 'Perubahan data customer berhasil ditolak.');
        } catch (\Throwable $th) {
            return redirect()
                ->route('customer-approval.index')
                ->with('error', 'Gagal menolak perubahan customer: ' . $th->getMessage());
        }
    }
}
