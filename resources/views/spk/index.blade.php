@extends('layouts.app')

@section('title', 'Dashboard Rekomendasi Stok (SPK)')
@section('page_title', 'Dashboard Rekomendasi Stok Barang (SPK TOPSIS)')

@section('content')
@php
    $totalAlternatif = $hasilRekomendasis->count();
    $sangatPrioritas = $hasilRekomendasis->where('status_prioritas', 'Sangat Prioritas')->count();
    $prioritas = $hasilRekomendasis->where('status_prioritas', 'Prioritas')->count();
    $belumMendesak = $hasilRekomendasis->where('status_prioritas', 'Belum Mendesak')->count();
@endphp

<div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-zinc-300 border-b border-zinc-300 bg-[#F9F9F8]">
        <div class="px-4 py-3">
            <div class="text-xs text-zinc-600">Alternatif barang ({{ $periode }})</div>
            <div class="text-lg font-bold text-[#141413] tabular-nums mt-0.5">{{ $totalAlternatif }} item</div>
        </div>
        <div class="px-4 py-3">
            <div class="text-xs text-[#B42318] font-medium">Sangat Prioritas (V &ge; 0,60)</div>
            <div class="text-lg font-bold text-[#B42318] tabular-nums mt-0.5">{{ $sangatPrioritas }} item</div>
        </div>
        <div class="px-4 py-3">
            <div class="text-xs text-yellow-900 font-medium">Prioritas (0,40 &ndash; 0,59)</div>
            <div class="text-lg font-bold text-yellow-900 tabular-nums mt-0.5">{{ $prioritas }} item</div>
        </div>
        <div class="px-4 py-3">
            <div class="text-xs text-[#166534] font-medium">Belum Mendesak (V &lt; 0,40)</div>
            <div class="text-lg font-bold text-[#166534] tabular-nums mt-0.5">{{ $belumMendesak }} item</div>
        </div>
    </div>

    <div class="px-5 py-3.5 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-bold text-[#141413]">Peringkat Prioritas Restok — Periode {{ $periode }}</h2>
            <p class="text-xs text-zinc-600">Urutan barang paling mendesak dipesan berdasarkan nilai preferensi TOPSIS (V).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($availablePeriodes->isNotEmpty())
                <span class="text-xs text-zinc-600">Periode tersimpan:</span>
                @foreach($availablePeriodes as $p)
                    <a href="{{ route('spk.index', ['periode' => $p]) }}"
                       class="px-2 py-0.5 rounded text-xs tabular-nums border focus-visible:outline-2 focus-visible:outline-[#175CD3] {{ $p === $periode ? 'bg-[#175CD3] text-white border-[#175CD3]' : 'border-zinc-300 text-zinc-700 hover:bg-zinc-100' }}">
                        {{ $p }}
                    </a>
                @endforeach
            @endif
        </div>
    </div>

    @if($hasilRekomendasis->isEmpty())
        <div class="p-8 text-center text-sm text-zinc-600">
            Hasil perhitungan TOPSIS untuk periode <span class="tabular-nums font-semibold">{{ $periode }}</span> belum tersedia. Gunakan formulir di bawah untuk menghitung.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 border-b border-zinc-300 text-xs font-semibold text-zinc-700">
                <tr>
                    <th class="px-4 py-2.5">Rank</th>
                    <th class="px-4 py-2.5">Barang</th>
                    <th class="px-4 py-2.5">Supplier</th>
                    <th class="px-4 py-2.5 text-right">Sisa stok</th>
                    <th class="px-4 py-2.5 text-right">Jual/mgg</th>
                    <th class="px-4 py-2.5 text-right">Lead time</th>
                    <th class="px-4 py-2.5 text-right">Margin</th>
                    <th class="px-4 py-2.5 text-right">Harga beli</th>
                    <th class="px-4 py-2.5 text-right">D+</th>
                    <th class="px-4 py-2.5 text-right">D-</th>
                    <th class="px-4 py-2.5 w-36">Nilai V</th>
                    <th class="px-4 py-2.5">Status prioritas</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($hasilRekomendasis as $hasil)
                    @php
                        $badgeClass = match($hasil->status_prioritas) {
                            'Sangat Prioritas' => 'bg-red-50 text-[#B42318] border-red-300',
                            'Prioritas' => 'bg-yellow-100 text-yellow-900 border-yellow-300',
                            default => 'bg-green-50 text-[#166534] border-green-300',
                        };
                        $barColor = match($hasil->status_prioritas) {
                            'Sangat Prioritas' => 'bg-[#B42318]',
                            'Prioritas' => 'bg-yellow-700',
                            default => 'bg-[#166534]',
                        };
                        $pct = min(100, max(4, round($hasil->nilai_preferensi * 100)));
                    @endphp
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 font-bold tabular-nums text-[#141413]">#{{ $hasil->peringkat }}</td>
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-[#141413]">{{ $hasil->barang->nama_barang }}</div>
                            <div class="text-xs tabular-nums text-zinc-600">{{ $hasil->barang->kode_barang }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $hasil->barang->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($hasil->sisa_stok, 0, ',', '.') }} {{ $hasil->barang->satuan }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($hasil->rata_penjualan, 2, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($hasil->lead_time, 0) }} hari</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">{{ number_format($hasil->margin_persen, 0) }}%</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">Rp {{ number_format($hasil->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right text-xs tabular-nums text-zinc-600">{{ number_format($hasil->d_plus, 4) }}</td>
                        <td class="px-4 py-2.5 text-right text-xs tabular-nums text-zinc-600">{{ number_format($hasil->d_min, 4) }}</td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold tabular-nums text-[#141413] w-12">{{ number_format($hasil->nilai_preferensi, 4) }}</span>
                                <div class="flex-1 h-1.5 bg-zinc-200 rounded-sm overflow-hidden">
                                    <div class="h-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $badgeClass }}">
                                {{ $hasil->status_prioritas }}
                            </span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="bg-white border border-zinc-300 rounded-md p-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 pb-3 border-b border-zinc-200">
        <div>
            <h2 class="text-sm font-bold text-[#141413]">Kriteria &amp; Bobot Penilaian TOPSIS</h2>
            <p class="text-xs text-zinc-600">Sesuaikan bobot kriteria lalu klik Hitung TOPSIS (total seluruh bobot wajib bernilai 1.00).</p>
        </div>
        <form method="GET" action="{{ route('spk.index') }}" class="flex items-center gap-2">
            <label for="filter-periode" class="text-xs font-medium text-zinc-700">Muat periode:</label>
            <input type="month" id="filter-periode" name="periode" value="{{ $periode }}"
                   class="rounded border border-zinc-300 px-2.5 py-1.5 text-xs tabular-nums bg-white">
            <button type="submit" class="px-3 py-1.5 rounded border border-zinc-300 bg-white text-xs font-medium text-[#141413] hover:bg-zinc-100 cursor-pointer">
                Muat
            </button>
        </form>
    </div>

    <form action="{{ route('spk.hitung') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div>
                <label for="periode" class="block text-xs font-semibold text-zinc-800 mb-1">Periode hitung</label>
                <input type="month" id="periode" name="periode" value="{{ old('periode', $periode) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm font-mono tabular-nums bg-white">
            </div>

            @foreach($kriterias as $k)
                <div>
                    <label for="bobot_{{ $k->kode_kriteria }}" class="block text-xs font-semibold text-zinc-800 mb-1">
                        {{ $k->kode_kriteria }}: {{ $k->nama_kriteria }}
                        <span class="ml-1 inline-block px-1.5 py-0.5 rounded text-[11px] font-medium {{ $k->jenis === 'cost' ? 'bg-red-50 text-[#B42318] border border-red-200' : 'bg-blue-50 text-[#175CD3] border border-blue-200' }}">
                            {{ $k->jenis }}
                        </span>
                    </label>
                    <input type="number" step="0.01" min="0" max="1"
                           id="bobot_{{ $k->kode_kriteria }}"
                           name="bobot[{{ $k->kode_kriteria }}]"
                           value="{{ old('bobot.'.$k->kode_kriteria, number_format($k->bobot, 2, '.', '')) }}"
                           required
                           oninput="updateBobotTotal()"
                           class="bobot-input w-full rounded border border-zinc-300 px-3 py-2 text-sm font-mono tabular-nums bg-white">
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-zinc-200">
            <div class="text-xs text-zinc-700">
                Total bobot saat ini:
                <span id="total-bobot-badge" class="font-bold tabular-nums px-2 py-0.5 rounded bg-green-50 text-[#166534] border border-green-300">1.00</span>
                <span id="total-bobot-note" class="ml-2 text-[#B42318] font-medium hidden">Total bobot harus tepat 1.00</span>
            </div>

            <button type="submit"
                    class="px-4 py-2 rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold transition-colors cursor-pointer">
                Hitung TOPSIS
            </button>
        </div>
    </form>
</div>

@if($breakdown)
    <details class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <summary class="px-5 py-3.5 text-sm font-bold text-[#141413] cursor-pointer hover:bg-zinc-50 select-none">
            Rincian Matriks Perhitungan TOPSIS (X, R, Y, dan Solusi Ideal A+ / A-)
        </summary>
        <div class="p-5 border-t border-zinc-300 space-y-6">
            <div>
                <h3 class="text-xs font-bold text-[#141413] mb-2">1. Matriks Keputusan (X) &amp; Nilai Pembagi</h3>
                <div class="overflow-x-auto border border-zinc-300 rounded">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-zinc-50 border-b border-zinc-300 text-zinc-700">
                        <tr>
                            <th class="px-3 py-2">Barang</th>
                            @foreach($breakdown['kriterias'] as $k)
                                <th class="px-3 py-2 text-right">{{ $k->kode_kriteria }} ({{ $k->nama_kriteria }})</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200">
                        @foreach($breakdown['barangs'] as $b)
                            <tr>
                                <td class="px-3 py-2 font-medium text-[#141413]">{{ $b->nama_barang }}</td>
                                @foreach($breakdown['kriterias'] as $k)
                                    <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['matrix_x'][$b->id][$k->kode_kriteria], 2, ',', '.') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="bg-zinc-50 font-semibold">
                            <td class="px-3 py-2">Pembagi (&radic;&Sigma;x&sup2;)</td>
                            @foreach($breakdown['kriterias'] as $k)
                                <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['divisors'][$k->kode_kriteria], 4) }}</td>
                            @endforeach
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold text-[#141413] mb-2">2. Matriks Keputusan Ternormalisasi (R)</h3>
                <div class="overflow-x-auto border border-zinc-300 rounded">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-zinc-50 border-b border-zinc-300 text-zinc-700">
                        <tr>
                            <th class="px-3 py-2">Barang</th>
                            @foreach($breakdown['kriterias'] as $k)
                                <th class="px-3 py-2 text-right">{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200">
                        @foreach($breakdown['barangs'] as $b)
                            <tr>
                                <td class="px-3 py-2 font-medium text-[#141413]">{{ $b->nama_barang }}</td>
                                @foreach($breakdown['kriterias'] as $k)
                                    <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['matrix_r'][$b->id][$k->kode_kriteria], 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold text-[#141413] mb-2">3. Matriks Ternormalisasi Terbobot (Y) &amp; Solusi Ideal (A+ / A-)</h3>
                <div class="overflow-x-auto border border-zinc-300 rounded">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-zinc-50 border-b border-zinc-300 text-zinc-700">
                        <tr>
                            <th class="px-3 py-2">Barang</th>
                            @foreach($breakdown['kriterias'] as $k)
                                <th class="px-3 py-2 text-right">{{ $k->kode_kriteria }} (w={{ number_format($breakdown['weights'][$k->kode_kriteria], 2) }})</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200">
                        @foreach($breakdown['barangs'] as $b)
                            <tr>
                                <td class="px-3 py-2 font-medium text-[#141413]">{{ $b->nama_barang }}</td>
                                @foreach($breakdown['kriterias'] as $k)
                                    <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['matrix_y'][$b->id][$k->kode_kriteria], 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="bg-green-50 font-semibold text-[#166534]">
                            <td class="px-3 py-2">Solusi Ideal Positif (A+)</td>
                            @foreach($breakdown['kriterias'] as $k)
                                <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['ideal_pos'][$k->kode_kriteria], 4) }}</td>
                            @endforeach
                        </tr>
                        <tr class="bg-red-50 font-semibold text-[#B42318]">
                            <td class="px-3 py-2">Solusi Ideal Negatif (A-)</td>
                            @foreach($breakdown['kriterias'] as $k)
                                <td class="px-3 py-2 text-right tabular-nums">{{ number_format($breakdown['ideal_neg'][$k->kode_kriteria], 4) }}</td>
                            @endforeach
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </details>
@endif
@endsection

@push('scripts')
<script>
    function updateBobotTotal() {
        const inputs = document.querySelectorAll('.bobot-input');
        let sum = 0;
        inputs.forEach((el) => {
            const val = parseFloat(el.value);
            if (!isNaN(val)) sum += val;
        });

        const badge = document.getElementById('total-bobot-badge');
        const note = document.getElementById('total-bobot-note');
        badge.textContent = sum.toFixed(2);

        if (Math.abs(sum - 1.0) <= 0.0001) {
            badge.className = 'font-bold tabular-nums px-2 py-0.5 rounded bg-green-50 text-[#166534] border border-green-300';
            note.classList.add('hidden');
        } else {
            badge.className = 'font-bold tabular-nums px-2 py-0.5 rounded bg-red-50 text-[#B42318] border border-red-300';
            note.classList.remove('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', updateBobotTotal);
</script>
@endpush
