<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\HasilRekomendasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MurahBajaSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_topsis_ranking_matches_laporan_spk_table_3_8(): void
    {
        $hasil = HasilRekomendasi::with('barang')
            ->where('periode', '2026-12')
            ->orderBy('peringkat')
            ->get();

        $this->assertCount(10, $hasil);

        $expected = [
            ['kode' => 'BRG-004', 'v' => 0.7316, 'status' => 'Sangat Prioritas'],
            ['kode' => 'BRG-001', 'v' => 0.6401, 'status' => 'Sangat Prioritas'],
            ['kode' => 'BRG-002', 'v' => 0.5918, 'status' => 'Prioritas'],
            ['kode' => 'BRG-010', 'v' => 0.5169, 'status' => 'Prioritas'],
            ['kode' => 'BRG-005', 'v' => 0.4805, 'status' => 'Prioritas'],
            ['kode' => 'BRG-009', 'v' => 0.4551, 'status' => 'Prioritas'],
            ['kode' => 'BRG-007', 'v' => 0.4367, 'status' => 'Prioritas'],
            ['kode' => 'BRG-008', 'v' => 0.4309, 'status' => 'Prioritas'],
            ['kode' => 'BRG-003', 'v' => 0.3407, 'status' => 'Belum Mendesak'],
            ['kode' => 'BRG-006', 'v' => 0.3186, 'status' => 'Belum Mendesak'],
        ];

        foreach ($expected as $idx => $row) {
            $item = $hasil[$idx];
            $this->assertSame($idx + 1, $item->peringkat);
            $this->assertSame($row['kode'], $item->barang->kode_barang);
            $this->assertEqualsWithDelta($row['v'], $item->nilai_preferensi, 0.0005);
            $this->assertSame($row['status'], $item->status_prioritas);
        }
    }

    public function test_spk_rejects_weights_not_summing_to_one(): void
    {
        $admin = User::where('username', 'admin1@gmail.com')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('spk.hitung'), [
            'periode' => '2026-12',
            'bobot' => [
                'C1' => 0.50,
                'C2' => 0.25,
                'C3' => 0.15,
                'C4' => 0.20,
                'C5' => 0.10,
            ],
        ]);

        $response->assertRedirect(route('spk.index', ['periode' => '2026-12']));
        $response->assertSessionHas('error', 'Total bobot kriteria harus bernilai 1.');
    }

    public function test_role_access_control_enforced(): void
    {
        $admin = User::where('username', 'admin1@gmail.com')->firstOrFail();
        $kepalaToko = User::where('username', 'kepalatoko@gmail.com')->firstOrFail();

        // Admin bisa akses menu operasional & SPK, dilarang akses monitoring & kelola admin
        $this->actingAs($admin)->get(route('spk.index'))->assertOk();
        $this->actingAs($admin)->get(route('barang.index'))->assertOk();
        $this->actingAs($admin)->get(route('monitoring.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.index'))->assertForbidden();

        // Kepala Toko bisa akses semua termasuk monitoring, cetak PDF, kelola admin, dan menu admin
        $this->actingAs($kepalaToko)->get(route('monitoring.index'))->assertOk();
        $this->actingAs($kepalaToko)->get(route('admin.index'))->assertOk();
        $this->actingAs($kepalaToko)->get(route('spk.index'))->assertOk();

        $pdfResponse = $this->actingAs($kepalaToko)->get(route('monitoring.cetak', [
            'jenis' => 'ringkasan',
            'periode' => '2026-12',
        ]));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }

    public function test_barang_masuk_and_barang_keluar_update_stock_safely(): void
    {
        $admin = User::where('username', 'admin1@gmail.com')->firstOrFail();
        $barang = Barang::where('kode_barang', 'BRG-001')->firstOrFail();
        $stokAwal = $barang->stok;

        // Barang masuk menambah stok
        $this->actingAs($admin)->post(route('barang-masuk.store'), [
            'barang_id' => $barang->id,
            'supplier_id' => $barang->supplier_id,
            'jumlah' => 15,
            'tanggal_masuk' => '2026-12-18',
            'keterangan' => 'Restok uji',
        ])->assertRedirect(route('barang-masuk.index'));

        $this->assertSame($stokAwal + 15, $barang->fresh()->stok);

        // Barang keluar melebihi stok ditolak tanpa mengubah stok
        $this->actingAs($admin)->post(route('barang-keluar.store'), [
            'barang_id' => $barang->id,
            'jumlah' => 99999,
            'tanggal_keluar' => '2026-12-18',
        ])->assertSessionHas('error');

        $this->assertSame($stokAwal + 15, $barang->fresh()->stok);

        // Barang keluar valid mengurangi stok
        $this->actingAs($admin)->post(route('barang-keluar.store'), [
            'barang_id' => $barang->id,
            'jumlah' => 10,
            'tanggal_keluar' => '2026-12-18',
        ])->assertRedirect(route('barang-keluar.index'));

        $this->assertSame($stokAwal + 5, $barang->fresh()->stok);
    }
}
