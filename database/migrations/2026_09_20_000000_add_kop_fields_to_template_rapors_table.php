<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            $table->string('instansi_pemerintah')->nullable()->after('nama_sekolah');
            $table->string('dinas_pendidikan')->nullable()->after('instansi_pemerintah');
            $table->text('alamat_sekolah')->nullable()->after('dinas_pendidikan');
        });

        // Backfill: isi default kop untuk template yang sudah ada,
        // supaya tampilan rapor yang sudah berjalan tidak berubah.
        DB::table('template_rapors')->update([
            'instansi_pemerintah' => 'PEMERINTAH KOTA BANYUWANGI',
            'dinas_pendidikan' => 'DINAS PENDIDIKAN KOTA BANYUWANGI',
            'alamat_sekolah' => "JL. Raya Situbondo No. 120 Krajan\nKec. Wongsorejo, Kab. Banyuwangi, Jawa Timur",
        ]);
    }

    public function down(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            $table->dropColumn(['instansi_pemerintah', 'dinas_pendidikan', 'alamat_sekolah']);
        });
    }
};