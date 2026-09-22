<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat tabel roles (master peran) dan role_user (pivot user ↔ role)
     * sehingga 1 user dapat memiliki lebih dari satu peran (mis. admin + guru).
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('label')->nullable();
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->primary(['user_id', 'role_id']);
        });

        // Seed role default
        $roleIds = [];
        foreach ([
            'admin' => 'Administrator',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            'kepala sekolah' => 'Kepala Sekolah',
        ] as $kode => $label) {
            $roleIds[$kode] = DB::table('roles')->insertGetId([
                'kode' => $kode,
                'label' => $label,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Backfill pivot dari kolom role legacy pada users yang sudah ada
        foreach (DB::table('users')->select('id', 'role')->get() as $user) {
            if (isset($roleIds[$user->role])) {
                DB::table('role_user')->insert([
                    'user_id' => $user->id,
                    'role_id' => $roleIds[$user->role],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
    }
};