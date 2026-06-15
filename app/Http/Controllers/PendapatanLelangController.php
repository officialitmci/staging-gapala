<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\FinancialApproval;
use App\Models\ItemAuction;
use App\Models\AuctionProfit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class PendapatanLelangController extends Controller
{
    public function index()
    {
        $branches = Branch::with(['itemAuctions' => function ($query) {
            $query->select('id', 'branch_id', 'status', 'total_pelunasan')->whereIn('status', ['terjual', 'ditebus']);
        }])->orderBy('created_at', 'asc')->get();

        $itemAuctions = ItemAuction::with(['pawnItem.item', 'pawnItem.goldItem', 'pawnItem.vehicleItem'])
            ->orderBy('created_at', 'desc')
            ->get();

        $itemAuctions = $itemAuctions->map(function ($auction) {
            $auction->item_name = $this->getItemName($auction->pawnItem);
            $auction->item_type = $this->getItemType($auction->pawnItem);

            return $auction;
        });

        $itemAuctionTotal = ItemAuction::whereIn('status', ['terjual', 'ditebus'])->sum('total_pelunasan');
        $amountKelebihanTotal = AuctionProfit::whereIn('status', ['frozen'])->sum('amount_kelebihan');

        return view('pages.lelang.pendapatan-lelang.index', compact('branches', 'itemAuctions', 'itemAuctionTotal', 'amountKelebihanTotal'));
    }

    private function getItemName($pawnItem)
    {
        if (! $pawnItem) {
            return 'Item tidak tersedia';
        }

        if ($pawnItem->vehicleItem) {
            return $pawnItem->vehicleItem->brand.' '.$pawnItem->vehicleItem->name;
        }

        if ($pawnItem->goldItem) {
            return $pawnItem->goldItem->name;
        }

        if ($pawnItem->item) {
            return $pawnItem->item->name;
        }

        return 'Item tidak dikenali';
    }

    private function getItemType($pawnItem)
    {
        if (! $pawnItem) {
            return 'unknown';
        }

        if ($pawnItem->vehicleItem) {
            return 'vehicle';
        }

        if ($pawnItem->goldItem) {
            return 'gold';
        }

        if ($pawnItem->item) {
            return 'general';
        }

        return 'unknown';
    }

    public function show($branchId)
    {
        $branch = Branch::with(['itemAuctions' => function ($query) {
            $query->sum('harga_terjual');
        }])->findOrFail($branchId);

        $totalPendapatanLelangUnrealized = $branch->getTotalPendapatanLelangUnrealizedAttribute();

        return view('pages.lelang.pendapatan-lelang.detail', compact('branch', 'totalPendapatanLelangUnrealized'));
    }

    public function setorPendapatanLelang(Request $request, $branchId)
    {
        DB::beginTransaction();

        try {
            // Validasi input
            $request->validate([
                'amount' => 'required|numeric|min:100',
            ]);

            // Cari cabang yang dipilih berdasarkan branchId
            $branch = Branch::findOrFail($branchId);

            // Ambil total pendapatan lelang unrealized dari cabang yang dipilih
            $totalPendapatanLelangUnrealized = $branch->getTotalPendapatanLelangUnrealizedAttribute();

            // Cek jika jumlah setor lebih besar dari total pendapatan lelang unrealized
            if ($request->amount > $totalPendapatanLelangUnrealized) {
                return redirect()->back()->with('error', 'Jumlah setor melebihi total pendapatan lelang unrealized.');
            }

            // Kurangi balance_auction_head_office pada cabang yang dipilih
            $branch->decrement('balance_auction_head_office', $request->amount);

            // Buat transaksi FinancialApproval dengan status pending
            FinancialApproval::create([
                'type' => 'auction',
                'amount' => $request->amount,
                'from_branch_id' => $branch->id,  // ID cabang yang dipilih
                'to_branch_id' => $branch->id,    // ID cabang yang dipilih (mungkin bisa berbeda jika ada cabang lain yang menerima uang)
                'status' => 'pending',
            ]);

            // Commit transaksi
            DB::commit();
            return redirect()->back()->with('success', 'Transaksi setor uang berhasil dibuat dan menunggu approval.');
        } catch (\Throwable $th) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan dalam proses setor uang.');
        }
    }

    public function tarikUangKelebihan($auctionProfitId)
    {
        DB::beginTransaction();
        try {
            $auctionProfit = AuctionProfit::findOrFail($auctionProfitId);

            if ($auctionProfit->status !== 'frozen') {
                return response()->json(['message' => 'Tidak dapat melakukan penarikan, status bukan frozen.'], 400);
            }

            $auctionProfit->status = 'waiting';
            $auctionProfit->save();

            $financialApproval = FinancialApproval::create([
                'type' => 'penarikan_uang_kelebihan',
                'amount' => $auctionProfit->amount_kelebihan,
                'from_branch_id' => $auctionProfit->branch_id,
                'to_branch_id' => $auctionProfit->branch_id,
                'auction_profit_id' => $auctionProfit->id,
                'status' => 'pending',
            ]);

            DB::commit();

            return response()->json(['message' => 'Penarikan uang kelebihan berhasil diajukan.', 'data' => $financialApproval], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }


}
