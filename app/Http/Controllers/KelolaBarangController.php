<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelolaBarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $barangs = Barang::with('supplier')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kode_barang')
            ->get();

        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $kategoris = Barang::query()->distinct()->orderBy('kategori')->pluck('kategori');

        $editBarang = null;
        if ($request->filled('edit')) {
            $editBarang = Barang::find($request->integer('edit'));
        }

        return view('barang.index', compact(
            'barangs',
            'suppliers',
            'kategoris',
            'editBarang',
            'search',
            'kategori'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'kode_barang' => ['required', 'string', 'max:20', 'unique:barangs,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'gte:harga_beli'],
        ], [
            'harga_jual.gte' => 'Harga jual tidak boleh lebih kecil dari harga beli.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil disimpan.');
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'kode_barang' => ['required', 'string', 'max:20', 'unique:barangs,kode_barang,'.$barang->id],
            'nama_barang' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'gte:harga_beli'],
        ], [
            'harga_jual.gte' => 'Harga jual tidak boleh lebih kecil dari harga beli.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        try {
            $barang->delete();
        } catch (QueryException) {
            return redirect()->route('barang.index')->with('error', 'Data barang tidak dapat dihapus karena masih memiliki riwayat transaksi.');
        }

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
