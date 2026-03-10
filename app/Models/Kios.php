<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Kios extends Model
{
    protected $fillable = [
        'pasar_id', 'nama_kios', 'nomor_kios',
        'latitude', 'longitude', 'gambar'
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function pasar()
    {
        return $this->belongsTo(Pasar::class);
    }

    public function pedagangs()
    {
        return $this->hasMany(Pedagang::class);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }
}
