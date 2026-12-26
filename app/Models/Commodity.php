<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Commodity extends Model
{
    public const KATEGORI = ['Tanaman Pangan', 'Hortikultura', 'Perkebunan'];

    public const STATUS = ['Siap Panen', 'Masa Tanam', 'Stok Habis'];

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'foto',
        'deskripsi',
        'lokasi_kebun',
        'masa_panen',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'masa_panen' => 'integer',
        ];
    }

    public function getFotoUrlAttribute(): string
    {
        $foto = $this->foto ?: 'images/komoditas_padi.jpg';

        if (str_starts_with($foto, 'images/')) {
            return asset($foto);
        }

        return Storage::disk(config('filesystems.upload'))->url($foto);
    }
}
