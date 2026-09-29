<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu tahun ajaran (mis. 2025/2026) harus punya 2 baris: Ganjil & Genap.
     * Unique di kolom tunggal tahun_awal / tahun_akhir memaksa hanya 1 baris
     * per tahun, sehingga input semester Genap error 1062 Duplicate entry.
     * Unique diganti menjadi komposit (tahun_awal, semester).
     */
    public function up(): void
    {
        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->dropUnique('tahun_ajarans_tahun_awal_unique');
            $table->dropUnique('tahun_ajarans_tahun_akhir_unique');
        });

        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->unique(['tahun_awal', 'semester']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->dropUnique('tahun_ajarans_tahun_awal_semester_unique');
        });

        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->unique('tahun_awal');
            $table->unique('tahun_akhir');
        });
    }
};
