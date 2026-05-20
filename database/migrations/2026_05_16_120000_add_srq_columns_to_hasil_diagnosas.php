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
            if (! Schema::hasColumn('hasil_diagnosas', 'srq_total')) {
                $table->unsignedTinyInteger('srq_total')->nullable()->after('umur');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'srq_detail')) {
                $table->json('srq_detail')->nullable()->after('srq_total');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'srq_ambang')) {
                $table->unsignedTinyInteger('srq_ambang')->nullable()->after('srq_detail');
            }
            if (! Schema::hasColumn('hasil_diagnosas', 'srq_positif')) {
                $table->boolean('srq_positif')->nullable()->after('srq_ambang');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('hasil_diagnosas')) {
            return;
        }

        Schema::table('hasil_diagnosas', function (Blueprint $table) {
            foreach (['srq_positif', 'srq_ambang', 'srq_detail', 'srq_total'] as $col) {
                if (Schema::hasColumn('hasil_diagnosas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
