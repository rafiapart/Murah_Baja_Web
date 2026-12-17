<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\HasilRekomendasi;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TopsisService
{
    /**
     * Hitung rekomendasi restok TOPSIS untuk periode tertentu (format YYYY-MM)
     * dan simpan hasil ke tabel penilaians serta hasil_rekomendasis.
     *
     * @param  array<string, float|int|string>|null  $weightsByKode  Opsional bobot baru keyed by kode_kriteria
     */
    public function calculateForPeriod(string $periode, ?array $weightsByKode = null): array
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();

        if ($kriterias->isEmpty()) {
            throw new InvalidArgumentException('Data kriteria belum tersedia.');
        }

        if ($weightsByKode !== null) {
            $sum = 0.0;
            $normalizedWeights = [];

            foreach ($kriterias as $kriteria) {
                $raw = $weightsByKode[$kriteria->kode_kriteria] ?? $kriteria->bobot;
                $val = round((float) $raw, 4);
                if ($val < 0 || $val > 1) {
                    throw new InvalidArgumentException('Setiap bobot kriteria harus bernilai antara 0 dan 1.');
                }
                $normalizedWeights[$kriteria->kode_kriteria] = $val;
                $sum += $val;
            }

            if (abs($sum - 1.0) > 0.0001) {
                throw new InvalidArgumentException('Total bobot kriteria harus bernilai 1.');
            }
        }

        $barangs = Barang::with('supplier')->orderBy('id')->get();
        if ($barangs->isEmpty()) {
            throw new InvalidArgumentException('Belum ada data barang untuk dihitung.');
        }

        [$startDate, $endDate] = $this->periodDateRange($periode);

        // Ambil total barang keluar per barang pada periode terpilih
        $keluarTotals = BarangKeluar::query()
            ->select('barang_id', DB::raw('SUM(jumlah) as total_keluar'))
            ->whereBetween('tanggal_keluar', [$startDate, $endDate])
            ->groupBy('barang_id')
            ->pluck('total_keluar', 'barang_id');

        $weights = [];
        foreach ($kriterias as $k) {
            $weights[$k->kode_kriteria] = $weightsByKode !== null
                ? $normalizedWeights[$k->kode_kriteria]
                : (float) $k->bobot;
        }

        // Susun matriks keputusan X (m x n)
        $matrixX = [];
        foreach ($barangs as $barang) {
            $totalKeluar = (float) ($keluarTotals[$barang->id] ?? 0);
            $rataPenjualan = round($totalKeluar / 4, 2);

            $matrixX[$barang->id] = [
                'C1' => (float) $barang->stok,
                'C2' => $rataPenjualan,
                'C3' => (float) ($barang->supplier?->lead_time ?? 0),
                'C4' => (float) $barang->margin_persen,
                'C5' => (float) $barang->harga_beli,
            ];
        }

        $computed = $this->computeTopsisMatrices($kriterias, $barangs, $matrixX, $weights);

        DB::transaction(function () use ($kriterias, $barangs, $periode, $matrixX, $weightsByKode, $weights, $computed) {
            if ($weightsByKode !== null) {
                foreach ($kriterias as $kriteria) {
                    $kriteria->update([
                        'bobot' => round($weights[$kriteria->kode_kriteria], 2),
                    ]);
                }
            }

            // Simpan nilai matriks X ke tabel penilaians
            foreach ($barangs as $barang) {
                foreach ($kriterias as $kriteria) {
                    Penilaian::updateOrCreate(
                        [
                            'barang_id' => $barang->id,
                            'kriteria_id' => $kriteria->id,
                            'periode' => $periode,
                        ],
                        [
                            'nilai' => $matrixX[$barang->id][$kriteria->kode_kriteria] ?? 0,
                        ]
                    );
                }
            }

            // Bersihkan hasil lama pada periode yang sama lalu simpan peringkat terbaru
            HasilRekomendasi::where('periode', $periode)->delete();

            foreach ($computed['ranking'] as $row) {
                $barangId = $row['barang']->id;
                HasilRekomendasi::create([
                    'barang_id' => $barangId,
                    'periode' => $periode,
                    'sisa_stok' => $matrixX[$barangId]['C1'],
                    'rata_penjualan' => $matrixX[$barangId]['C2'],
                    'lead_time' => $matrixX[$barangId]['C3'],
                    'margin_persen' => $matrixX[$barangId]['C4'],
                    'harga_beli' => $matrixX[$barangId]['C5'],
                    'd_plus' => round($row['d_plus'], 4),
                    'd_min' => round($row['d_min'], 4),
                    'nilai_preferensi' => round($row['nilai_preferensi'], 4),
                    'peringkat' => $row['peringkat'],
                    'status_prioritas' => $row['status_prioritas'],
                ]);
            }
        });

        return $computed;
    }

    /**
     * Rekonstruksi matriks TOPSIS untuk tampilan detail di halaman SPK
     * dari hasil tersimpan pada periode tertentu.
     */
    public function buildBreakdownForSavedPeriod(string $periode): ?array
    {
        $saved = HasilRekomendasi::with('barang.supplier')
            ->where('periode', $periode)
            ->orderBy('peringkat')
            ->get();

        if ($saved->isEmpty()) {
            return null;
        }

        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $barangs = $saved->pluck('barang')->filter()->values();

        if ($barangs->isEmpty() || $kriterias->isEmpty()) {
            return null;
        }

        $matrixX = [];
        foreach ($saved as $item) {
            $matrixX[$item->barang_id] = [
                'C1' => (float) $item->sisa_stok,
                'C2' => (float) $item->rata_penjualan,
                'C3' => (float) $item->lead_time,
                'C4' => (float) $item->margin_persen,
                'C5' => (float) $item->harga_beli,
            ];
        }

        $weights = [];
        foreach ($kriterias as $k) {
            $weights[$k->kode_kriteria] = (float) $k->bobot;
        }

        return $this->computeTopsisMatrices($kriterias, $barangs, $matrixX, $weights);
    }

    private function computeTopsisMatrices($kriterias, $barangs, array $matrixX, array $weights): array
    {
        // 1. Hitung pembagi akar jumlah kuadrat tiap kriteria
        $sumSquares = [];
        $divisors = [];
        foreach ($kriterias as $k) {
            $kode = $k->kode_kriteria;
            $sq = 0.0;
            foreach ($barangs as $b) {
                $val = $matrixX[$b->id][$kode] ?? 0.0;
                $sq += $val * $val;
            }
            $sumSquares[$kode] = $sq;
            $divisors[$kode] = sqrt($sq);
        }

        // 2. Matriks ternormalisasi (R) dan terbobot (Y)
        $matrixR = [];
        $matrixY = [];
        foreach ($barangs as $b) {
            foreach ($kriterias as $k) {
                $kode = $k->kode_kriteria;
                $div = $divisors[$kode];
                $r = $div > 0 ? ($matrixX[$b->id][$kode] / $div) : 0.0;
                $matrixR[$b->id][$kode] = $r;
                $matrixY[$b->id][$kode] = $r * $weights[$kode];
            }
        }

        // 3. Solusi ideal positif (A+) dan negatif (A-)
        $idealPos = [];
        $idealNeg = [];
        foreach ($kriterias as $k) {
            $kode = $k->kode_kriteria;
            $colValues = array_map(fn ($b) => $matrixY[$b->id][$kode], $barangs->all());

            if ($k->jenis === 'benefit') {
                $idealPos[$kode] = max($colValues);
                $idealNeg[$kode] = min($colValues);
            } else {
                $idealPos[$kode] = min($colValues);
                $idealNeg[$kode] = max($colValues);
            }
        }

        // 4. Jarak D+, D-, dan Nilai Preferensi (V)
        $rows = [];
        foreach ($barangs as $b) {
            $sumPos = 0.0;
            $sumNeg = 0.0;

            foreach ($kriterias as $k) {
                $kode = $k->kode_kriteria;
                $y = $matrixY[$b->id][$kode];
                $sumPos += ($idealPos[$kode] - $y) ** 2;
                $sumNeg += ($y - $idealNeg[$kode]) ** 2;
            }

            $dPlus = sqrt($sumPos);
            $dMin = sqrt($sumNeg);
            $denom = $dPlus + $dMin;
            $v = $denom > 0 ? ($dMin / $denom) : 0.0;

            $rows[] = [
                'barang' => $b,
                'd_plus' => $dPlus,
                'd_min' => $dMin,
                'nilai_preferensi' => $v,
                'sisa_stok' => $matrixX[$b->id]['C1'],
            ];
        }

        // 5. Urutkan dari nilai preferensi tertinggi
        usort($rows, function (array $a, array $b) {
            if (abs($b['nilai_preferensi'] - $a['nilai_preferensi']) > 1e-9) {
                return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            }
            if ($a['sisa_stok'] !== $b['sisa_stok']) {
                return $a['sisa_stok'] <=> $b['sisa_stok'];
            }

            return $a['barang']->id <=> $b['barang']->id;
        });

        foreach ($rows as $idx => &$row) {
            $row['peringkat'] = $idx + 1;
            $row['status_prioritas'] = $this->labelPrioritas($row['nilai_preferensi']);
        }
        unset($row);

        return [
            'kriterias' => $kriterias,
            'barangs' => $barangs,
            'weights' => $weights,
            'sum_squares' => $sumSquares,
            'divisors' => $divisors,
            'matrix_x' => $matrixX,
            'matrix_r' => $matrixR,
            'matrix_y' => $matrixY,
            'ideal_pos' => $idealPos,
            'ideal_neg' => $idealNeg,
            'ranking' => $rows,
        ];
    }

    public function labelPrioritas(float $nilaiPreferensi): string
    {
        if ($nilaiPreferensi >= 0.60) {
            return 'Sangat Prioritas';
        }
        if ($nilaiPreferensi >= 0.40) {
            return 'Prioritas';
        }

        return 'Belum Mendesak';
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function periodDateRange(string $periode): array
    {
        try {
            $start = Carbon::createFromFormat('Y-m', $periode)->startOfMonth();
        } catch (\Throwable) {
            throw new InvalidArgumentException('Format periode harus YYYY-MM.');
        }

        return [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];
    }
}
