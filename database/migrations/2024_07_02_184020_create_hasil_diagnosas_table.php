<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHasilDiagnosasTable extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_diagnosas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('umur');
            $table->string('nim', 32)->nullable();
            $table->string('fakultas', 160)->nullable();
            $table->string('prodi', 160)->nullable();
            $table->string('angkatan', 16)->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->text('bobot_user')->nullable();
            $table->text('kesimpulan')->nullable();
            $table->unsignedTinyInteger('srq_total')->nullable();
            $table->json('srq_detail')->nullable();
            $table->unsignedTinyInteger('srq_ambang')->nullable();
            $table->boolean('srq_positif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_diagnosas');
    }
}
