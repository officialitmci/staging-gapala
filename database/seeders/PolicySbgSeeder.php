<?php

namespace Database\Seeders;

use App\Models\PointPolicySbg;
use App\Models\PolicySbg;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PolicySbgSeeder extends Seeder
{
    private function quillText(string $text): string
    {
        return '<p>' . e($text) . '</p>';
    }

    private function seedPointHtml(string|array $point): string
    {
        if (is_array($point) && array_key_exists('html', $point)) {
            return (string) $point['html'];
        }

        return $this->quillText((string) $point);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $perhatianPoint = [
            "Biaya Jasa dikenakan sesuai dengan tenor yang disepakati oleh nasabah.",
            "Jangka waktu gadai untuk barang elektronik adalah maksimal 1 (satu) bulan atau 30 hari, sedangkan untuk emas maksimal 4 (empat) bulan atau 120 hari, dan dapat diperpanjang.",
            "Pengambilan barang harus di outlet GPL dengan menunjukkan KTP dan membawa Surat Bukti Gadai asli.",
        ];

        $pengaduanPoint = [
            "Nasabah wajib datang secara langsung ke kantor GPL dengan membawa kartu identitas diri (asli) dan Surat Bukti Gadai (SBG).",
            "Nasabah mengisi form pengaduan yang disediakan oleh GPL dan menyatakan bukti-bukti yang berkaitan.",
            "PT. Gadai Pasti Lancar akan melakukan Analisa dokumen dan kelengkapan lainnya yang dibutuhkan dengan waktu selama 20 hari kerja.",
            "Jika belum dapat menyelesaikan dalam 20 hari kerja, pihak GPL akan melakukan pemberitahuan secara tertulis untuk mengajukan perpanjangan waktu.",
            "Jika tidak mencapai kesepakatan, maka Nasabah dapat menunjuk Lembaga alternatif penyelesaian sengketa atau Otoritas Jasa Keuangan untuk memfasilitasi penyelesaian sengketa.",
            "Surat Bukti Gadai harap disimpan dengan baik jika hilang harap melapor kepada tim GPL.",
        ];

        $perjanjianPoint = [
            "Nasabah menyetujui dan mengikuti peraturan dan prosedur yang dibuat PT Gadai Pasti Lancar (GPL).",
            "Barang Jaminan yang tertera di SBG adalah benar milik nasabah dan/atau kepemilikan sebagaimana pasal 1977 KUH Perdata dan menjamin bukan berasal dari kejahatan, tidak dalam objek sengketa dan/atau sita jaminan. Dan karenanya, membebaskan GPL dari segala tuntutan dan/atau gugatan dari pihak manapun (termasuk ahli waris nasabah).",
            "Nasabah bisa mengurangi pokok pinjaman dan/atau mengulang gadai dengan membayar kewajiban dimana dilakukan perjanjian tersebut. Mengacu POJK 31/20016, nasabah setuju jika pada saat pembayaran perpanjangan keempat, akan ada taksir ulang jaminan. Apabila terdapat selisih harga menurun dari taksiran awal dan terbaru, maka nasabah wajib membayar angsuran.",
            "Khusus nasabah yang meminjam dibawah nilai taksiran pinjaman maksimal, menyatakan menyetujui bahwa hanya meminjam sebagian.",
            "Jaminan yang telah dilunasi, wajib langsung diambil. Apabila tidak, maka perusahaan berhak mengenakan biaya jasa titip sesuai dengan aturan yang berlaku.",
            [
                'html' => '<p>Nasabah setuju pihak GPL hanya akan memberikan ganti rugi apabila mengalami kerusakan/ hilang yang tidak disebabkan oleh Force Majeure dan disebabkan karena kelalain GPL. Ganti rugi jaminan diberikan setelah nasabah membayar jasa maupun denda yang telah dikenakan dan akan diganti senilai harga taksir maksimal pada saat awal gadai, namun barang jaminan yang rusak menjadi milik GPL. Hal ini sesuai dengan Pasal 25 POJK Nomor 31/POJK.05/2016 tentang Usaha Pergadaian.</p><p>Nasabah menyadari barang jaminan nasabah khususnya elektronik memiliki usia pakai yang bisa mengalami kerusakan sewaktu-waktu pada saat penyimpanan, dan menyetujui apabila ada perubahan, perbedaan atau kerusakan jaminan secara fisik maupun software saat awal gadai, hal tersebut merupakan tanggung jawab nasabah. Demi keamanan barang jaminan dan outlet, GPL melakukan perawatan serta pemeliharaan secara berkala dengan melakukan pengisian daya baterai terhadap barang jaminan dan pihak GPL tidak menggunakan aset yang dijadikan jaminan.</p>',
            ],
            "Nasabah dapat melakukan Perpanjangan Gadai dengan memperhitungkan Biaya Jasa dan Biaya Administrasi yang masih harus dibayar. Jika terjadi penurunan Nilai Taksiran Barang Jaminan pada saat Perpanjangan Gadai maka nasabah wajib membayar Biaya Jasa Pinjaman dan sebagian dari Uang Pinjaman sesuai ketentuan yang tercantum pada Nota Transaksi.",
            [
                'html' => '<p>Ketentuan Setelah Jatuh Tempo (Hari ke-1 s.d. Hari ke-14)</p><ol><li data-list="ordered">Dalam jangka waktu hari ke-1 sampai dengan hari ke-14 setelah jatuh tempo, Nasabah dapat melakukan:</li><li class="ql-indent-1" data-list="ordered">perpanjangan jangka waktu pinjaman; atau</li><li class="ql-indent-1" data-list="ordered">pelunasan pinjaman dan/atau penjualan barang jaminan melalui GPL.</li><li data-list="ordered">Perpanjangan sebagaimana dimaksud pada ayat (1) huruf a dikenakan biaya sebagai berikut:</li><li class="ql-indent-1" data-list="ordered">untuk barang jaminan Elektronik, biaya jasa sebesar 6% dan denda sebesar 3% dari nilai pinjaman;</li><li class="ql-indent-1" data-list="ordered">untuk barang jaminan Emas, biaya jasa sebesar 1,9% dan denda sebesar 1% dari nilai pinjaman.</li><li data-list="ordered">Pelunasan dan/atau penjualan barang jaminan sebagaimana dimaksud pada ayat (1) huruf b dikenakan biaya sebagai berikut:</li><li class="ql-indent-1" data-list="ordered">untuk barang jaminan Elektronik, biaya jasa sebesar 6% dan denda sebesar 5% dari nilai pinjaman;</li><li class="ql-indent-1" data-list="ordered">untuk barang jaminan Emas, biaya jasa sebesar 1,9% dan denda sebesar 1,5% dari nilai pinjaman.</li></ol>',
            ],
            "Nasabah menyetujui memberikan kuasa kepada pihak GPL untuk menjual barang jaminan apabila nasabah tidak memperpanjang atau melunasi pinjaman yang telah masuk hari ke-14 setelah tanggal Jatuh Tempo sesuai dengan pasal 25 POJK 31/2016.",
            "Jaminan yang telah melewati jatuh tempo lebih dari H+8 dan tidak diperpanjang atau dilunasi, maka seluruh data di dalamnya akan diformat ulang atau dihapus. Nasabah wajib melakukan pencadangan dan penghapusan data pribadi sebelum menjaminkan barang. Apabila jaminan tersebut kemudian menjadi milik GPL akibat tidak diperpanjang, maka GPL tidak bertanggung jawab atas kebocoran data nasabah. Nasabah memiliki pinjaman dan berkewajiban untuk membayar admin, denda, biaya jasa dan pelunasan uang pinjaman yang berlaku di GPL.",
            "Nasabah bersedia melunasi barang jaminan jika ternyata barang jaminan tersebut menjadi barang bukti dalam proses hukum.",
            "Nasabah bisa mendapatkan pengembalian uang kelebihan apabila telah dilakukan penjualan barang jaminan yang telah jatuh tempo dengan ketentuan harga laku - sisa pinjaman - biaya jasa - 20% jika barang jaminan Elektronik dan atau 5% jika barang jaminan Emas dari nilai uang pinjaman. Pemberitahuan bisa dilihat di cabang. Jika terdapat uang kelebihan, maka nasabah dapat mengambil dengan cara transfer/ tunai di unit layanan (outlet). Jangka waktu terakhir pengambilan uang kelebihan adalah 365 hari setelah pemberitahuan kepada nasabah. Jika lewat waktu pengambilan uang kelebihan, nasabah menyatakan setuju untuk menyalurkan uang tersebut kepada dana kepedulian sosial atau sejenisnya yang pelaksanaannya diserahkan kepada GPL.",
            "Nasabah menyetujui bahwa jaminan tidak memiliki aplikasi pembiayaan. Jika jaminan nasabah terdapat aplikasi dan tunggakan pembiayaan, maka GPL berhak untuk menuntut nasabah kejalur hukum, meminta ganti rugi.",
            "Nasabah menyetujui apabila barang jaminan adalah asli dan bukan replika. Apabila menemukan barang jaminan ada replika, maka perusahaan akan berhak menuntut nasabah untuk mengganti rugi dan membawa kejalur hukum.",
            "Nasabah dapat datang sendiri untuk melakukan perpanjangan gadai, mengangsur uang pinjaman, pelunasan dan menerima barang jaminan, dan menerima kelebihan uang lelang, atau dengan surat kuasa asli dari nasabah, tanda tangan diatas meterai disertai KTP asli penerima kuasa tersebut.",
            "Nasabah atau kuasanya harus datang ke kantor cabang/unit penerbit Surat Bukti Gadai (SBG) untuk hal pengambilan Barang Jaminan dan Uang Kelebihan Lelang.",
            "Bilamana nasabah meninggal dunia pada saat perjanjian gadai sebelum/sesudah jatuh tempo, maka ahli waris/ anggota keluarga dalam satu Kartu Keluarga diwajibkan untuk membayar pokok pinjaman beserta jasa dan denda untuk dapat melakukan pelunasan gadai, dan tidak dapat melakukan perpanjangan gadai.",
            "Nasabah menyetujui nilai taksiran maksimal yang tertera di SBG adalah nilai harga pasaran barang saat awal gadai.",
            "Nasabah telah membaca, memahami dan menyetujui secara penuh ketentutan-ketentuan tersebut diatas.",
        ];

        $perhatian = PolicySbg::create([
            'name' => "perhatian",
        ]);

        foreach ($perhatianPoint as $point) {
            PointPolicySbg::create([
                'text' => $this->seedPointHtml($point),
                'policy_sbg_id' => $perhatian->id,
            ]);
        }

        $pengaduan = PolicySbg::create([
            'name' => "pengaduan",
        ]);

        foreach ($pengaduanPoint as $point) {
            PointPolicySbg::create([
                'text' => $this->seedPointHtml($point),
                'policy_sbg_id' => $pengaduan->id,
            ]);
        }

        $perjanjian = PolicySbg::create([
            'name' => "perjanjian",
        ]);

        foreach ($perjanjianPoint as $point) {
            PointPolicySbg::create([
                'text' => $this->seedPointHtml($point),
                'policy_sbg_id' => $perjanjian->id,
            ]);
        }
    }
}
