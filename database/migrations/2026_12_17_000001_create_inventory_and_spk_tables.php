<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier', 100);
            $table->string('no_telp', 20);
            $table->text('alamat');
            $table->unsignedSmallInteger('lead_time');
            $table->timestamps();
        });

        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->restrictOnDelete();
            $table->string('kode_barang', 20)->unique();
            $table->string('nama_barang', 120);
            $table->string('kategori', 60);
            $table->string('satuan', 30);
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(10);
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);
            $table->timestamps();
        });

        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_masuk');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 30)->unique();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->date('tanggal_keluar');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria', 10)->unique();
            $table->string('nama_kriteria', 100);
            $table->string('satuan', 20);
            $table->enum('jenis', ['benefit', 'cost']);
            $table->decimal('bobot', 4, 2);
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriterias')->cascadeOnDelete();
            $table->string('periode', 7)->index();
            $table->decimal('nilai', 14, 4);
            $table->timestamps();

            $table->unique(['barang_id', 'kriteria_id', 'periode']);
        });

        Schema::create('hasil_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->string('periode', 7)->index();
            $table->decimal('sisa_stok', 12, 2);
            $table->decimal('rata_penjualan', 12, 2);
            $table->decimal('lead_time', 12, 2);
            $table->decimal('margin_persen', 12, 2);
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('d_plus', 8, 4);
            $table->decimal('d_min', 8, 4);
            $table->decimal('nilai_preferensi', 8, 4);
            $table->unsignedSmallInteger('peringkat');
            $table->string('status_prioritas', 30);
            $table->timestamps();

            $table->unique(['barang_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasis');
        Schema::dropIfExists('penilaians');
        Schema::dropIfExists('kriterias');
        Schema::dropIfExists('barang_keluars');
        Schema::dropIfExists('barang_masuks');
        Schema::dropIfExists('barangs');
        Schema::dropIfExists('suppliers');
    }
};
