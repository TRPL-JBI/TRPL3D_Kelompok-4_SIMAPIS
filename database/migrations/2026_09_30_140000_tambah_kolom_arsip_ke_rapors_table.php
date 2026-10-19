<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Arsip rapor otomatis.
 *
 * Rapor diarsipkan otomatis begitu keputusan akhir kelas disimpan: record
 * rapors dibuat dan PDF-nya dibekukan. PDF disimpan di disk "local" (bukan
 * "public") supaya hanya bisa diambil lewat controller yang memeriksa
 * kepemilikan, sama seperti rapor hasil unggah guru.
 *
 * Kolom "sumber" membedakan arsip otomatis dari rapor yang diunggah guru
 * secara manual, supaya pembatalan keputusan hanya menghapus arsip otomatis.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapors', function (Blueprint $table) {
            $table->foreignId('tahun_ajaran_id')->nullable()->after('semester')->constrained('tahun_ajarans')->nullOnDelete();
            $table->foreignId('kenaikan_kelas_id')->nullable()->after('tahun_ajaran_id')->constrained('kenaikan_kelas')->nullOnDelete();
            $table->enum('keputusan', ['naik', 'tidak'])->nullable()->after('kenaikan_kelas_id');
            $table->string('kelas_asal', 32)->nullable()->after('keputusan');
            $table->timestamp('archived_at')->nullable()->after('kelas_asal');

            // PDF boleh kosong bila pembuatan file gagal, arsip tetap tercatat.
            $table->string('rapor_path')->nullable()->change();

            $table->string('sumber', 16)->default('manual')->after('archived_at');
        });

        // Rapor lama menyimpan tahun ajaran sebagai teks ("2025/2026").
        $daftarTahunAjaran = DB::table('tahun_ajarans')
            ->select(['id', 'tahun_awal', 'tahun_akhir'])
            ->get();

        DB::table('rapors')->whereNull('tahun_ajaran_id')->orderBy('id')->chunkById(200, function ($rapors) use ($daftarTahunAjaran) {
            foreach ($rapors as $rapor) {
                $cocok = $daftarTahunAjaran->first(
                    fn ($ta) => $ta->tahun_awal.'/'.$ta->tahun_akhir === $rapor->tahun_ajaran
                );

                if ($cocok) {
                    DB::table('rapors')->where('id', $rapor->id)->update(['tahun_ajaran_id' => $cocok->id]);
                }
            }
        });

        // One student, one report archive per year per semester. NULL stays
        // NULL and never conflicts, so unmatched legacy rows are safe.
        Schema::table('rapors', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'tahun_ajaran_id', 'semester'],
                'rapors_siswa_tahun_semester_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('rapors', function (Blueprint $table) {
            $table->dropUnique('rapors_siswa_tahun_semester_unique');
            $table->dropConstrainedForeignId('tahun_ajaran_id');
            $table->dropConstrainedForeignId('kenaikan_kelas_id');
            $table->dropColumn(['keputusan', 'kelas_asal', 'archived_at', 'sumber']);
            $table->string('rapor_path')->nullable(false)->change();
        });
    }
};
