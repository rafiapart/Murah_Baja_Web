<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelolaBarangMasukController extends Controller
{
    public function index(Request $request): View
    {
        $periode = (string) $request->query('periode', '');

        $barangMasuks = BarangMasuk::with(['barang', 'supplier', 'user'])
            ->when($periode !== '' && preg_match('/^\d{4}-\d{2}$/', $periode), function ($q) use ($periode) {
                $q->where('tanggal_masuk', 'like', "{$periode}-%");
            })
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->get();

        $barangs = Barang::with('supplier')->orderBy('nama_barang')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang_masuk.index', compact('barangMasuks', 'barangs', 'suppliers', 'periode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', 'exists:barangs,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);

            BarangMasuk::create([
                'barang_id' => $barang->id,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => Auth::id(),
                'jumlah' => $validated['jumlah'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $barang->increment('stok', (int) $validated['jumlah']);
        });

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil disimpan dan stok barang diperbarui.');
    }

    public function destroy(BarangMasuk $barangMasuk): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($barangMasuk) {
            $barang = Barang::lockForUpdate()->findOrFail($barangMasuk->barang_id);
            if ($barang->stok < $barangMasuk->jumlah) {
                return false;
            }
            $barang->decrement('stok', $barangMasuk->jumlah);
            $barangMasuk->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('barang-masuk.index')
                ->with('error', 'Riwayat barang masuk tidak bisa dihapus karena stok saat ini lebih kecil dari jumlah masuk.');
        }

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus dan stok disesuaikan.');
    }
}
