<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kode SRQ bawaan seeder lama (G1–G20). */
    private function srqKodes(): array
    {
        return collect(range(1, 20))->map(fn (int $i) => 'G'.$i)->all();
    }

    public function up(): void
    {
        if (! Schema::hasTable('gejalas')) {
            return;
        }

        $kodes = $this->srqKodes();

        foreach (range(1, 20) as $i) {
            DB::table('gejalas')->where('kode', 'G'.$i)->update([
                'urutan_srq' => $i,
                'aktif' => true,
            ]);
        }

        $present = DB::table('gejalas')->whereIn('kode', $kodes)->count();
        if ($present === 20) {
            DB::table('gejalas')->whereNotIn('kode', $kodes)->update(['aktif' => false]);
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan urutan/aktif lama (data ambigu).
    }
};
