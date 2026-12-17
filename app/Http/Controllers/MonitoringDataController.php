<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\HasilRekomendasi;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MonitoringDataController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->gatherMonitoringData($request);

        return view('monitoring.index', $data);
    }

    public function cetakPdf(Request $request): Response
    {
        $data = $this->gatherMonitoringData($request);
        $data['dicetakOleh'] = $request->user()?->name ?? 'Kepala Toko';
        $data['dicetakPada'] = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('monitoring.pdf', $data)->setPaper('a4', 'portrait');

        $filename = sprintf('laporan-%s-%s.pdf', $data['jenis'], $data['periode']);

        return $pdf->stream($filename);
    }

    private function gatherMonitoringData(Request $request): array
    {
        $latestPeriode = HasilRekomendasi::orderByDesc('periode')->value('periode');
        $periode = (string) $request->query('periode', $latestPeriode ?: now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        $jenis = (string) $request->query('jenis', 'ringkasan');
        if (! in_array($jenis, ['ringkasan', 'stok', 'barang_masuk', 'barang_keluar', 'rekomendasi'], true)) {
            $jenis = 'ringkasan';
        }

        $start = Carbon::createFromFormat('Y-m', $periode)->startOfMonth()->toDateString();
        $end = Carbon::createFromFormat('Y-m', $periode)->endOfMonth()->toDateString();

        $barangs = Barang::with('supplier')->orderBy('kode_barang')->get();
        $barangMasuks = BarangMasuk::with(['barang', 'supplier'])
            ->whereBetween('tanggal_masuk', [$start, $end])
            ->orderByDesc('tanggal_masuk')
            ->get();
        $barangKeluars = BarangKeluar::with('barang')
            ->whereBetween('tanggal_keluar', [$start, $end])
            ->orderByDesc('tanggal_keluar')
            ->get();
        $rekomendasis = HasilRekomendasi::with('barang.supplier')
            ->where('periode', $periode)
            ->orderBy('peringkat')
            ->get();

        $totalBarang = $barangs->count();
        $perluRestokCount = $rekomendasis->isNotEmpty()
            ? $rekomendasis->whereIn('status_prioritas', ['Sangat Prioritas', 'Prioritas'])->count()
            : $barangs->filter(fn (Barang $b) => $b->isStokMenipis())->count();
        $totalNilaiPenjualan = (float) $barangKeluars->sum('subtotal');
        $totalUnitKeluar = (int) $barangKeluars->sum('jumlah');
        $totalUnitMasuk = (int) $barangMasuks->sum('jumlah');
        $totalSupplier = Supplier::count();

        $dataKosong = match ($jenis) {
            'stok' => $barangs->isEmpty(),
            'barang_masuk' => $barangMasuks->isEmpty(),
            'barang_keluar' => $barangKeluars->isEmpty(),
            'rekomendasi' => $rekomendasis->isEmpty(),
            default => $barangs->isEmpty() && $barangMasuks->isEmpty() && $barangKeluars->isEmpty() && $rekomendasis->isEmpty(),
        };

        return compact(
            'periode',
            'jenis',
            'barangs',
            'barangMasuks',
            'barangKeluars',
            'rekomendasis',
            'totalBarang',
            'perluRestokCount',
            'totalNilaiPenjualan',
            'totalUnitKeluar',
            'totalUnitMasuk',
            'totalSupplier',
            'dataKosong'
        );
    }
}
