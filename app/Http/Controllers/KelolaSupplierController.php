<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelolaSupplierController extends Controller
{
    public function index(Request $request): View
    {
        $suppliers = Supplier::withCount('barangs')->orderBy('nama_supplier')->get();

        $editSupplier = null;
        if ($request->filled('edit')) {
            $editSupplier = Supplier::find($request->integer('edit'));
        }

        return view('supplier.index', compact('suppliers', 'editSupplier'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'lead_time' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        Supplier::create($validated);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil disimpan.');
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'lead_time' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $supplier->update($validated);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->barangs()->exists() || $supplier->barangMasuks()->exists()) {
            return redirect()->route('supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena masih terhubung dengan data barang.');
        }

        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil dihapus.');
    }
}
