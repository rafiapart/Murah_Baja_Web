<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelolaBarangKeluarController extends Controller
{
    public function index(Request $request): View
    {
        $periode = (string) $request->query('periode', '');

        $barangKeluars = BarangKeluar::with(['barang', 'user'])
            ->when($periode !== '' && preg_match('/^\d{4}-\d{2}$/', $periode), function ($q) use ($periode) {
                $start = Carbon::createFromFormat('Y-m', $periode)->startOfMonth()->toDateString();
                $end = Carbon::createFromFormat('Y-m', $periode)->endOfMonth()->toDateString();
                $q->whereBetween('tanggal_keluar', [$start, $end]);
            })
            ->orderByDesc('tanggal_keluar')
            ->orderByDesc('id')
            ->get();

        $barangs = Barang::with('supplier')->orderBy('nama_barang')->get();

        return view('barang_keluar.index', compact('barangKeluars', 'barangs', 'periode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', 'exists:barangs,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_keluar' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $saved = DB::transaction(function () use ($validated) {
            $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);
            $jumlah = (int) $validated['jumlah'];

            if ($barang->stok < $jumlah) {
                return false;
            }

            $ym = Carbon::parse($validated['tanggal_keluar'])->format('Ym');
            $nextSeq = (BarangKeluar::max('id') ?? 0) + 1;
            $noNota = sprintf('PJ-%s-%04d', $ym, $nextSeq);

            BarangKeluar::create([
                'no_nota' => $noNota,
                'barang_id' => $barang->id,
                'user_id' => Auth::id(),
                'jumlah' => $jumlah,
                'harga_jual' => $barang->harga_jual,
                'subtotal' => $jumlah * $barang->harga_jual,
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $barang->decrement('stok', $jumlah);

            return true;
        });

        if (! $saved) {
            return back()
                ->withInput()
                ->with('error', 'Stok barang tidak mencukupi untuk jumlah keluar yang diminta.');
        }

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar / penjualan berhasil disimpan dan stok dikurangi.');
    }

    public function destroy(BarangKeluar $barangKeluar): RedirectResponse
    {
        DB::transaction(function () use ($barangKeluar) {
            $barang = Barang::lockForUpdate()->findOrFail($barangKeluar->barang_id);
            $barang->increment('stok', $barangKeluar->jumlah);
            $barangKeluar->delete();
        });

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil dihapus dan stok dikembalikan.');
    }
}
