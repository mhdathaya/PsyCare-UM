<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coping_strategies', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 32)->unique();
            $table->string('nama');
            $table->string('prodi')->nullable();
            $table->string('angkatan', 8)->nullable();
            $table->string('email')->nullable();
            $table->string('telepon', 32)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('gejalas')) {
            Schema::table('gejalas', function (Blueprint $table) {
                if (! Schema::hasColumn('gejalas', 'urutan_srq')) {
                    $table->unsignedTinyInteger('urutan_srq')->nullable()->after('kode');
                }
                if (! Schema::hasColumn('gejalas', 'aktif')) {
                    $table->boolean('aktif')->default(true)->after('nama');
                }
            });
        }

        if (Schema::hasTable('hasil_diagnosas')) {
            Schema::table('hasil_diagnosas', function (Blueprint $table) {
                if (! Schema::hasColumn('hasil_diagnosas', 'mahasiswa_id')) {
                    $table->foreignId('mahasiswa_id')->nullable()->after('id')->constrained('mahasiswas')->nullOnDelete();
                }
            });
        }

        Schema::create('artikel_edukasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('isi');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('artikel_edukasis');

        if (Schema::hasTable('hasil_diagnosas') && Schema::hasColumn('hasil_diagnosas', 'mahasiswa_id')) {
            Schema::table('hasil_diagnosas', function (Blueprint $table) {
                $table->dropForeign(['mahasiswa_id']);
                $table->dropColumn('mahasiswa_id');
            });
        }

        if (Schema::hasTable('gejalas')) {
            Schema::table('gejalas', function (Blueprint $table) {
                if (Schema::hasColumn('gejalas', 'urutan_srq')) {
                    $table->dropColumn('urutan_srq');
                }
                if (Schema::hasColumn('gejalas', 'aktif')) {
                    $table->dropColumn('aktif');
                }
            });
        }

        Schema::dropIfExists('mahasiswas');
        Schema::dropIfExists('coping_strategies');
    }
};
