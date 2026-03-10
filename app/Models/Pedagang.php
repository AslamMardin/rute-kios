<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pedagang extends Model
{
    protected $fillable = ['kios_id', 'nama_pedagang', 'no_telepon', 'foto'];

    public function kios()
    {
        return $this->belongsTo(Kios::class);
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::url($this->foto) : null;
    }
}
