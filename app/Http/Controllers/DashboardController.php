<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\BranchLog;
use App\Models\BankNote;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $totalCustomers = Customer::count();

        $branches = Branch::with("location")->get();
        $userBranchData = $user->branch;

        $totalPinjamanJatuhTempo = 0;

        if ($userBranchData) {
            $totalPinjamanJatuhTempo = Loan::where('branch_id', $userBranchData->id)
                ->whereIn('status', ['jatuh tempo', 'tenggang'])
                ->count();
        }

        $bankNotes = BankNote::all();
        $bankNotesKertas = $bankNotes->where("currency", "kertas");
        $bankNotesLogam = $bankNotes->where("currency", "logam");

        $lastClosingLog = null;
        $totalTransactions = 0;

        if ($userBranchData) {
            $totalTransactions = Transaction::where(
                "branch_id",
                $userBranchData->id,
            )->count();

            $lastClosingLog = BranchLog::with("bankNotes")
                ->where("branch_id", $userBranchData->id)
                ->whereNotNull("closing_at")
                ->whereNotNull("closing_balance")
                ->orderByDesc("log_date")
                ->first();
        }

        $latestTransactions = Transaction::where('branch_id', $userBranchData->id)
                                        ->orderBy('created_at', 'desc')
                                        ->take(8)
                                        ->get();

        $user = Auth::user();
        $userBranchData = $user->branch;

        $branchId = $request->input('branch_id');

        $dataAktif = Loan::with([
                'customer',
                'branch.location',
                'creator',
                'pawnItem.item',
                'pawnItem.goldItem',
                'pawnItem.vehicleItem',
            ])
            ->when(! $user->hasAnyRole(['Admin', 'Supervisor', 'Superadmin']), function ($query) use ($userBranchData) {
                return $query->where('branch_id', $userBranchData->id);
            })
             ->when($branchId && $branchId !== 'all', function ($query) use ($branchId) {
                return $query->where('branch_id', $branchId);
            })
            ->whereIn('status', ['aktif', 'jatuh tempo', 'tenggang', 'diperpanjang'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $openingTime = $lastClosingLog ? Carbon::parse($lastClosingLog->log_date)->format('d/m/Y H:i') : 'N/A';

        $initialBalance = $lastClosingLog ? $lastClosingLog->opening_balance : 0;

        $totalPembayaranMasuk = Transaction::where('branch_id', $userBranchData->id)
            ->whereDate('invoice_date', Carbon::today())
            ->whereIn('status_pinjaman', ['diperpanjang', 'lunas'])
            ->sum('total_bayar');

        $totalPinjamanKeluar = Transaction::where('branch_id', $userBranchData->id)
            ->whereDate('invoice_date', Carbon::today())
            ->where('type', 'pinjaman')
            ->sum('amount_pinjaman');

        $jumlahPembayaran = Transaction::where('branch_id', $userBranchData->id)
            ->whereDate('invoice_date', Carbon::today())
            ->whereIn('status_pinjaman', ['diperpanjang', 'lunas'])
            ->count();

        $jumlahPinjaman = Transaction::where('branch_id', $userBranchData->id)
            ->whereDate('invoice_date', Carbon::today())
            ->where('type', 'pinjaman')
            ->count();

        $branches = Branch::all();

        return view(
            "pages.dashboard.index",
            compact(
                "branches",
                "userBranchData",
                "bankNotesKertas",
                "bankNotesLogam",
                "bankNotes",
                "lastClosingLog",
                "totalCustomers",
                "totalTransactions",
                "latestTransactions",
                'openingTime',
                'initialBalance',
                'totalPembayaranMasuk',
                'totalPinjamanKeluar',
                'jumlahPembayaran',
                'jumlahPinjaman',
                'dataAktif',
                'branches',
                'userBranchData',
                'totalPinjamanJatuhTempo',
            ),
        );
    }

    public function indexJatuhTempo()
    {
        $userBranchData = auth()->user()->branch;

        $today = Carbon::today();
        $threeDaysFromNow = Carbon::today()->addDays(3);

        $dataJatuhTempo = Loan::with([
                'customer.addressDomisili.village',
                'customer.addressDomisili.subdistrict',
                'customer.addressDomisili.city',
                'customer.addressDomisili.province',
                'branch',
                'pawnItem.item',
                'pawnItem.goldItem',
                'pawnItem.vehicleItem',
            ])
            ->where('branch_id', $userBranchData->id)
            ->where(function ($query) use ($today, $threeDaysFromNow) {
                $query
                    // ->where(function ($q) use ($today, $threeDaysFromNow) {
                    //     $q->where('status', 'aktif')
                    //         ->whereDate('jatuh_tempo', '>=', $today)
                    //         ->whereDate('jatuh_tempo', '<=', $threeDaysFromNow);
                    // })

                    ->Where('status', 'jatuh tempo')

                    ->orWhere('status', 'tenggang');
            })
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        return view('pages.transaksi-gadai.transaksi-jatuh-tempo', compact('dataJatuhTempo'));
    }
}
