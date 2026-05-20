<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilDiagnosa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'umur',
        'nim',
        'fakultas',
        'prodi',
        'angkatan',
        'jenis_kelamin',
        'bobot_user',
        'kesimpulan',
        'mahasiswa_id',
        'srq_total',
        'srq_detail',
        'srq_ambang',
        'srq_positif',
    ];

    protected $table = 'hasil_diagnosas';

    protected $casts = [
        'srq_detail' => 'array',
        'srq_positif' => 'boolean',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
