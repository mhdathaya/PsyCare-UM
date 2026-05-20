<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'kategori', 'urutan_srq', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
        'urutan_srq' => 'integer',
    ];

    /**
     * Item skrining SRQ-20: maksimal 20 baris aktif dengan urutan_srq 1–20 (standar SRQ-20).
     */
    public function scopeForSkrining($query)
    {
        return $query->where('aktif', true)
            ->whereNotNull('urutan_srq')
            ->whereBetween('urutan_srq', [1, 20])
            ->orderBy('urutan_srq');
    }
}
