<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Grade;
use App\Models\LoanInterestRate;
use App\Models\FrequencyInterestRate;
use App\Models\Frequency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    /**
     * Display all categories for cascading navigation
     */
    public function index()
    {
        $categories = Category::orderBy("name")->get();
        return view(
            "pages.barang.daftar-barang.categories.index",
            compact("categories"),
        );
    }


    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean',
            'is_gold' => 'nullable|boolean',
            'is_vehicle' => 'nullable|boolean',
            'tipe_perhitungan_bunga' => 'nullable|in:tenor,frekuensi',
            'patok_taksiran_max_percentage' => 'nullable|numeric|min:0|max:100',
            'plafon_pinjaman_max_percentage' => 'nullable|numeric|min:0|max:100',
            'biaya_admin_percentage' => 'nullable|numeric|min:0',
            'biaya_asuransi_percentage' => 'nullable|numeric|min:0',
            'denda_keterlambatan_percentage' => 'nullable|numeric|min:0',
            'denda_keterlambatan_perpanjangan_percentage' => 'nullable|numeric|min:0',
            'biaya_lelang_percentage' => 'nullable|numeric|min:0',
            'biaya_titip_percentage' => 'nullable|numeric|min:0',
            'grades' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'name.string' => 'Nama kategori harus berupa teks',
            'name.max' => 'Nama kategori maksimal 255 karakter',
            'name.unique' => 'Nama kategori sudah ada',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'image.max' => 'Ukuran gambar maksimal 2MB',
            'tipe_perhitungan_bunga.in' => 'Tipe perhitungan bunga harus berupa tenor atau frekuensi',
            'patok_taksiran_max_percentage.numeric' => 'Persentase patok taksiran maksimal harus berupa angka',
            'patok_taksiran_max_percentage.min' => 'Persentase patok taksiran maksimal minimal 0',
            'patok_taksiran_max_percentage.max' => 'Persentase patok taksiran maksimal maksimal 100',
            'plafon_pinjaman_max_percentage.numeric' => 'Persentase plafon pinjaman maksimal harus berupa angka',
            'plafon_pinjaman_max_percentage.min' => 'Persentase plafon pinjaman maksimal minimal 0',
            'plafon_pinjaman_max_percentage.max' => 'Persentase plafon pinjaman maksimal maksimal 100',
            'biaya_admin_percentage.numeric' => 'Persentase biaya admin harus berupa angka',
            'biaya_admin_percentage.min' => 'Persentase biaya admin minimal 0',
            'biaya_asuransi_percentage.numeric' => 'Persentase biaya asuransi harus berupa angka',
            'biaya_asuransi_percentage.min' => 'Persentase biaya asuransi minimal 0',
            'denda_keterlambatan_percentage.numeric' => 'Persentase denda keterlambatan harus berupa angka',
            'denda_keterlambatan_percentage.min' => 'Persentase denda keterlambatan minimal 0',
            'denda_keterlambatan_perpanjangan_percentage.numeric' => 'Persentase denda keterlambatan perpanjangan harus berupa angka',
            'denda_keterlambatan_perpanjangan_percentage.min' => 'Persentase denda keterlambatan perpanjangan minimal 0',
            'biaya_lelang_percentage.numeric' => 'Persentase biaya lelang harus berupa angka',
            'biaya_lelang_percentage.min' => 'Persentase biaya lelang minimal 0',
            'biaya_titip_percentage.numeric' => 'Persentase biaya titip harus berupa angka',
            'biaya_titip_percentage.min' => 'Persentase biaya titip minimal 0',
            // 'grades.array' => 'Data grade harus berupa array',
        ]);

        // Validate bunga (interest) data based on type
        $tipeBunga = $request->input('tipe_perhitungan_bunga', 'tenor');

        if ($tipeBunga === 'tenor') {
            // For tenor mode, validate that at least one bunga item has both hari and persen filled
            $bungaHari = $request->input('bunga_hari');
            $bungaPersen = $request->input('bunga_persen');

            if(empty($bungaHari) || empty($bungaPersen)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon isi minimal satu konfigurasi bunga tenor/frekuensi dengan nilai hari dan persentase bunga.'
                ], 422);
            }

            if (is_array($bungaHari) && is_array($bungaPersen)) {
                $hasValidBunga = false;
                foreach ($bungaHari as $index => $hari) {
                    if (isset($bungaPersen[$index]) && $hari !== null && $hari !== '' && $bungaPersen[$index] !== null && $bungaPersen[$index] !== '') {
                        if (floatval($hari) >= 1 && floatval($bungaPersen[$index]) >= 0) {
                            $hasValidBunga = true;
                            break;
                        }
                    }
                }

                if (!$hasValidBunga) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Mohon isi minimal satu konfigurasi bunga dengan nilai hari minimal 1 dan persentase bunga.'
                    ], 422);
                }
            }
        } elseif ($tipeBunga === 'frekuensi') {
            // For frekuensi mode, validate hari and interest rates
            $frekuensiHari = $request->input('bunga_frekuensi_hari');


            if (empty($frekuensiHari) || floatval($frekuensiHari) < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon isi minimal satu konfigurasi bunga tenor/frekuensi dengan nilai hari dan persentase bunga.'
                ], 422);
            }

            // Also validate interest rates if provided
            $interestPeriod = $request->input('interest_period');
            $interestRate = $request->input('interest_rate');

            if (is_array($interestPeriod) && is_array($interestRate)) {
                $hasValidInterest = false;
                foreach ($interestPeriod as $index => $period) {
                    if (isset($interestRate[$index]) && $period !== null && $period !== '' && $interestRate[$index] !== null && $interestRate[$index] !== '') {
                        if (floatval($period) >= 1 && floatval($interestRate[$index]) >= 0) {
                            $hasValidInterest = true;
                            break;
                        }
                    }
                }

                if (!$hasValidInterest) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Mohon isi minimal satu konfigurasi tingkat bunga dengan periode minimal 1 hari dan persentase bunga.'
                    ], 422);
                }
            }
        }

        // Validate grades if provided
        if ($request->has('grades') && !empty($request->input('grades'))) {
            $gradesData = json_decode($request->input('grades'), true);

            if (is_array($gradesData)) {
                $gradeNames = ['A', 'B', 'C', 'D'];
                $presentGrades = array_column($gradesData, 'name');

                // Check if grades are in sequence (A, B, C, D without gaps)
                foreach ($presentGrades as $index => $gradeName) {
                    if (!isset($gradeNames[$index]) || $gradeName !== $gradeNames[$index]) {
                        return response()->json([
                            'success' => false,
                            'message' => "Grade harus berurutan. Jika ada Grade {$gradeName}, harus ada Grade {$gradeNames[$index]} terlebih dahulu."
                        ], 422);
                    }
                }

                // Check if hps_percentage values are in valid range (-100 to 100)
                foreach ($gradesData as $index => $gradeData) {
                    $hpsPercentage = isset($gradeData['hps_percentage']) ? floatval($gradeData['hps_percentage']) : 0;

                    if ($hpsPercentage < -100 || $hpsPercentage > 100) {
                        return response()->json([
                            'success' => false,
                            'message' => "Persentase HPS Grade {$gradeNames[$index]} ({$hpsPercentage}%) harus antara -100% sampai 100%."
                        ], 422);
                    }
                }

                // Check if hps_percentage values are in descending order
                $hpsValues = array_column($gradesData, 'hps_percentage');
                for ($i = 1; $i < count($hpsValues); $i++) {
                    if ($hpsValues[$i] > $hpsValues[$i - 1]) {
                        return response()->json([
                            'success' => false,
                            'message' => "Persentase HPS Grade {$gradeNames[$i]} ({$hpsValues[$i]}%) tidak boleh lebih besar dari Grade {$gradeNames[$i - 1]} ({$hpsValues[$i - 1]}%)."
                        ], 422);
                    }
                }
            }
        }

        // Handle image upload if provided
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = '/storage/' .  $image->storeAs('categories', $imageName, 'public');
        }

        // Create the category
        $category = Category::create([
            'name' => $validated['name'],
            'image' => $imagePath,
            'is_active' => $validated['is_active'] ?? true,
            'is_gold' => $validated['is_gold'] ?? false,
            'is_vehicle' => $validated['is_vehicle'] ?? false,
            'tipe_perhitungan_bunga' => $validated['tipe_perhitungan_bunga'] ?? 'tenor',
            'patok_taksiran_max_percentage' => $validated['patok_taksiran_max_percentage'] ?? 0,
            'plafon_pinjaman_max_percentage' => $validated['plafon_pinjaman_max_percentage'] ?? 0,
            'biaya_admin_percentage' => $validated['biaya_admin_percentage'] ?? 0,
            'biaya_asuransi_percentage' => $validated['biaya_asuransi_percentage'] ?? 0,
            'denda_keterlambatan_percentage' => $validated['denda_keterlambatan_percentage'] ?? 0,
            'denda_keterlambatan_perpanjangan_percentage' => $validated['denda_keterlambatan_perpanjangan_percentage'] ?? 0,
            'biaya_lelang_percentage' => $validated['biaya_lelang_percentage'] ?? 0,
            'biaya_titip_percentage' => $validated['biaya_titip_percentage'] ?? 0,
        ]);

        $tipeBunga = $request->input('tipe_perhitungan_bunga', 'tenor');

        // Jika kategori emas, paksa frekuensi
        if (
            ($request->has('is_gold') && $request->input('is_gold') == '1') ||
            ($request->has('is_vehicle') && $request->input('is_vehicle') == '1')
        ) {
            $tipeBunga = 'frekuensi';
        }

        if ($tipeBunga === 'tenor') {
            $bungaHari = $request->input('bunga_hari', []);
            $bungaPersen = $request->input('bunga_persen', []);

            if (is_array($bungaHari) && is_array($bungaPersen) && count($bungaHari) === count($bungaPersen)) {
                foreach ($bungaHari as $index => $hari) {
                    $rate = $bungaPersen[$index];
                    if ($hari !== null && $hari !== '' && $rate !== null && $rate !== '') {
                        LoanInterestRate::create([
                            'category_id'   => $category->id,
                            'duration_days' => intval($hari),
                            'rate'          => floatval($rate),
                        ]);
                    }
                }
            }
        } else if ($tipeBunga === 'frekuensi') {
            // Simpan ke table frequencies terlebih dahulu
            $frequency = Frequency::create([
                'category_id' => $category->id,
                'duration_days' => intval($request->input('bunga_frekuensi_hari', 0)),
            ]);

            // Simpan konfigurasi rasio pembayaran ke frequency_interest_rates
            $interestPeriods = $request->input('interest_period', []);
            $interestRates   = $request->input('interest_rate', []);

            if (is_array($interestPeriods) && is_array($interestRates) && count($interestPeriods) === count($interestRates)) {
                foreach ($interestPeriods as $index => $period) {
                    $rate = $interestRates[$index];
                    if ($period !== null && $period !== '' && $rate !== null && $rate !== '') {
                        FrequencyInterestRate::create([
                            'frequency_id'  => $frequency->id,
                            'duration_days' => intval($period),
                            'rate'          => floatval($rate),
                        ]);
                    }
                }
            }
        }

        // Handle grades if provided
        if ($request->has('grades')) {
            $gradesData = json_decode($request->input('grades'), true);

            if (is_array($gradesData) && !empty($gradesData)) {
                foreach ($gradesData as $gradeData) {
                    Grade::create([
                        'name' => $gradeData['name'],
                        'title' => $gradeData['title'],
                        'category_id' => $category->id,
                        'hps_percentage' => isset($gradeData['hps_percentage']) ? floatval($gradeData['hps_percentage']) : 0,
                        'is_default' => $gradeData['name'] === 'B' ? true : false,
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dibuat',
            'data' => $category
        ], 201);
    }
}
