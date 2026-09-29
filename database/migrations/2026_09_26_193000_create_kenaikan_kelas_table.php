<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catatan kenaikan kelas otomatis saat rapor semester Genap dicetak.
     * Satu siswa hanya boleh naik kelas satu kali per tahun ajaran,
     * sehingga rapor yang dicetak ulang tidak menggeser kelas siswa dua kali.
     */
    public function up(): void
    {
        Schema::create('kenaikan_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->string('kelas_asal', 32);
            $table->string('kelas_tujuan', 32);
            $table->timestamps();

            $table->unique(['user_id', 'tahun_ajaran_id'], 'kenaikan_kelas_siswa_tahun_ajaran_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kenaikan_kelas');
    }
};
