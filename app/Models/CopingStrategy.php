<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CopingStrategy extends Model
{
    use HasFactory;

    public const JENIS_ARTIKEL = 'artikel';

    public const JENIS_VIDEO = 'video';

    public const JENIS_GAMBAR = 'gambar';

    public static function jenisOptions(): array
    {
        return [
            self::JENIS_ARTIKEL => 'Artikel / Blog',
            self::JENIS_VIDEO => 'Video Tutorial',
            self::JENIS_GAMBAR => 'Gambar Edukasi',
        ];
    }

    protected $fillable = [
        'nama',
        'jenis',
        'deskripsi',
        'isi',
        'url_video',
        'gambar_path',
        'urutan',
        'is_published',
        'published_at',
        'target_kategori',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeForHasilKategori(Builder $query, string $kategoriSlug): Builder
    {
        return $query->where('target_kategori', $kategoriSlug);
    }

    public function jenisLabel(): string
    {
        return self::jenisOptions()[$this->jenis] ?? $this->jenis;
    }

    public function gambarUrl(): ?string
    {
        if (! $this->gambar_path) {
            return null;
        }

        return Storage::disk('public')->url($this->gambar_path);
    }

    /** ID video YouTube untuk embed (jika URL valid). */
    public function youtubeEmbedId(): ?string
    {
        if ($this->jenis !== self::JENIS_VIDEO || ! $this->url_video) {
            return null;
        }

        $url = $this->url_video;
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        return null;
    }
}
