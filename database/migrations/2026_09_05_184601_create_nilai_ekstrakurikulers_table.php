<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->onDelete('cascade');
            $table->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikulers')->onDelete('cascade');
            $table->string('predikat');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tahun_ajaran_id', 'ekstrakurikuler_id'], 'nilai_ekstra_unique');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('nilai_ekstrakurikulers');
    }
};
