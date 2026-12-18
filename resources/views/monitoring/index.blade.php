@extends('layouts.app')

@section('title', 'Monitoring Data')
@section('page_title', 'Monitoring Data & Laporan')

@section('content')
<div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-zinc-300">
        <div class="px-4 py-3.5">
            <div class="text-xs text-zinc-600">Total jenis barang</div>
            <div class="text-xl font-bold text-[#141413] tabular-nums mt-0.5">{{ number_format($totalBarang) }}</div>
            <div class="text-xs text-zinc-600 mt-0.5">{{ $totalSupplier }} supplier terdaftar</div>
        </div>
        <div class="px-4 py-3.5">
            <div class="text-xs font-medium text-[#B42318]">Barang perlu restok</div>
            <div class="text-xl font-bold text-[#B42318] tabular-nums mt-0.5">{{ number_format($perluRestokCount) }}</div>
            <div class="text-xs text-zinc-600 mt-0.5">Prioritas SPK atau stok minimum</div>
        </div>
        <div class="px-4 py-3.5">
            <div class="text-xs text-zinc-600">Penjualan periode {{ $periode }}</div>
            <div class="text-xl font-bold text-[#141413] tabular-nums mt-0.5">Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }}</div>
            <div class="text-xs text-zinc-600 mt-0.5 tabular-nums">{{ number_format($totalUnitKeluar) }} unit keluar</div>
        </div>
        <div class="px-4 py-3.5">
            <div class="text-xs text-zinc-600">Barang masuk periode {{ $periode }}</div>
            <div class="text-xl font-bold text-[#166534] tabular-nums mt-0.5">{{ number_format($totalUnitMasuk) }} unit</div>
            <div class="text-xs text-zinc-600 mt-0.5">{{ $barangMasuks->count() }} catatan penerimaan</div>
        </div>
    </div>
</div>

<div class="bg-white border border-zinc-300 rounded-md p-5">
    <form method="GET" action="{{ route('monitoring.index') }}" class="flex flex-col md:flex-row md:items-end gap-4">
        <div class="flex-1">
            <label for="jenis" class="block text-xs font-semibold text-zinc-800 mb-1">Jenis data / laporan</label>
            <select id="jenis" name="jenis"
                    class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                <option value="ringkasan" @selected($jenis === 'ringkasan')>Ringkasan Lengkap (Stok, Masuk, Keluar &amp; SPK)</option>
                <option value="stok" @selected($jenis === 'stok')>Data Stok Barang</option>
                <option value="barang_masuk" @selected($jenis === 'barang_masuk')>Data Barang Masuk</option>
                <option value="barang_keluar" @selected($jenis === 'barang_keluar')>Data Barang Keluar / Penjualan</option>
                <option value="rekomendasi" @selected($jenis === 'rekomendasi')>Hasil Rekomendasi Restok (TOPSIS)</option>
            </select>
        </div>

        <div>
            <label for="periode" class="block text-xs font-semibold text-zinc-800 mb-1">Periode</label>
            <input type="month" id="periode" name="periode" value="{{ $periode }}"
                   class="rounded border border-zinc-300 px-3 py-2 text-sm tabular-nums bg-white">
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="px-4 py-2 rounded border border-zinc-300 bg-white hover:bg-zinc-100 text-[#141413] text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                Tampilkan
            </button>
            <a href="{{ route('monitoring.cetak', ['jenis' => $jenis, 'periode' => $periode]) }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan (PDF)
            </a>
        </div>
    </form>
</div>

