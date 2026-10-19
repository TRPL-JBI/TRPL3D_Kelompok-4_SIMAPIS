<?php

use App\Services\KenaikanKelasService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menaikkan tabel kenaikan_kelas dari "catatan kenaikan" menjadi
 * "catatan keputusan akhir".
 *
 * Sebelumnya baris hanya dibuat saat siswa naik, sehingga keputusan
 * "tinggal kelas" tidak pernah tersimpan dan tidak bisa dibedakan dari
 * "belum diputuskan". Sekarang satu baris = satu keputusan akhir
 * (naik / tidak naik) per siswa per tahun ajaran, dan keputusan itu
 * boleh diubah berkali-kali tanpa menggeser kelas lebih dari satu tingkat.
 *
 * @see KenaikanKelasService
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kenaikan_kelas', function (Blueprint $table) {
            $table->enum('keputusan', ['naik', 'tidak'])->nullable()->after('kelas_tujuan');
            $table->foreignId('decided_by')->nullable()->after('keputusan')->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable()->after('decided_by');
        });

        // Baris yang sudah ada pasti hasil kenaikan otomatis, jadi keputusan 'naik'.
        DB::table('kenaikan_kelas')
            ->whereNull('keputusan')
            ->update(['keputusan' => 'naik', 'decided_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('kenaikan_kelas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('decided_by');
            $table->dropColumn(['keputusan', 'decided_by', 'decided_at']);
        });
    }
};
