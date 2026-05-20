<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['nim', 'nama', 'prodi', 'angkatan', 'email', 'telepon'];

    public function hasilSkrining(): HasMany
    {
        return $this->hasMany(HasilDiagnosa::class);
    }
}