@if($dataKosong)
    <div class="rounded-md border border-yellow-300 bg-yellow-50 p-6 text-center text-sm font-medium text-yellow-900">
        Data tidak tersedia untuk jenis laporan dan periode <span class="font-semibold tabular-nums">{{ $periode }}</span>.
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'rekomendasi']) && $rekomendasis->isNotEmpty())
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70">
            <h2 class="text-sm font-semibold text-[#141413]">Peringkat Rekomendasi Restok TOPSIS — {{ $periode }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">Peringkat</th>
                    <th class="px-4 py-2.5">Barang</th>
                    <th class="px-4 py-2.5">Supplier</th>
                    <th class="px-4 py-2.5 text-right">Sisa stok</th>
                    <th class="px-4 py-2.5 text-right">Jual/mgg</th>
                    <th class="px-4 py-2.5 text-right">Nilai V</th>
                    <th class="px-4 py-2.5">Prioritas</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($rekomendasis as $r)
                    @php
                        $badgeClass = match($r->status_prioritas) {
                            'Sangat Prioritas' => 'bg-red-50 text-[#B42318] border-red-300',
                            'Prioritas' => 'bg-yellow-100 text-yellow-900 border-yellow-300',
                            default => 'bg-green-50 text-[#166534] border-green-300',
                        };
                    @endphp
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 font-bold tabular-nums">{{ $r->peringkat }}</td>
                        <td class="px-4 py-2.5 font-medium text-[#141413]">{{ $r->barang->nama_barang ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $r->barang->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($r->sisa_stok) }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($r->rata_penjualan, 2, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-bold">{{ number_format($r->nilai_preferensi, 4) }}</td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded border text-xs font-semibold {{ $badgeClass }}">{{ $r->status_prioritas }}</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'stok']) && $barangs->isNotEmpty())
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70">
            <h2 class="text-sm font-semibold text-[#141413]">Rekap Stok Barang Saat Ini</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">Kode</th>
                    <th class="px-4 py-2.5">Nama barang</th>
                    <th class="px-4 py-2.5">Kategori</th>
                    <th class="px-4 py-2.5">Supplier</th>
                    <th class="px-4 py-2.5 text-right">Stok</th>
                    <th class="px-4 py-2.5 text-right">Stok min</th>
                    <th class="px-4 py-2.5 text-right">Harga beli</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($barangs as $b)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $b->kode_barang }}</td>
                        <td class="px-4 py-2.5 font-medium text-[#141413]">{{ $b->nama_barang }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $b->kategori }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $b->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold {{ $b->isStokMenipis() ? 'text-[#B42318]' : 'text-[#141413]' }}">
                            {{ number_format($b->stok) }} {{ $b->satuan }}
                        </td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs text-zinc-600">{{ number_format($b->stok_minimum) }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums text-xs">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'barang_masuk']) && $barangMasuks->isNotEmpty())
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70">
            <h2 class="text-sm font-semibold text-[#141413]">Data Barang Masuk — {{ $periode }}</h2>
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
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($barangMasuks as $bm)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 text-xs tabular-nums">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-2.5 font-medium text-[#141413]">{{ $bm->barang->nama_barang ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $bm->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-[#166534]">+{{ number_format($bm->jumlah) }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-600">{{ $bm->keterangan ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'barang_keluar']) && $barangKeluars->isNotEmpty())
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-300 bg-zinc-50/70">
            <h2 class="text-sm font-semibold text-[#141413]">Data Barang Keluar / Penjualan — {{ $periode }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-zinc-400/70 text-xs font-medium backdrop-blur-sm" style="background-color:rgba(82,82,91,.78);color:#fff">
                <tr>
                    <th class="px-4 py-2.5">Tanggal</th>
                    <th class="px-4 py-2.5">No. nota</th>
                    <th class="px-4 py-2.5">Barang</th>
                    <th class="px-4 py-2.5 text-right">Jumlah</th>
                    <th class="px-4 py-2.5 text-right">Subtotal</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($barangKeluars as $bk)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 text-xs tabular-nums">{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $bk->no_nota }}</td>
                        <td class="px-4 py-2.5 font-medium text-[#141413]">{{ $bk->barang->nama_barang ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-[#B42318]">-{{ number_format($bk->jumlah) }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold">Rp {{ number_format($bk->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
