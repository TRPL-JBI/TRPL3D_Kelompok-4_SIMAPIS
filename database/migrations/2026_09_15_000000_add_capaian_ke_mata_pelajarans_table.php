<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->text('capaian_kuat')->nullable()->after('is_aktif');
            $table->text('capaian_perlu')->nullable()->after('capaian_kuat');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropColumn(['capaian_kuat', 'capaian_perlu']);
        });
    }
};