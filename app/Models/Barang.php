<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    protected $fillable = [
        'pedagang_id', 'nama_barang', 'kategori',
        'harga', 'satuan', 'stok', 'gambar'
    ];

    protected $casts = [
        'harga' => 'float',
        'stok'  => 'integer',
    ];

    public function pedagang()
    {
        return $this->belongsTo(Pedagang::class);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }
}
