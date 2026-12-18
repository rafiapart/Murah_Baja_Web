@extends('layouts.app')

@section('title', 'Kelola Barang')
@section('page_title', 'Kelola Data Barang')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <div class="xl:col-span-2 bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-semibold text-[#141413]">Daftar Barang <span class="ml-1 text-xs font-medium text-zinc-500">({{ $barangs->count() }})</span></h2>
            <form method="GET" action="{{ route('barang.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode atau nama..."
                       class="rounded border border-zinc-300 px-3 py-1.5 text-xs bg-white">
                <select name="kategori" class="rounded border border-zinc-300 px-2.5 py-1.5 text-xs bg-white">
                    <option value="">Semua kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-xs font-medium cursor-pointer">
                    Filter
                </button>
                @if($search !== '' || $kategori !== '')
                    <a href="{{ route('barang.index') }}" class="px-2.5 py-1.5 rounded border border-zinc-300 text-xs text-zinc-700 hover:bg-zinc-100">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">Kode &amp; nama barang</th>
                    <th class="px-4 py-2.5">Kategori</th>
                    <th class="px-4 py-2.5">Supplier</th>
                    <th class="px-4 py-2.5 text-right">Stok / min</th>
                    <th class="px-4 py-2.5 text-right">Harga beli</th>
                    <th class="px-4 py-2.5 text-right">Harga jual</th>
                    <th class="px-4 py-2.5 text-right">Margin</th>
                    <th class="px-4 py-2.5 text-right">Edit</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @forelse($barangs as $b)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-[#141413]">{{ $b->nama_barang }}</div>
                            <div class="text-xs text-zinc-600"><span class="font-mono">{{ $b->kode_barang }}</span> ({{ $b->satuan }})</div>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $b->kategori }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $b->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">
                            <span class="font-semibold {{ $b->isStokMenipis() ? 'text-[#B42318]' : 'text-[#141413]' }}">
                                {{ number_format($b->stok) }}
                            </span>
                            <span class="text-xs text-zinc-500">/ {{ number_format($b->stok_minimum) }}</span>
                        </td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs font-semibold text-[#166534]">{{ $b->margin_persen }}%</td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                            <a href="{{ route('barang.index', ['edit' => $b->id]) }}"
                               class="text-xs font-semibold text-[#175CD3] hover:underline mr-2">Ubah</a>
                            <form action="{{ route('barang.destroy', $b) }}" method="POST" class="inline"
                                  data-confirm="Hapus barang {{ $b->nama_barang }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-[#B42318] hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-zinc-600">Daftar barang kosong. Tambahkan barang pertama lewat formulir di samping.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md p-5 h-fit">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-200">
            <h2 class="text-sm font-bold text-[#141413]">{{ $editBarang ? 'Ubah Data Barang' : 'Tambah Barang Baru' }}</h2>
            @if($editBarang)
                <a href="{{ route('barang.index') }}" class="text-xs text-zinc-600 hover:text-[#141413]">Batal</a>
            @endif
        </div>

        <form action="{{ $editBarang ? route('barang.update', $editBarang) : route('barang.store') }}" method="POST" class="space-y-3">
            @csrf
            @if($editBarang)
                @method('PUT')
            @endif

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="kode_barang" class="block text-xs font-semibold text-zinc-800 mb-1">Kode barang</label>
                    <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $editBarang?->kode_barang) }}" required
                           placeholder="BRG-007"
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-zinc-800 mb-1">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $editBarang?->kategori) }}" required
                           placeholder="Baja Ringan"
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>

            <div>
                <label for="nama_barang" class="block text-xs font-semibold text-zinc-800 mb-1">Nama barang</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $editBarang?->nama_barang) }}" required
                       placeholder="Contoh: Canal C75 0,75 mm (6 m)"
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <div>
                <label for="supplier_id" class="block text-xs font-semibold text-zinc-800 mb-1">Supplier utama</label>
                <select id="supplier_id" name="supplier_id" required
                        class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih supplier --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" @selected((string) old('supplier_id', $editBarang?->supplier_id) === (string) $s->id)>
                            {{ $s->nama_supplier }} (Lead time {{ $s->lead_time }} hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-zinc-800 mb-1">Satuan</label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $editBarang?->satuan ?? 'batang') }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label for="stok" class="block text-xs font-semibold text-zinc-800 mb-1">Stok</label>
                    <input type="number" min="0" id="stok" name="stok" value="{{ old('stok', $editBarang?->stok ?? 0) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
                <div>
                    <label for="stok_minimum" class="block text-xs font-semibold text-zinc-800 mb-1">Stok min</label>
                    <input type="number" min="0" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', $editBarang?->stok_minimum ?? 15) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="harga_beli" class="block text-xs font-semibold text-zinc-800 mb-1">Harga beli (Rp)</label>
                    <input type="number" min="0" step="100" id="harga_beli" name="harga_beli" value="{{ old('harga_beli', $editBarang?->harga_beli) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
                <div>
                    <label for="harga_jual" class="block text-xs font-semibold text-zinc-800 mb-1">Harga jual (Rp)</label>
                    <input type="number" min="0" step="100" id="harga_jual" name="harga_jual" value="{{ old('harga_jual', $editBarang?->harga_jual) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                {{ $editBarang ? 'Simpan Perubahan' : 'Simpan Barang' }}
            </button>
        </form>
    </div>
</div>
@endsection
