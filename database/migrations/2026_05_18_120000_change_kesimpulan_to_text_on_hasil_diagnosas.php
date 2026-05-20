<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hasil_diagnosas') || ! Schema::hasColumn('hasil_diagnosas', 'kesimpulan')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `hasil_diagnosas` MODIFY `kesimpulan` TEXT NULL');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('hasil_diagnosas') || ! Schema::hasColumn('hasil_diagnosas', 'kesimpulan')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `hasil_diagnosas` MODIFY `kesimpulan` VARCHAR(255) NULL');
        }
    }
};
