<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use Carbon\Carbon;

class LoanReminderController extends Controller
{
    private function formatWhatsappNumber(?string $phone): string
    {
        if (!$phone) {
            abort(422, 'Nomor WhatsApp customer belum tersedia.');
        }

        // Hapus semua karakter selain angka
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Jika format 08xxxx, ubah menjadi 628xxxx
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        // Jika format 8xxxx, ubah menjadi 628xxxx
        if (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }

    public function whatsapp(string $sbg)
    {
        $loan = Loan::query()
            ->where('no_sbg', $sbg)
            ->with([
                'customer',
                'branch',
                'transactions',
                'pawnItem.item.brand',
                'pawnItem.goldItem',
                'pawnItem.vehicleItem',
            ])
            ->firstOrFail();

        $phone = $this->formatWhatsappNumber($loan->customer?->phone);

        $transactionNumber = $loan->transactions?->last()?->number
            ?? $loan->no_sbg
            ?? '-';

        $itemName = $this->getCollateralName($loan);

        $dueDate = $loan->jatuh_tempo
        ? Carbon::parse($loan->jatuh_tempo)->locale('id')->translatedFormat('d F Y')
        : '-';

        $sebelumJatuhTempo = Carbon::parse($loan->jatuh_tempo)
        ->locale('id')
        ->translatedFormat('d F Y');

        $sebelumLelang = Carbon::parse($loan->tanggal_lelang)
        ->subDay()
        ->locale('id')
        ->translatedFormat('d F Y');

        $isJatuhTempo = $loan->status === 'jatuh tempo';

        $openingMessage = $isJatuhTempo
            ? "Kami ingin mengingatkan bahwa transaksi gadai Anda telah *JATUH TEMPO* dan memiliki tagihan yang perlu diselesaikan:"
            : "Kami ingin mengingatkan bahwa transaksi gadai Anda akan segera *JATUH TEMPO* dan memiliki tagihan yang perlu diselesaikan:";

        $sisaTagihan = method_exists($loan, 'totalPelunasan')
            ? (int) ($loan->totalPelunasan() ?? 0)
            : 0;

        $totalPinjaman = (int) ($loan->total_pinjaman ?? 0);

        $pinjaman10Persen = (int) round($totalPinjaman * 0.10);
        $totalBunga = (int) ($loan->total_bunga ?? 0);

        $totalDenda = $isJatuhTempo
            ? (int) round(
                (($loan->denda_keterlambatan_perpanjangan_percentage ?? 0) * ($loan->total_pinjaman ?? 0)) / 100
            )
            : 0;

        $totalPelunasanJatuhTempo = $totalPinjaman + $totalBunga + $totalPinjaman * ($loan->denda_keterlambatan_percentage / 100);

        $minimalPembayaran = $isJatuhTempo
            ? $pinjaman10Persen + $totalBunga + $totalDenda
            : $pinjaman10Persen + $totalBunga;

        $minimalPembayaranBreakdown = $isJatuhTempo
            ? "- 10% dari Uang Pinjaman: Rp " . number_format($pinjaman10Persen, 0, ',', '.') . "\n" .
                "- Bunga Berjalan: Rp " . number_format($totalBunga, 0, ',', '.') . "\n" .
                "- Denda Administratif " . rtrim(rtrim(number_format($loan->denda_keterlambatan_perpanjangan_percentage, 2, ',', '.'), '0'), ',')
                . "%: Rp " . number_format($totalDenda, 0, ',', '.')
                . "\n- *TOTAL PEMBAYARAN: Rp " . number_format($minimalPembayaran, 0, ',', '.') . "*"
            : "- 10% dari Uang Pinjaman: Rp " . number_format($pinjaman10Persen, 0, ',', '.') . "\n"
                . "- Bunga Berjalan: Rp " . number_format($totalBunga, 0, ',', '.')
                . "\n- *TOTAL PEMBAYARAN: Rp " . number_format($minimalPembayaran, 0, ',', '.') . "*";

        $tglPenjualan = $isJatuhTempo
            ? "- Tanggal Penjualan Barang Jaminan: " . Carbon::parse($loan->tanggal_lelang)->locale('id')->translatedFormat('d F Y') . "\n"
            : '';

        $totalDibayar = $isJatuhTempo
            ? "- Sisa Tagihan: Rp " . number_format($sisaTagihan + ($totalPinjaman * ($loan->denda_keterlambatan_percentage / 100)), 0, ',', '.') . "\n"
            : "- Sisa Tagihan: Rp " . number_format($sisaTagihan, 0, ',', '.') . "\n";

        $informasiPelunasan = $isJatuhTempo
        ? "*Jika Pelunasan Gadai:*\n"
            . "- Uang Pinjaman: Rp " . number_format($totalPinjaman, 0, ',', '.') . "\n"
            . "- Bunga Berjalan: Rp " . number_format($totalBunga, 0, ',', '.') . "\n"
            . "- Denda Administratif " . rtrim(rtrim(number_format($loan->denda_keterlambatan_percentage, 2, ',', '.'), '0'), ',')
            . "%: Rp " . number_format($totalPinjaman * ($loan->denda_keterlambatan_percentage / 100), 0, ',', '.') . "\n"
            . "- *TOTAL PEMBAYARAN: Rp " . number_format($totalPelunasanJatuhTempo, 0, ',', '.') . "*\n"
        : "*Jika Pelunasan Gadai:*\n"
            . "- Uang Pinjaman: Rp " . number_format($totalPinjaman, 0, ',', '.') . "\n"
            . "- Bunga Berjalan: Rp " . number_format($totalBunga, 0, ',', '.') . "\n"
            . "- *TOTAL PEMBAYARAN: Rp " . number_format($totalPinjaman + $totalBunga, 0, ',', '.') . "*\n";

        $lastInformation = $isJatuhTempo
        ? "Mohon segera melakukan pelunasan paling lambat hari *" . $sebelumLelang . "* untuk menghindari penjualan barang jaminan sesuai dengan ketentuan yang tercantum pada SuratBukti Gadai."
        : "Mohon segera melakukan pembayaran paling lambat hari *" . $sebelumJatuhTempo . "* untuk menghindari sanksi denda administratif.";

        $message = "Halo " . ($loan->customer?->name ?? '-') . ",\n\n"
            . $openingMessage . "\n\n"
            . "*Detail Transaksi*:\n"
            . "- Nomor Transaksi: " . $transactionNumber . "\n"
            . "- Item: " . $itemName . "\n"
            . "- Cabang: " . ($loan->branch?->name ?? '-') . "\n"
            . "- Jatuh Tempo: " . $dueDate . "\n"
            . $tglPenjualan
            . $totalDibayar . "\n"
            . $informasiPelunasan . "\n"
            . "*Minimal Pembayaran jika Perpanjangan Gadai :*\n"
            . $minimalPembayaranBreakdown . "\n\n"
            . $lastInformation . "\n\n"
            . "Untuk informasi lebih lanjut, silahkan hubungi cabang kami.\n\n"
            . "Terima kasih atas perhatian Anda.\n\n"
            . "Gadai Pasti Lancar\n"
            . ($loan->branch?->address ?? '-') . "\n"
            . ($loan->branch?->phone ?? '-');

        $whatsappUrl = 'https://wa.me/' . $phone . '?text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
    }

    private function getCollateralName(Loan $loan): string
    {
        $pawnItem = $loan->pawnItem;

        if (!$pawnItem) {
            return '-';
        }

        if ($pawnItem->item) {
            $brand = $pawnItem->item?->brand?->name;
            $name = $pawnItem->item?->name;

            return trim(($brand ? ucwords($brand) . ' ' : '') . ($name ?? '-'));
        }

        if ($pawnItem->goldItem) {
            return $pawnItem->goldItem?->name ?? '-';
        }

        if ($pawnItem->vehicleItem) {
            $brand = $pawnItem->vehicleItem?->brand;
            $name = $pawnItem->vehicleItem?->name;

            return trim(($brand ? ucwords($brand) . ' ' : '') . ($name ?? '-'));
        }

        return '-';
    }
}
