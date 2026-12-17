<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'nama_supplier',
        'no_telp',
        'alamat',
        'lead_time',
    ];

    protected function casts(): array
    {
        return [
            'lead_time' => 'integer',
        ];
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
