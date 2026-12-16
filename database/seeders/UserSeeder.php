<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data seeder admin
        $admin = User::create([
            'nomor_identitas' => '362458302101',
            'nama'            => 'Firman Ardiansyah',
            'tempat_lahir'    => 'Banyuwangi',
            'tanggal_lahir'   => '2006-06-30',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'email'           => 'adminsimapis1@gmail.com',
            'password'        => bcrypt('admin1234'),
            'role'            => 'admin',
        ]);
        $admin->assignRoles(['admin']);

        // Data seeder guru (Untuk mengunggah & mengelola Rapor)
        $guru = User::create([
            'nomor_identitas' => '198503122010011002',
            'nama'            => 'Adit, S.Pd.',
            'tempat_lahir'    => 'Banyuwangi',
            'tanggal_lahir'   => '1985-03-12',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'email'           => 'gurusimapis@gmail.com',
            'password'        => bcrypt('guru1234'),
            'role'            => 'guru',
        ]);
        $guru->assignRoles(['guru']);

        // Data seeder kepala sekolah (Untuk melihat monitoring grafik nilai & prestasi)
        $kepsek = User::create([
            'nomor_identitas' => '197408251999031001', // Contoh NIP Kepsek
            'nama'            => 'Abd. Muni, S.Pd.I',
            'tempat_lahir'    => 'Surabaya',
            'tanggal_lahir'   => '1974-08-25',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'email'           => 'kepseksimapis@gmail.com',
            'password'        => bcrypt('kepsek1234'),
            'role'            => 'kepala sekolah', // Menggunakan spasi & lowercase aman
        ]);
        $kepsek->assignRoles(['kepala sekolah']);

        // Data seeder siswa 1 (Untuk menguji filter data milik sendiri)
        $upin = User::create([
            'nomor_identitas' => '0061234561', // Contoh NISN Siswa
            'nama'            => 'Upin',
            'tempat_lahir'    => 'Banyuwangi',
            'tanggal_lahir'   => '2007-04-15',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'kelas'           => 'VI (Enam)',
            'email'           => 'upinsiswa@gmail.com',
            'password'        => bcrypt('upin1234'),
            'role'            => 'siswa',
        ]);
        $upin->assignRoles(['siswa']);

        // 5. Data seeder siswa 2 (Untuk memastikan Siswa 1 tidak bisa mengintip data Siswa 2)
        $ipin = User::create([
            'nomor_identitas' => '0061234562',
            'nama'            => 'Ipin',
            'tempat_lahir'    => 'Banyuwangi',
            'tanggal_lahir'   => '2007-09-20',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'kelas'           => 'VI (Enam)',
            'email'           => 'ipinsiswa@gmail.com',
            'password'        => bcrypt('ipin1234'),
            'role'            => 'siswa',
        ]);
        $ipin->assignRoles(['siswa']);
    }
}