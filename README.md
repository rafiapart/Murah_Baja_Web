# Murah Baja — Sistem Pengelolaan Restok TOPSIS

Aplikasi web untuk pengelolaan stok, transaksi barang, supplier, monitoring, dan rekomendasi restok barang pada Toko Murah Baja menggunakan metode TOPSIS.

## Fitur Utama

- Autentikasi dan pembagian akses Kepala Toko serta Admin.
- Pengelolaan akun, barang, supplier, barang masuk, dan barang keluar/penjualan.
- Perhitungan otomatis stok dan riwayat transaksi.
- Rekomendasi prioritas restok dengan metode TOPSIS.
- Pengaturan bobot kriteria dan penyimpanan hasil per periode.
- Monitoring data serta laporan PDF.
- Tampilan responsif untuk desktop dan perangkat mobile.

## Teknologi

- PHP 8.2+ dan Laravel 12
- SQLite
- Tailwind CSS 4 dan Vite
- DomPDF
- Motion dan Lenis

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi yang dibutuhkan Laravel
- Composer
- Node.js dan npm
- SQLite

## Instalasi Lokal

1. Masuk ke folder proyek.

   ```bash
   cd MURAH_BAJA_WEB
   ```

2. Instal dependency PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

3. Siapkan file konfigurasi lingkungan.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi SQLite pada `.env`.

   ```env
   DB_CONNECTION=sqlite
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

   Pastikan file `database/database.sqlite` tersedia.

5. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate:fresh --seed
   npm run build
   ```

6. Jalankan aplikasi.

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

## Akun Bawaan

Password bawaan untuk akun berikut adalah `admin`.

| Nama | Username | Peran |
|---|---|---|
| Hazmi | `kepalatoko@gmail.com` | Kepala Toko |
| Admin Toko 1 | `admin1@gmail.com` | Admin |

## Penggunaan TOPSIS

1. Buka menu **Rekomendasi Stok (SPK)**.
2. Pilih periode perhitungan.
3. Isi bobot C1–C5 pada bagian **Kriteria & Bobot Penilaian TOPSIS**.
4. Pastikan total bobot tepat `1.00`.
5. Klik **Hitung TOPSIS** untuk menyimpan hasil periode.

Kriteria bawaan:

| Kode | Kriteria | Jenis |
|---|---|---|
| C1 | Sisa Stok | Cost |
| C2 | Rata-rata Penjualan per Minggu | Benefit |
| C3 | Lead Time Supplier | Benefit |
| C4 | Margin Keuntungan | Benefit |
| C5 | Harga Beli per Unit | Cost |

Bobot bawaan: C1 `0.30`, C2 `0.25`, C3 `0.15`, C4 `0.20`, dan C5 `0.10`.

Bobot menggunakan skala `0–1`; misalnya `0.30` sama dengan 30%. Nilai yang lebih besar pada kriteria benefit dianggap lebih baik, sedangkan pada kriteria cost nilai yang lebih kecil dianggap lebih baik.

## Pengujian

```bash
php artisan test
```

Untuk memperbarui aset frontend saat mengembangkan:

```bash
npm run dev
```

## Tim Pengembang

- Maula Fajarina Kuswandi (Ketua) — NPM 5520124047
- Muhammad Rafi Abdullah — NPM 5520124052

## Lisensi

Proyek ini dikembangkan untuk kebutuhan akademik dan operasional Toko Murah Baja.
