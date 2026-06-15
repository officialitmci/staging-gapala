<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookDeletion;
use Illuminate\Support\Facades\DB;

class DeletionBookController extends Controller
{
    public function index()
    {
        $bookDeletions = BookDeletion::with([
            'loan.pawnItem.item',
            'loan.pawnItem.goldItem',
            'loan.pawnItem.vehicleItem',
            'branch',
            'creator',
            'approver',
            'auctionProfit',
        ])
            ->latest()
            ->paginate(10);

        return view('pages.lelang.hapus-buku.index', compact('bookDeletions'));
    }

    public function approve(BookDeletion $bookDeletion)
    {
        DB::beginTransaction();

        try {
            if ($bookDeletion->status !== 'waiting') {
                return back()->with('error', 'Pengajuan hapus buku ini sudah diproses.');
            }

            $loan = $bookDeletion->loan;

            if (!$loan) {
                DB::rollBack();

                return back()->with('error', 'Data pinjaman tidak ditemukan.');
            }

            $bookDeletion->update([
                'status' => 'approve',
                'approved_by' => auth()->id(),
            ]);

            $loan->update([
                'status' => 'hapus buku',
            ]);

            DB::commit();

            return back()->with('success', 'Pengajuan hapus buku berhasil disetujui.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()->with('error', 'Gagal menyetujui hapus buku: ' . $th->getMessage());
        }
    }

    public function reject(Request $request, BookDeletion $bookDeletion)
    {
    $validated = $request->validate([
        'rejection_reason' => ['nullable', 'string', 'max:500'],
    ]);

    DB::beginTransaction();

    try {
        if ($bookDeletion->status !== 'waiting') {
            DB::rollBack();

            return back()->with('error', 'Pengajuan hapus buku ini sudah diproses.');
        }

        $bookDeletion->update([
            'status' => 'reject',
            'approved_by' => null,
            'description' => $bookDeletion->description
                . ($validated['rejection_reason']
                    ? "\n\n Alasan Penolakan: " . $validated['rejection_reason']
                    : ''),
        ]);

        DB::commit();

        return back()->with('success', 'Pengajuan hapus buku berhasil ditolak.');
    } catch (\Throwable $th) {
        DB::rollBack();

        return back()->with('error', 'Gagal menolak pengajuan hapus buku: ' . $th->getMessage());
    }
    }
}
