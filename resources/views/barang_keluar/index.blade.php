@extends('layouts.app')

@section('title', 'Barang Keluar / Penjualan')
@section('page_title', 'Kelola Barang Keluar / Penjualan')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <div class="xl:col-span-2 bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-semibold text-[#141413]">Riwayat Barang Keluar / Penjualan <span class="ml-1 text-xs font-medium text-zinc-500">({{ $barangKeluars->count() }})</span></h2>
            <form method="GET" action="{{ route('barang-keluar.index') }}" class="flex items-center gap-2">
                <input type="month" name="periode" value="{{ $periode }}"
                       class="rounded border border-zinc-300 px-2.5 py-1.5 text-xs tabular-nums bg-white">
                <button type="submit" class="px-3 py-1.5 rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-xs font-medium cursor-pointer">Filter</button>
                @if($periode !== '')
                    <a href="{{ route('barang-keluar.index') }}" class="px-2.5 py-1.5 rounded border border-zinc-300 text-xs text-zinc-700 hover:bg-zinc-100">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">No. nota &amp; tanggal</th>
                    <th class="px-4 py-2.5">Barang</th>
                    <th class="px-4 py-2.5 text-right">Jumlah</th>
                    <th class="px-4 py-2.5 text-right">Harga jual</th>
                    <th class="px-4 py-2.5 text-right">Subtotal</th>
                    <th class="px-4 py-2.5 text-right">Edit</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @forelse($barangKeluars as $bk)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 whitespace-nowrap">
                            <div class="text-xs text-[#141413]">{{ $bk->no_nota }}</div>
                            <div class="text-xs tabular-nums text-zinc-600">{{ $bk->tanggal_keluar->format('d/m/Y') }}</div>
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-[#141413]">{{ $bk->barang->nama_barang ?? '-' }}</div>
                            <div class="text-xs text-zinc-600">{{ $bk->keterangan ?? ($bk->barang->kode_barang ?? '') }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-[#B42318]">-{{ number_format($bk->jumlah) }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs">Rp {{ number_format($bk->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold">Rp {{ number_format($bk->subtotal, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <form action="{{ route('barang-keluar.destroy', $bk) }}" method="POST"
                                  data-confirm="Batalkan transaksi {{ $bk->no_nota }}? Stok barang akan dikembalikan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-[#B42318] hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-600">Transaksi barang keluar kosong pada periode ini.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md p-5 h-fit">
        <h2 class="text-sm font-bold text-[#141413] mb-4 pb-3 border-b border-zinc-200">Catat Barang Keluar / Penjualan</h2>

        <form action="{{ route('barang-keluar.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label for="barang_id" class="block text-xs font-semibold text-zinc-800 mb-1">Pilih barang</label>
                <select id="barang_id" name="barang_id" required onchange="updateKeluarPreview()"
                        class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}"
                                data-stok="{{ $b->stok }}"
                                data-harga="{{ $b->harga_jual }}"
                                data-satuan="{{ $b->satuan }}"
                                @selected((string) old('barang_id') === (string) $b->id)>
                            {{ $b->kode_barang }} — {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-zinc-800 mb-1">Jumlah keluar</label>
                    <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required
                           oninput="updateKeluarPreview()"
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
                </div>
                <div>
                    <label for="tanggal_keluar" class="block text-xs font-semibold text-zinc-800 mb-1">Tanggal keluar</label>
                    <input type="date" id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar', now()->toDateString()) }}" required
                           class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>

            <div id="preview-box" class="rounded bg-[#F9F9F8] border border-zinc-300 p-3 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-zinc-600">Stok tersedia:</span>
                    <span id="preview-stok" class="font-semibold text-[#141413] tabular-nums">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-600">Estimasi subtotal:</span>
                    <span id="preview-subtotal" class="font-bold text-[#141413] tabular-nums">Rp 0</span>
                </div>
                <div id="preview-warning" class="text-[#B42318] font-semibold hidden">Jumlah melebihi stok tersedia!</div>
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-semibold text-zinc-800 mb-1">Keterangan (opsional)</label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                       placeholder="Contoh: Penjualan proyek Cianjur"
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                Simpan Barang Keluar
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateKeluarPreview() {
        const select = document.getElementById('barang_id');
        const qtyInput = document.getElementById('jumlah');
        const stokEl = document.getElementById('preview-stok');
        const subtotalEl = document.getElementById('preview-subtotal');
        const warnEl = document.getElementById('preview-warning');

        const opt = select.options[select.selectedIndex];
        const qty = parseInt(qtyInput.value || '0', 10);

        if (!opt || !opt.value) {
            stokEl.textContent = '-';
            subtotalEl.textContent = 'Rp 0';
            warnEl.classList.add('hidden');
            return;
        }

        const stok = parseInt(opt.dataset.stok || '0', 10);
        const harga = parseFloat(opt.dataset.harga || '0');
        const satuan = opt.dataset.satuan || '';

        stokEl.textContent = `${stok.toLocaleString('id-ID')} ${satuan}`;
        subtotalEl.textContent = `Rp ${(qty * harga).toLocaleString('id-ID')}`;

        if (qty > stok) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', updateKeluarPreview);
</script>
@endpush
