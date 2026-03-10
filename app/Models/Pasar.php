<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pasar extends Model
{
    protected $fillable = ['nama_pasar', 'alamat', 'deskripsi', 'gambar'];

    public function kios()
    {
        return $this->hasMany(Kios::class);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }
}
