<?php

namespace App\Http\Controllers;

use App\Models\HasilRekomendasi;
use App\Models\Kriteria;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class HalamanDashRekomendasiStokController extends Controller
{
    public function __construct(private readonly TopsisService $topsisService) {}

    public function index(Request $request): View
    {
        $latestPeriode = HasilRekomendasi::orderByDesc('periode')->value('periode');
        $periode = (string) $request->query('periode', $latestPeriode ?: now()->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        $kriterias = Kriteria::orderBy('kode_kriteria')->get();

        $hasilRekomendasis = HasilRekomendasi::with('barang.supplier')
            ->where('periode', $periode)
            ->orderBy('peringkat')
            ->get();

        $breakdown = $this->topsisService->buildBreakdownForSavedPeriod($periode);
        $availablePeriodes = HasilRekomendasi::query()
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        return view('spk.index', compact(
            'periode',
            'kriterias',
            'hasilRekomendasis',
            'breakdown',
            'availablePeriodes'
        ));
    }

    public function hitung(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'bobot' => ['required', 'array'],
            'bobot.*' => ['required', 'numeric', 'min:0', 'max:1'],
        ], [
            'periode.regex' => 'Format periode harus YYYY-MM.',
        ]);

        try {
            $this->topsisService->calculateForPeriod(
                $validated['periode'],
                $validated['bobot']
            );
        } catch (InvalidArgumentException $e) {
            return redirect()
                ->route('spk.index', ['periode' => $validated['periode']])
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('spk.index', ['periode' => $validated['periode']])
            ->with('success', 'Perhitungan TOPSIS periode '.$validated['periode'].' berhasil disimpan.');
    }
}
