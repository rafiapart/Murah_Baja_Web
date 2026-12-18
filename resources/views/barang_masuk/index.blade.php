@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('page_title', 'Kelola Barang Masuk')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <div class="xl:col-span-2 bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-semibold text-[#141413]">Riwayat Barang Masuk <span class="ml-1 text-xs font-medium text-zinc-500">({{ $barangMasuks->count() }})</span></h2>
            <form method="GET" action="{{ route('barang-masuk.index') }}" class="flex items-center gap-2">
                <input type="month" name="periode" value="{{ $periode }}"
                       class="rounded border border-zinc-300 px-2.5 py-1.5 text-xs tabular-nums bg-white">
                <button type="submit" class="px-3 py-1.5 rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-xs font-medium cursor-pointer">Filter</button>
                @if($periode !== '')
                    <a href="{{ route('barang-masuk.index') }}" class="px-2.5 py-1.5 rounded border border-zinc-300 text-xs text-zinc-700 hover:bg-zinc-100">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">Tanggal</th>
                    <th class="px-4 py-2.5">Barang</th>
                    <th class="px-4 py-2.5">Supplier</th>
                    <th class="px-4 py-2.5 text-right">Jumlah</th>
                    <th class="px-4 py-2.5">Keterangan</th>
                    <th class="px-4 py-2.5 text-right">Edit</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @forelse($barangMasuks as $bm)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 text-xs tabular-nums whitespace-nowrap">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-[#141413]">{{ $bm->barang->nama_barang ?? '-' }}</div>
                            <div class="text-xs text-zinc-600">{{ $bm->barang->kode_barang ?? '' }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $bm->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-[#166534]">+{{ number_format($bm->jumlah) }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-600">{{ $bm->keterangan ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <form action="{{ route('barang-masuk.destroy', $bm) }}" method="POST"
                                  data-confirm="Hapus riwayat barang masuk ini? Stok akan dikurangi kembali.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-[#B42318] hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-600">Catatan barang masuk kosong pada periode ini.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md p-5 h-fit">
        <h2 class="text-sm font-bold text-[#141413] mb-4 pb-3 border-b border-zinc-200">Catat Barang Masuk</h2>

        <form action="{{ route('barang-masuk.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label for="barang_id" class="block text-xs font-semibold text-zinc-800 mb-1">Pilih barang</label>
                <select id="barang_id" name="barang_id" required onchange="syncDefaultSupplier()"
                        class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}" data-supplier="{{ $b->supplier_id }}" @selected((string) old('barang_id') === (string) $b->id)>
                            {{ $b->kode_barang }} — {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="supplier_id" class="block text-xs font-semibold text-zinc-800 mb-1">Supplier</label>
                <select id="supplier_id" name="supplier_id" required
                        class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih supplier --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" @selected((string) old('supplier_id') === (string) $s->id)>{{ $s->nama_supplier }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-zinc-800 mb-1">Jumlah masuk</label>
                    <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
                <div>
                    <label for="tanggal_masuk" class="block text-xs font-semibold text-zinc-800 mb-1">Tanggal masuk</label>
                    <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', now()->toDateString()) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-semibold text-zinc-800 mb-1">Keterangan (opsional)</label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                       placeholder="Contoh: Restok PO #12"
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                Simpan Barang Masuk
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function syncDefaultSupplier() {
        const barangSelect = document.getElementById('barang_id');
        const supplierSelect = document.getElementById('supplier_id');
        const opt = barangSelect.options[barangSelect.selectedIndex];
        if (opt && opt.dataset.supplier) {
            supplierSelect.value = opt.dataset.supplier;
        }
    }
</script>
@endpush
