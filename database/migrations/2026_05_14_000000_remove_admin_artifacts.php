<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel aturan (tidak dipakai skrining publik) dan akun pengguna berperan admin.
     */
    public function up(): void
    {
        Schema::dropIfExists('aturans');

        if (Schema::hasTable('users')) {
            DB::table('users')->where('role', 'admin')->delete();
        }
    }

    /**
     * Tidak mengembalikan data aturan / admin (tidak dipulihkan otomatis).
     */
    public function down(): void
    {
        //
    }
};
