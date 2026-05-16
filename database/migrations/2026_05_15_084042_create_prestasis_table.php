<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_prestasi');
            $table->enum('tingkat', ['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional']);
            $table->enum('kategori', ['Akademik', 'Non-Akademik']);
            $table->date('tanggal_diperoleh');
            $table->string('tahun_ajaran');
            $table->string('prestasi_path');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
