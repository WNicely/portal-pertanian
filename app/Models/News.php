<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    protected $fillable = ['judul', 'isi', 'gambar', 'tanggal'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function getGambarUrlAttribute(): string
    {
        $gambar = $this->gambar ?: 'images/berita_panen.jpg';

        if (str_starts_with($gambar, 'images/')) {
            return asset($gambar);
        }

        return Storage::disk(config('filesystems.upload'))->url($gambar);
    }
}
