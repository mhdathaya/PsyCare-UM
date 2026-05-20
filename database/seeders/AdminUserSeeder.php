<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun admin default + nilai pengaturan awal.
     * Email: admin@psycare.um.ac.id · Password: admin123  (ubah setelah deploy)
     */
    public function run(): void
    {
        $user = User::query()->firstOrNew(['email' => 'admin@psycare.um.ac.id']);
        $isNew = ! $user->exists;
        $user->name = 'Administrator PsyCare';
        if ($isNew) {
            $user->password = Hash::make('admin123');
        }
        $user->role = 'admin';
        $user->save();

        Setting::setValue('app_name', 'PsyCare UM');
        Setting::setValue('app_tagline', 'Skrining kesehatan mental mahasiswa pasca bencana');
        Setting::setValue('kontak_email', '');
        Setting::setValue('kontak_whatsapp', '');
        Setting::setValue('catatan_edukasi', 'Hasil skrining bersifat informatif dan bukan diagnosis medis.');
        Setting::setValue('srq_ambang_batas', '8');
    }
}
