<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coping_strategies')) {
            Schema::table('coping_strategies', function (Blueprint $table) {
                if (! Schema::hasColumn('coping_strategies', 'jenis')) {
                    $table->string('jenis', 20)->default('artikel')->after('nama');
                }
                if (! Schema::hasColumn('coping_strategies', 'isi')) {
                    $table->longText('isi')->nullable()->after('deskripsi');
                }
                if (! Schema::hasColumn('coping_strategies', 'url_video')) {
                    $table->string('url_video', 500)->nullable()->after('isi');
                }
                if (! Schema::hasColumn('coping_strategies', 'gambar_path')) {
                    $table->string('gambar_path', 500)->nullable()->after('url_video');
                }
                if (! Schema::hasColumn('coping_strategies', 'is_published')) {
                    $table->boolean('is_published')->default(false)->after('urutan');
                }
                if (! Schema::hasColumn('coping_strategies', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->after('is_published');
                }
            });
        }

        Schema::dropIfExists('artikel_edukasis');
    }

    public function down(): void
    {
        if (Schema::hasTable('coping_strategies')) {
            Schema::table('coping_strategies', function (Blueprint $table) {
                foreach (['published_at', 'is_published', 'gambar_path', 'url_video', 'isi', 'jenis'] as $col) {
                    if (Schema::hasColumn('coping_strategies', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (! Schema::hasTable('artikel_edukasis')) {
            Schema::create('artikel_edukasis', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->longText('isi');
                $table->boolean('is_published')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }
    }
};
