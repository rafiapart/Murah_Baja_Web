<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRekomendasi extends Model
{
    protected $fillable = [
        'barang_id',
        'periode',
        'sisa_stok',
        'rata_penjualan',
        'lead_time',
        'margin_persen',
        'harga_beli',
        'd_plus',
        'd_min',
        'nilai_preferensi',
        'peringkat',
        'status_prioritas',
    ];

    protected function casts(): array
    {
        return [
            'sisa_stok' => 'float',
            'rata_penjualan' => 'float',
            'lead_time' => 'float',
            'margin_persen' => 'float',
            'harga_beli' => 'float',
            'd_plus' => 'float',
            'd_min' => 'float',
            'nilai_preferensi' => 'float',
            'peringkat' => 'integer',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
