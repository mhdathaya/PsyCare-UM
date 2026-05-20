<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hasil_diagnosas')) {
            return;
        }

        Schema::table('hasil_diagnosas', function (Blueprint $table) {
            if (! Schema::hasColumn('hasil_diagnosas', 'nim')) {
                $table->string('nim', 32)->nullable()->after('umur');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'fakultas')) {
                $table->string('fakultas', 160)->nullable()->after('nim');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'prodi')) {
                $table->string('prodi', 160)->nullable()->after('fakultas');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'angkatan')) {
                $table->string('angkatan', 16)->nullable()->after('prodi');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 20)->nullable()->after('angkatan');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('hasil_diagnosas')) {
            return;
        }

        Schema::table('hasil_diagnosas', function (Blueprint $table) {
            foreach (['jenis_kelamin', 'angkatan', 'prodi', 'fakultas', 'nim'] as $col) {
                if (Schema::hasColumn('hasil_diagnosas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
