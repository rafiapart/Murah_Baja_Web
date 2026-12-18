<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ ucfirst(str_replace('_', ' ', $jenis)) }} — {{ $periode }}</title>
    <style>
        /* avoid-ai-design-ignore: T7 */
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #141413; line-height: 1.4; }
        .header { border-bottom: 2px solid #141413; padding-bottom: 8px; margin-bottom: 12px; }
        .store { font-size: 14px; font-weight: bold; color: #141413; }
        .title { font-size: 11px; font-weight: bold; color: #3f3f46; margin-top: 2px; }
        .meta { font-size: 9px; color: #52525b; margin-top: 4px; }
        h2 { font-size: 11px; margin: 14px 0 6px; color: #141413; border-bottom: 1px solid #d4d4d8; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #d4d4d8; padding: 5px 6px; text-align: left; }
        th { background-color: #f4f4f2; font-weight: bold; font-size: 9px; }
        .num { text-align: right; }
        .summary { margin-bottom: 10px; background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px; }
        .report-section { page-break-inside: auto; break-inside: auto; }
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; break-inside: avoid-page; }
        thead { display: table-header-group; }
        h2 { page-break-after: avoid; break-after: avoid-page; }
        .footer { margin-top: 24px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
<div class="header">
    <div class="store">Toko Murah Baja (Cianjur)</div>
    <div class="meta">
        Laporan: <strong>{{ strtoupper(str_replace('_', ' ', $jenis)) }}</strong> |
        Periode: <strong>{{ $periode }}</strong> |
        Dicetak oleh: {{ $dicetakOleh }} ({{ $dicetakPada }})
    </div>
    <div class="title">SISTEM INFORMASI PENGELOLAAN RESTOK BARANG DENGAN METODE TOPSIS PADA TOKO MURAH BAJA</div>
</div>

<div class="summary">
    <strong>Ringkasan:</strong>
    Total Jenis Barang: {{ $totalBarang }} |
    Perlu Restok: {{ $perluRestokCount }} |
    Barang Masuk ({{ $periode }}): {{ number_format($totalUnitMasuk) }} unit |
    Penjualan ({{ $periode }}): {{ number_format($totalUnitKeluar) }} unit (Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }})
</div>

@if(in_array($jenis, ['ringkasan', 'rekomendasi']) && $rekomendasis->isNotEmpty())
    <div class="report-section">
    <h2>Hasil Rekomendasi Restok Metode TOPSIS (Periode {{ $periode }})</h2>
    <table>
        <thead>
        <tr>
            <th>Peringkat</th>
            <th>Nama Barang</th>
            <th>Supplier</th>
            <th class="num">Stok</th>
            <th class="num">Jual/Mgg</th>
            <th class="num">D+</th>
            <th class="num">D-</th>
            <th class="num">Nilai V</th>
            <th>Prioritas</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rekomendasis as $r)
            <tr>
                <td>{{ $r->peringkat }}</td>
                <td>{{ $r->barang->nama_barang ?? '-' }}</td>
                <td>{{ $r->barang->supplier->nama_supplier ?? '-' }}</td>
                <td class="num">{{ number_format($r->sisa_stok) }}</td>
                <td class="num">{{ number_format($r->rata_penjualan, 2, ',', '.') }}</td>
                <td class="num">{{ number_format($r->d_plus, 4) }}</td>
                <td class="num">{{ number_format($r->d_min, 4) }}</td>
                <td class="num"><strong>{{ number_format($r->nilai_preferensi, 4) }}</strong></td>
                <td>{{ $r->status_prioritas }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'stok']) && $barangs->isNotEmpty())
    <div class="report-section">
    <h2>Data Stok Barang</h2>
    <table>
        <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Supplier</th>
            <th class="num">Stok</th>
            <th class="num">Stok Min</th>
            <th class="num">Harga Beli</th>
            <th class="num">Harga Jual</th>
        </tr>
        </thead>
        <tbody>
        @foreach($barangs as $b)
            <tr>
                <td>{{ $b->kode_barang }}</td>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->kategori }}</td>
                <td>{{ $b->supplier->nama_supplier ?? '-' }}</td>
                <td class="num">{{ number_format($b->stok) }} {{ $b->satuan }}</td>
                <td class="num">{{ number_format($b->stok_minimum) }}</td>
                <td class="num">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                <td class="num">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'barang_masuk']) && $barangMasuks->isNotEmpty())
    <div class="report-section">
    <h2>Data Barang Masuk (Periode {{ $periode }})</h2>
    <table>
        <thead>
        <tr>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Supplier</th>
            <th class="num">Jumlah</th>
            <th>Keterangan</th>
        </tr>
        </thead>
        <tbody>
        @foreach($barangMasuks as $bm)
            <tr>
                <td>{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                <td>{{ $bm->barang->nama_barang ?? '-' }}</td>
                <td>{{ $bm->supplier->nama_supplier ?? '-' }}</td>
                <td class="num">{{ number_format($bm->jumlah) }}</td>
                <td>{{ $bm->keterangan ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif

@if(in_array($jenis, ['ringkasan', 'barang_keluar']) && $barangKeluars->isNotEmpty())
    <div class="report-section">
    <h2>Data Barang Keluar / Penjualan (Periode {{ $periode }})</h2>
    <table>
        <thead>
        <tr>
            <th>Tanggal</th>
            <th>No. Nota</th>
            <th>Barang</th>
            <th class="num">Jumlah</th>
            <th class="num">Harga Jual</th>
            <th class="num">Subtotal</th>
        </tr>
        </thead>
        <tbody>
        @foreach($barangKeluars as $bk)
            <tr>
                <td>{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                <td>{{ $bk->no_nota }}</td>
                <td>{{ $bk->barang->nama_barang ?? '-' }}</td>
                <td class="num">{{ number_format($bk->jumlah) }}</td>
                <td class="num">Rp {{ number_format($bk->harga_jual, 0, ',', '.') }}</td>
                <td class="num">Rp {{ number_format($bk->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif

<div class="footer">
    <div>Cianjur, {{ now()->format('d F Y') }}</div>
    <div style="margin-top: 42px;"><strong>Kepala Toko Murah Baja</strong></div>
</div>
</body>
</html>
