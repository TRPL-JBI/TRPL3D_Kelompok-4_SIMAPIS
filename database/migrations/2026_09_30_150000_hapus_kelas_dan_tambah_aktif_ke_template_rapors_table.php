<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            // Template tidak lagi per kelas: format kop rapor seragam untuk semua kelas.
            $table->dropUnique(['kelas']);
            $table->dropColumn('kelas');
            $table->boolean('is_aktif')->default(false)->after('id');
            $table->index('is_aktif');
        });
    }

    public function down(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            $table->dropIndex(['is_aktif']);
            $table->dropColumn('is_aktif');

            $table->enum('kelas', ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'])
                ->nullable()
                ->unique()
                ->after('id');
        });
    }
};
