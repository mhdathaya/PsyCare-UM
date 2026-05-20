<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('gejalas')) {
            return;
        }

        Schema::table('gejalas', function (Blueprint $table) {
            if (! Schema::hasColumn('gejalas', 'kategori')) {
                $table->string('kategori', 120)->nullable()->after('nama');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('gejalas')) {
            return;
        }

        Schema::table('gejalas', function (Blueprint $table) {
            if (Schema::hasColumn('gejalas', 'kategori')) {
                $table->dropColumn('kategori');
            }
        });
    }
};
