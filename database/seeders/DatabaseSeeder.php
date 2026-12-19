<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Kriteria;
use App\Models\Supplier;
use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kepalaToko = User::create([
            'name' => 'Hazmi',
            'username' => 'kepalatoko@gmail.com',
            'email' => 'kepalatoko@murahbaja.local',
            'password' => Hash::make('admin'),
            'role' => 'kepala_toko',
        ]);

        $admin = User::create([
            'name' => 'Admin Toko 1',
            'username' => 'admin1@gmail.com',
            'email' => 'admin1@murahbaja.local',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        // Data Supplier (mengacu lead time pada Laporan SPK Kelompok 8)
        $supBajaUtama = Supplier::create([
            'nama_supplier' => 'PT Baja Utama Mandiri',
            'no_telp' => '0812-2345-6781',
            'alamat' => 'Jl. Raya Bandung KM 12, Cianjur',
            'lead_time' => 3,
        ]);

        $supKrakatau = Supplier::create([
            'nama_supplier' => 'CV Krakatau Niaga Jaya',
            'no_telp' => '0813-9876-5432',
            'alamat' => 'Jl. Arif Rahman Hakim No. 45, Cianjur',
            'lead_time' => 4,
        ]);

        $supGalvanis = Supplier::create([
            'nama_supplier' => 'PT Sinar Galvanis Sentosa',
            'no_telp' => '0856-7788-9900',
            'alamat' => 'Jl. Industri Cikarang Blok C4, Bekasi',
            'lead_time' => 5,
        ]);

        $supSikuMakmur = Supplier::create([
            'nama_supplier' => 'UD Besi Cianjur Makmur',
            'no_telp' => '0821-1122-3344',
            'alamat' => 'Jl. Perintis Kemerdekaan No. 18, Cianjur',
            'lead_time' => 6,
        ]);

        // 5 Kriteria TOPSIS sesuai Tabel 3.1 Laporan SPK Kelompok 8
        $kriterias = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Sisa Stok',
                'satuan' => 'unit',
                'jenis' => 'cost',
                'bobot' => 0.30,
                'keterangan' => 'Semakin sedikit stok, semakin perlu direstok',
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Rata-rata Penjualan per Minggu',
                'satuan' => 'unit',
                'jenis' => 'benefit',
                'bobot' => 0.25,
                'keterangan' => 'Semakin laku barang, semakin cepat stok habis',
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Lead Time Supplier',
                'satuan' => 'hari',
                'jenis' => 'benefit',
                'bobot' => 0.15,
                'keterangan' => 'Semakin lama pengiriman, semakin perlu dipesan lebih awal',
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Margin Keuntungan',
                'satuan' => '%',
                'jenis' => 'benefit',
                'bobot' => 0.20,
                'keterangan' => 'Semakin besar margin, semakin besar kontribusi keuntungan',
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Harga Beli per Unit',
                'satuan' => 'Rp',
                'jenis' => 'cost',
                'bobot' => 0.10,
                'keterangan' => 'Semakin murah, semakin ringan beban modal restok',
            ],
        ];

        foreach ($kriterias as $k) {
            Kriteria::create($k);
        }

        // 6 Barang sampel sesuai Tabel 3.2 Laporan SPK Kelompok 8
        $barangData = [
            [
                'supplier_id' => $supBajaUtama->id,
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Baja Ringan C75 0,75 mm (6 m)',
                'kategori' => 'Baja Ringan',
                'satuan' => 'batang',
                'stok' => 40,
                'stok_minimum' => 45,
                'harga_beli' => 88000,
                'harga_jual' => 96000, // margin 9%
                'keluar_desember' => 220, // 220 / 4 = 55/minggu
            ],
            [
                'supplier_id' => $supKrakatau->id,
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Besi Ulir 10 mm (12 m)',
                'kategori' => 'Besi Beton',
                'satuan' => 'batang',
                'stok' => 35,
                'stok_minimum' => 35,
                'harga_beli' => 82000,
                'harga_jual' => 88500, // margin 8%
                'keluar_desember' => 160, // 160 / 4 = 40/minggu
            ],
            [
                'supplier_id' => $supKrakatau->id,
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Besi Polos 8 mm (12 m)',
                'kategori' => 'Besi Beton',
                'satuan' => 'batang',
                'stok' => 60,
                'stok_minimum' => 25,
                'harga_beli' => 48000,
                'harga_jual' => 52800, // margin 10%
                'keluar_desember' => 120, // 120 / 4 = 30/minggu
            ],
            [
                'supplier_id' => $supBajaUtama->id,
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Reng Baja Ringan 0,45 mm (6 m)',
                'kategori' => 'Baja Ringan',
                'satuan' => 'batang',
                'stok' => 25,
                'stok_minimum' => 40,
                'harga_beli' => 36000,
                'harga_jual' => 40000, // margin 11%
                'keluar_desember' => 180, // 180 / 4 = 45/minggu
            ],
            [
                'supplier_id' => $supSikuMakmur->id,
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Besi Siku 40x40 (6 m)',
                'kategori' => 'Besi Profil',
                'satuan' => 'batang',
                'stok' => 20,
                'stok_minimum' => 20,
                'harga_beli' => 145000,
                'harga_jual' => 162400, // margin 12%
                'keluar_desember' => 40, // 40 / 4 = 10/minggu
            ],
            [
                'supplier_id' => $supGalvanis->id,
                'kode_barang' => 'BRG-006',
                'nama_barang' => 'Hollow Galvanis 40x40 (6 m)',
                'kategori' => 'Besi Hollow',
                'satuan' => 'batang',
                'stok' => 45,
                'stok_minimum' => 20,
                'harga_beli' => 98000,
                'harga_jual' => 110700, // margin 13%
                'keluar_desember' => 60, // 60 / 4 = 15/minggu
            ],
            [
                'supplier_id' => $supBajaUtama->id,
                'kode_barang' => 'BRG-007',
                'nama_barang' => 'Bondek Galvanis 0,75 mm',
                'kategori' => 'Bondek',
                'satuan' => 'lembar',
                'stok' => 32,
                'stok_minimum' => 18,
                'harga_beli' => 125000,
                'harga_jual' => 142000,
                'keluar_desember' => 72,
            ],
            [
                'supplier_id' => $supSikuMakmur->id,
                'kode_barang' => 'BRG-008',
                'nama_barang' => 'Wiremesh M8',
                'kategori' => 'Wiremesh',
                'satuan' => 'lembar',
                'stok' => 28,
                'stok_minimum' => 15,
                'harga_beli' => 210000,
                'harga_jual' => 238000,
                'keluar_desember' => 48,
            ],
            [
                'supplier_id' => $supKrakatau->id,
                'kode_barang' => 'BRG-009',
                'nama_barang' => 'Pipa Besi 1 1/2 Inch (6 m)',
                'kategori' => 'Pipa Besi',
                'satuan' => 'batang',
                'stok' => 22,
                'stok_minimum' => 12,
                'harga_beli' => 165000,
                'harga_jual' => 188000,
                'keluar_desember' => 36,
            ],
            [
                'supplier_id' => $supGalvanis->id,
                'kode_barang' => 'BRG-010',
                'nama_barang' => 'Atap Spandek Galvanis 0,30 mm',
                'kategori' => 'Atap',
                'satuan' => 'lembar',
                'stok' => 18,
                'stok_minimum' => 20,
                'harga_beli' => 145000,
                'harga_jual' => 168000,
                'keluar_desember' => 52,
            ],
        ];

        foreach ($barangData as $index => $item) {
            $keluarTotal = $item['keluar_desember'];
            unset($item['keluar_desember']);

            $barang = Barang::create($item);

            // Catat riwayat barang masuk awal bulan
            BarangMasuk::create([
                'barang_id' => $barang->id,
                'supplier_id' => $barang->supplier_id,
                'user_id' => $admin->id,
                'jumlah' => $barang->stok + $keluarTotal,
                'tanggal_masuk' => '2026-12-01',
                'keterangan' => 'Stok awal & penerimaan Desember 2026',
            ]);

            // Pecah barang keluar ke 2 transaksi minggu berbeda di Desember 2026
            $part1 = (int) floor($keluarTotal / 2);
            $part2 = $keluarTotal - $part1;

            BarangKeluar::create([
                'no_nota' => 'PJ-202612-' . random_int(100000, 999999),
                'barang_id' => $barang->id,
                'user_id' => $admin->id,
                'jumlah' => $part1,
                'harga_jual' => $barang->harga_jual,
                'subtotal' => $part1 * $barang->harga_jual,
                'tanggal_keluar' => sprintf('2026-12-%02d', 1 + ($index * 2)),
                'keterangan' => 'Penjualan minggu 1-2 Desember 2026',
            ]);

            BarangKeluar::create([
                'no_nota' => 'PJ-202612-' . random_int(100000, 999999),
                'barang_id' => $barang->id,
                'user_id' => $kepalaToko->id,
                'jumlah' => $part2,
                'harga_jual' => $barang->harga_jual,
                'subtotal' => $part2 * $barang->harga_jual,
                'tanggal_keluar' => sprintf('2026-12-%02d', 2 + ($index * 2)),
                'keterangan' => 'Penjualan minggu 3 Desember 2026',
            ]);
        }

        // Jalankan perhitungan TOPSIS awal untuk periode 2026-12
        app(TopsisService::class)->calculateForPeriod('2026-12');
    }
}
