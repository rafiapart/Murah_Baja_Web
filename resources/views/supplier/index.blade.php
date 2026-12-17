@extends('layouts.app')

@section('title', 'Kelola Supplier')
@section('page_title', 'Kelola Data Supplier')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <div class="xl:col-span-2 bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-3.5 border-b border-zinc-300">
            <h2 class="text-sm font-bold text-[#141413]">Daftar Supplier ({{ $suppliers->count() }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 border-b border-zinc-300 text-xs font-semibold text-zinc-700">
                <tr>
                    <th class="px-4 py-2.5">Nama supplier</th>
                    <th class="px-4 py-2.5">No. telepon</th>
                    <th class="px-4 py-2.5">Alamat</th>
                    <th class="px-4 py-2.5 text-right">Lead time</th>
                    <th class="px-4 py-2.5 text-right">Barang</th>
                    <th class="px-4 py-2.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @forelse($suppliers as $s)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 font-semibold text-[#141413]">{{ $s->nama_supplier }}</td>
                        <td class="px-4 py-2.5 text-xs font-mono text-zinc-700 tabular-nums">{{ $s->no_telp }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-600">{{ $s->alamat }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-medium">{{ $s->lead_time }} hari</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs text-zinc-600">{{ $s->barangs_count }}</td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                            <a href="{{ route('supplier.index', ['edit' => $s->id]) }}"
                               class="text-xs font-semibold text-[#175CD3] hover:underline mr-2">Ubah</a>
                            <form action="{{ route('supplier.destroy', $s) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus supplier {{ $s->nama_supplier }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-[#B42318] hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-600">Daftar supplier kosong. Tambahkan pemasok melalui formulir di samping.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md p-5 h-fit">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-200">
            <h2 class="text-sm font-bold text-[#141413]">{{ $editSupplier ? 'Ubah Data Supplier' : 'Tambah Supplier Baru' }}</h2>
            @if($editSupplier)
                <a href="{{ route('supplier.index') }}" class="text-xs text-zinc-600 hover:text-[#141413]">Batal</a>
            @endif
        </div>

        <form action="{{ $editSupplier ? route('supplier.update', $editSupplier) : route('supplier.store') }}" method="POST" class="space-y-3">
            @csrf
            @if($editSupplier)
                @method('PUT')
            @endif

            <div>
                <label for="nama_supplier" class="block text-xs font-semibold text-zinc-800 mb-1">Nama supplier</label>
                <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier', $editSupplier?->nama_supplier) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <div>
                <label for="no_telp" class="block text-xs font-semibold text-zinc-800 mb-1">No. telepon</label>
                <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $editSupplier?->no_telp) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <div>
                <label for="lead_time" class="block text-xs font-semibold text-zinc-800 mb-1">Lead time pengiriman (hari)</label>
                <input type="number" min="1" max="365" id="lead_time" name="lead_time" value="{{ old('lead_time', $editSupplier?->lead_time ?? 3) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-zinc-800 mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required
                          class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">{{ old('alamat', $editSupplier?->alamat) }}</textarea>
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                {{ $editSupplier ? 'Simpan Perubahan' : 'Simpan Supplier' }}
            </button>
        </form>
    </div>
</div>
@endsection
