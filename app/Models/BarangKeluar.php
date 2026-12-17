<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangKeluar extends Model
{
    protected $fillable = [
        'no_nota',
        'barang_id',
        'user_id',
        'jumlah',
        'harga_jual',
        'subtotal',
        'tanggal_keluar',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_jual' => 'float',
            'subtotal' => 'float',
            'tanggal_keluar' => 'date',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
