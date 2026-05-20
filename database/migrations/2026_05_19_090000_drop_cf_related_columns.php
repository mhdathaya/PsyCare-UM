<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gejalas') && Schema::hasColumn('gejalas', 'cf')) {
            Schema::table('gejalas', function (Blueprint $table) {
                $table->dropColumn('cf');
            });
        }

        if (Schema::hasTable('diagnosas')) {
            $diagCf = ['cf_min', 'cf_max'];
            $present = array_values(array_filter($diagCf, fn (string $c) => Schema::hasColumn('diagnosas', $c)));
            if ($present !== []) {
                Schema::table('diagnosas', function (Blueprint $table) use ($present) {
                    $table->dropColumn($present);
                });
            }
        }

        if (! Schema::hasTable('hasil_diagnosas')) {
            return;
        }

        $hasilCf = [
            'hasil_cf', 'p1cf', 'p2cf', 'p3cf', 'p4cf', 'p5cf', 'p6cf', 'p7cf', 'p8cf',
            'hasil_p1', 'hasil_p2', 'hasil_p3', 'hasil_p4', 'hasil_p5', 'hasil_p6', 'hasil_p7', 'hasil_p8',
            'bobot_pakar',
        ];
        $presentHasil = array_values(array_filter($hasilCf, fn (string $c) => Schema::hasColumn('hasil_diagnosas', $c)));
        if ($presentHasil !== []) {
            Schema::table('hasil_diagnosas', function (Blueprint $table) use ($presentHasil) {
                $table->dropColumn($presentHasil);
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan kolom CF (skema lama).
    }
};
