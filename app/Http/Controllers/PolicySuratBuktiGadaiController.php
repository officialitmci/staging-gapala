<?php

namespace App\Http\Controllers;

use App\Models\PointPolicySbg;
use App\Models\PolicySbg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

class PolicySuratBuktiGadaiController extends Controller
{
    private const POLICY_NAMES = ['perhatian', 'perjanjian', 'pengaduan'];

    private function ensurePolicies()
    {
        foreach (self::POLICY_NAMES as $name) {
            PolicySbg::firstOrCreate(['name' => $name]);
        }

        return PolicySbg::with(['points' => function ($query) {
            $query->orderBy('id');
        }])
            ->whereIn('name', self::POLICY_NAMES)
            ->get()
            ->keyBy('name');
    }

    public function index()
    {
        $policies = $this->ensurePolicies();

        return view('pages.pengaturan-surat-bukti-gadai.index', compact('policies'));
    }

    public function preview()
    {
        $policies = $this->ensurePolicies();
        $perhatian = $policies->get('perhatian');
        $pengaduan = $policies->get('pengaduan');
        $perjanjian = $policies->get('perjanjian');

        $borderPath = public_path("assets/images/border.png");
        $logoPath = public_path("assets/images/logo/gapala-logo.png");

        $borderBase64 = "data:image/png;base64," . base64_encode(file_get_contents($borderPath));
        $logoBase64 = "data:image/png;base64," . base64_encode(file_get_contents($logoPath));

        return Pdf::view("pages.SBG.index", [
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
            ->inline("surat-bukti-gadai-preview-template.pdf");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_name' => 'required|string|in:' . implode(',', self::POLICY_NAMES),
            'text' => 'required|string|max:20000',
        ], [
            'policy_name.required' => 'Kategori policy wajib dipilih.',
            'policy_name.in' => 'Kategori policy tidak valid.',
            'text.required' => 'Isi point policy tidak boleh kosong.',
        ]);

        if (!PointPolicySbg::hasMeaningfulText($validated['text'])) {
            return back()
                ->withInput()
                ->withErrors(['text' => 'Isi point policy tidak boleh kosong.']);
        }

        DB::transaction(function () use ($validated) {
            $policy = PolicySbg::firstOrCreate(['name' => $validated['policy_name']]);

            PointPolicySbg::create([
                'policy_sbg_id' => $policy->id,
                'text' => $validated['text'],
            ]);
        });

        return redirect()
            ->route('policy-surat-bukti-gadai.index')
            ->with('success', 'Point policy berhasil ditambahkan.');
    }

    public function update(Request $request, PointPolicySbg $point)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:20000',
        ], [
            'text.required' => 'Isi point policy tidak boleh kosong.',
        ]);

        if (!PointPolicySbg::hasMeaningfulText($validated['text'])) {
            return back()
                ->withErrors(['text' => 'Isi point policy tidak boleh kosong.']);
        }

        $point->update([
            'text' => $validated['text'],
        ]);

        return redirect()
            ->route('policy-surat-bukti-gadai.index')
            ->with('success', 'Point policy berhasil diperbarui.');
    }

    public function destroy(PointPolicySbg $point)
    {
        $point->delete();

        return redirect()
            ->route('policy-surat-bukti-gadai.index')
            ->with('success', 'Point policy berhasil dihapus.');
    }
}
