<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('coping_strategies')) {
            return;
        }

        Schema::table('coping_strategies', function (Blueprint $table) {
            if (! Schema::hasColumn('coping_strategies', 'target_kategori')) {
                $table->string('target_kategori', 32)->nullable()->after('jenis');
            }
        });

        if (Schema::hasTable('coping_strategies') && Schema::hasColumn('coping_strategies', 'target_kategori')) {
            DB::table('coping_strategies')->whereNull('target_kategori')->update(['target_kategori' => 'tidak_ada']);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('coping_strategies') || ! Schema::hasColumn('coping_strategies', 'target_kategori')) {
            return;
        }

        Schema::table('coping_strategies', function (Blueprint $table) {
            $table->dropColumn('target_kategori');
        });
    }
};
