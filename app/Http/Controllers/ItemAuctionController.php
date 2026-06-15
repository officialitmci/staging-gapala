<?php

namespace App\Http\Controllers;

use App\Models\AuctionProfit;
use App\Models\Branch;
use App\Models\ItemAuction;
use App\Models\Loan;
use App\Models\TransactionLog;
use App\Models\BookDeletion;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ItemAuctionController extends Controller
{
    public function index()
    {
        $itemAuctions = ItemAuction::with([
            'loan.customer',
            'pawnItem.item.brand.category',
            'pawnItem.goldItem.category',
            'pawnItem.vehicleItem.category',
            'pawnItem.grade'
        ])
        ->latest()
        ->get();

        return view('pages.lelang.daftar-lelang.index', compact('itemAuctions'));
    }

    public function show(ItemAuction $itemAuction)
    {
        $itemAuction->load([
            'loan.customer',
            'loan.branch',
            'pawnItem.item.brand.category',
            'pawnItem.goldItem.category',
            'pawnItem.grade',
            'pawnItem.images',
            'branch'
        ]);

        return view('pages.lelang.daftar-lelang.detail', compact('itemAuction'));
    }

    public function markAsSold(Request $request, ItemAuction $itemAuction)
    {
        $request->validate([
            'harga_terjual' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $itemAuction) {
            $itemAuction->update([
                'harga_terjual' => $request->harga_terjual,
                'status' => 'terjual',
                'sold_at' => now(),
            ]);

            $itemAuction->pawnItem->update([
                'status' => 'dijual'
            ]);

            // Add harga_terjual to branch balance
            $branch = Branch::find($itemAuction->branch_id);
            if ($branch) {
                $branch->increment('balance', $request->harga_terjual);
            }
        });

        return response()->json(['message' => 'Item berhasil ditandai terjual']);
    }

    public function processAuction(Request $request, ItemAuction $itemAuction)
    {
        $request->validate([
            'tipe_proses' => 'required|in:terjual,ditebus',
            'tanggal_proses' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $itemAuction) {
            $loan = $itemAuction->loan;
            $hargaTerjual = $request->harga_terjual;
            $amount = $hargaTerjual;

            if ($request->tipe_proses === 'terjual') {
                $request->validate([
                    'harga_terjual' => 'required|integer|min:0',
                    'nama_pembeli' => 'required|string|max:255',
                    'metode_pembayaran' => 'required|in:cash,transfer',
                    ]);



                $itemAuction->update([
                    'harga_terjual' => $hargaTerjual,
                    'total_pelunasan' => $loan->total_pelunasan,
                    'nama_pembeli' => $request->nama_pembeli,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status' => 'terjual',
                    'sold_at' => now(),
                ]);

                $itemAuction->pawnItem->update([
                    'status' => 'dijual'
                ]);

                $itemAuction->loan->update([
                    'status' => 'terjual di lelang',
                ]);

                $branch = Branch::find($itemAuction->branch_id);

                $amountPiutang = min($loan->total_pinjaman, $hargaTerjual);
                $amount -= $amountPiutang;

                $amountBunga = min($loan->total_bunga, $amount);
                $amount -= $amountBunga;

                $amountLelang = min($loan->biaya_lelang, $amount);
                $amount -= $amountLelang;

                $amountDenda = min($loan->total_denda, $amount);
                $amount -= $amountDenda;

                $amountAdmin = min($loan->biaya_admin, $amount);
                $amount -= $amountAdmin;

                $sisaKelebihanNasabah = $amount;
                $amountKerugian = min($hargaTerjual - $loan->total_pinjaman, 0);

                TransactionLog::create([
                    'transaction_id' => $loan->id,
                    'branch_id' => $itemAuction->branch_id,
                    'type' => 'income',
                    'amount_pinjaman' => $amountPiutang,
                    'amount_bunga' => $amountBunga,
                    'amount_admin' => $amountAdmin,
                    'amount_lelang' => $amountLelang,
                    'amount_denda' => $amountDenda,
                    'amount_setor' => 0,
                ]);
                AuctionProfit::create([
                    'item_auction_id' => $itemAuction->id,
                    'branch_id' => $itemAuction->branch_id,
                    'amount_kembalian' => $hargaTerjual - $sisaKelebihanNasabah,
                    'amount_kelebihan' => $sisaKelebihanNasabah,
                    'amount_kerugian' => $amountKerugian,
                ]);

                if ($sisaKelebihanNasabah > 0) {
                    $headOffice = Branch::where('is_head_office', true)->first();

                    if ($headOffice) {
                        $headOffice->increment('kas_cabang', $sisaKelebihanNasabah);
                    }
                }

                if($branch->is_head_office){
                    $branch->increment('balance', $loan->total_pelunasan);
                    $branch->increment('balance_auction_branch', $loan->total_pelunasan);
                } else {
                    $branch->increment('balance_auction_head_office', $loan->total_pelunasan);
                }

            } elseif ($request->tipe_proses === 'ditebus') {

                $hargaTerjual = $itemAuction->loan->total_pelunasan;

                $itemAuction->update([
                    'harga_terjual' => $hargaTerjual,
                    'total_pelunasan' => $hargaTerjual,
                    'status' => 'ditebus',
                    'redeemed_at' => now(),
                ]);

                $itemAuction->pawnItem->update([
                    'status' => 'dikembalikan'
                ]);

                $itemAuction->loan->update([
                    'status' => 'terjual di lelang',
                ]);

                $branch = Branch::find($itemAuction->branch_id);
                if ($branch) {
                    $branch->increment('balance', $hargaTerjual);
                }

                TransactionLog::create([
                    'transaction_id' => $itemAuction->loan->id,
                    'branch_id' => $itemAuction->branch_id,
                    'type' => 'income',
                    'amount_pinjaman' => $itemAuction->loan->total_pinjaman,
                    'amount_bunga' => $itemAuction->loan->total_bunga,
                    'amount_admin' => $itemAuction->loan->biaya_admin,
                    'amount_lelang' => $itemAuction->loan->biaya_lelang,
                    'amount_denda' => $itemAuction->loan->total_denda,
                    'amount_setor' => 0,
                    ]);


                AuctionProfit::create([
                    'item_auction_id' => $itemAuction->id,
                    'branch_id' => $itemAuction->branch_id,
                    'amount_kembalian' => $itemAuction->loan->total_pelunasan,
                    'amount_kelebihan' => 0,
                ]);


                if($branch->is_head_office){
                    $branch->increment('balance', $loan->total_pelunasan);
                    $branch->increment('balance_auction_branch', $loan->total_pelunasan);
                } else {
                    $branch->increment('balance_auction_head_office', $loan->total_pelunasan);
                }
            }
        });

        return redirect()
            ->route('item-auctions.show', $itemAuction->id)
            ->with('success', 'Proses lelang berhasil dilakukan');
    }

    public function generateFromDueLoans()
    {
        $today = Carbon::today();

        $loans = Loan::with('pawnItem')
            ->whereDate('tanggal_lelang', '<=', $today)
            ->whereDoesntHave('itemAuction')
            ->get();

        DB::transaction(function () use ($loans) {
            foreach ($loans as $loan) {

                if (!$loan->pawnItem) {
                    continue;
                }

                $loan->pawnItem->update([
                    'status' => 'dilelang'
                ]);

                ItemAuction::create([
                    'loan_id' => $loan->id,
                    'pawn_item_id' => $loan->pawn_item_id,
                    'branch_id' => $loan->branch_id,
                    'tanggal_lelang' => $loan->tanggal_lelang,
                    'nilai_taksiran' => $loan->nilai_taksiran,
                    'hps' => $loan->hps,
                    'status' => 'siap_lelang',
                ]);
            }
        });

        return response()->json(['message' => 'Auction generated']);
    }

    public function printReceipt(ItemAuction $itemAuction)
    {
        $itemAuction->load([
            'loan.customer',
            'loan.pawnItem.item.brand.category',
            'loan.pawnItem.goldItem.category',
            'loan.pawnItem.vehicleItem.category',
            'loan.transactions',
            'pawnItem.item.brand.category',
            'pawnItem.goldItem.category',
            'pawnItem.vehicleItem.category',
            'branch',
        ]);

        $loan = $itemAuction->loan;

        $pawnItem = $itemAuction->pawnItem ?? $loan?->pawnItem;

        $item = $pawnItem?->item;
        $goldItem = $pawnItem?->goldItem;
        $vehicleItem = $pawnItem?->vehicleItem;

        $collateralName = $item
            ? trim(($item->brand?->name ? $item->brand->name . ' ' : '') . $item->name)
            : ($goldItem
                ? $goldItem->name
                : ($vehicleItem
                    ? trim(($vehicleItem->brand ? $vehicleItem->brand . ' ' : '') . $vehicleItem->name)
                    : '-'));

        $interestAmount = 0;
        if ($loan) {
            $interestAmount = ($loan->total_pinjaman ?? 0) * (($loan->rate_loan_interest ?? 0) / 100);
        }

        $receiptNumber = 'BLG-' . str_pad($itemAuction->id, 6, '0', STR_PAD_LEFT);

        $printCount = 1;

        return view('pages.lelang.daftar-lelang.receipt', [
            'itemAuction'     => $itemAuction,
            'loan'            => $loan,
            'collateralName'  => $collateralName,
            'interestAmount'  => $interestAmount,
            'receiptNumber'   => $receiptNumber,
            'printCount'      => $printCount,
        ]);
    }

    public function requestDeleteBook(Request $request, ItemAuction $itemAuction)
    {
         $validated = $request->validate([
            'biaya_hapus_buku' => ['required', 'numeric'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        DB::beginTransaction();

        try {
            $loan = $itemAuction->loan;

            if (!$loan) {
                return back()->with('error', 'Data pinjaman tidak ditemukan.');
            }

            $auctionProfit = $itemAuction->auctionProfit ?? null;

            BookDeletion::create([
                'loan_id' => $loan->id,
                'auction_profit_id' => $auctionProfit?->id,
                'branch_id' => $itemAuction->branch_id,
                'biaya_hapus_buku' => abs($validated['biaya_hapus_buku']),
                'description' => $request->description,
                'status' => 'waiting',
                'created_by' => auth()->id(),
                'approved_by' => null,
            ]);

            DB::commit();

            return back()->with('success', 'Pengajuan penghapusan buku berhasil dikirim dan menunggu approval.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()->with('error', 'Gagal mengajukan penghapusan buku: ' . $th->getMessage());
        }
    }
}
