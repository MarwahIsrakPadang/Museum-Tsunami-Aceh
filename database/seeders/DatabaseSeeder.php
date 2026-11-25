<?php

namespace Database\Seeders;

use App\Models\GelangNfc;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default (Admin, Petugas Check-in, Petugas Check-out)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator Museum',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'checkin'],
            [
                'nama' => 'Petugas Gate In',
                'password' => Hash::make('password123'),
                'role' => 'checkin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'checkout'],
            [
                'nama' => 'Petugas Gate Out',
                'password' => Hash::make('password123'),
                'role' => 'checkout',
            ]
        );

        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        // 2. Data Dummy Gelang NFC
        $gelangs = [
            ['kode_gelang' => 'GLG-001', 'uid' => '04:A1:B2:C3:D4:E5:01', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'kondisi' => 'baik', 'tanggal_aktivasi' => $yesterday, 'keterangan' => 'Gelang kunjungan kemarin'],
            ['kode_gelang' => 'GLG-002', 'uid' => '04:A1:B2:C3:D4:E5:02', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Gelang kunjungan selesai hari ini'],
            ['kode_gelang' => 'GLG-003', 'uid' => '04:A1:B2:C3:D4:E5:03', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Gelang pengunjung aktif hari ini'],
            ['kode_gelang' => 'GLG-004', 'uid' => '04:A1:B2:C3:D4:E5:04', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Gelang terdaftar menunggu check-in'],
            ['kode_gelang' => 'GLG-005', 'uid' => '04:A1:B2:C3:D4:E5:05', 'tipe' => 'NTAG215', 'status' => 'siap_pakai', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Stok loket siap pakai'],
            ['kode_gelang' => 'GLG-006', 'uid' => '04:A1:B2:C3:D4:E5:06', 'tipe' => 'NTAG215', 'status' => 'siap_pakai', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Stok loket siap pakai'],
            ['kode_gelang' => 'GLG-007', 'uid' => '04:A1:B2:C3:D4:E5:07', 'tipe' => 'NTAG215', 'status' => 'siap_pakai', 'kondisi' => 'baik', 'tanggal_aktivasi' => $today, 'keterangan' => 'Stok loket siap pakai'],
            ['kode_gelang' => 'GLG-008', 'uid' => '04:A1:B2:C3:D4:E5:08', 'tipe' => 'NTAG215', 'status' => 'nonaktif', 'kondisi' => 'rusak', 'tanggal_aktivasi' => $yesterday, 'keterangan' => 'Chip tidak terbaca'],
        ];

        $gelangModels = [];
        foreach ($gelangs as $g) {
            $gelangModels[$g['kode_gelang']] = GelangNfc::updateOrCreate(['uid' => $g['uid']], $g);
        }

        // 3. Data Dummy Pengunjung
        $p1 = Pengunjung::create([
            'nama' => 'Teuku Rasyid',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1998-05-12',
            'jenis_identitas' => 'KTP',
            'nomor_identitas' => '1171011205980001',
            'asal_daerah' => 'Banda Aceh',
            'instansi' => 'Universitas Syiah Kuala',
            'kategori' => 'Pelajar/Mahasiswa',
            'no_telepon' => '081269001122',
            'email' => 'rasyid@example.com',
            'alamat' => 'Jl. Teuku Nyak Arief, Banda Aceh',
        ]);

        $p2 = Pengunjung::create([
            'nama' => 'Cut Meutia Sari',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1995-08-17',
            'jenis_identitas' => 'KTP',
            'nomor_identitas' => '1271025708950002',
            'asal_daerah' => 'Medan',
            'instansi' => 'Umum',
            'kategori' => 'Domestik',
            'no_telepon' => '081370003344',
            'email' => 'meutia@example.com',
            'alamat' => 'Jl. Gatot Subroto, Medan',
        ]);

        $p3 = Pengunjung::create([
            'nama' => 'Hiroshi Tanaka',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1989-11-03',
            'jenis_identitas' => 'Paspor',
            'nomor_identitas' => 'JP99887766',
            'asal_daerah' => 'Tokyo, Jepang',
            'instansi' => 'JICA Research',
            'kategori' => 'Mancanegara',
            'no_telepon' => '+819012345678',
            'email' => 'tanaka@example.jp',
            'alamat' => 'Shibuya, Tokyo',
        ]);

        $p4 = Pengunjung::create([
            'nama' => 'Siti Rahmah',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2004-02-20',
            'jenis_identitas' => 'Kartu Pelajar',
            'nomor_identitas' => 'SMAN1-2024-088',
            'asal_daerah' => 'Lhokseumawe',
            'instansi' => 'SMA Negeri 1 Lhokseumawe',
            'kategori' => 'Rombongan',
            'no_telepon' => '085260112233',
            'email' => 'siti.rahmah@example.com',
            'alamat' => 'Lhokseumawe, Aceh',
        ]);

        // Pengunjung daftar mandiri yang belum ditautkan gelang
        Pengunjung::create([
            'nama' => 'Muhammad Iqbal',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2000-09-10',
            'jenis_identitas' => 'KTP',
            'nomor_identitas' => '1106011009000004',
            'asal_daerah' => 'Aceh Besar',
            'instansi' => 'UIN Ar-Raniry',
            'kategori' => 'Pelajar/Mahasiswa',
            'no_telepon' => '082277889900',
            'email' => 'iqbal@example.com',
            'alamat' => 'Darussalam, Aceh Besar',
        ]);

        // 4. Data Dummy Kunjungan
        // Kunjungan kemarin (selesai)
        Kunjungan::create([
            'id_pengunjung' => $p1->id_pengunjung,
            'id_gelang' => $gelangModels['GLG-001']->id_gelang,
            'nomor_id' => '001',
            'tanggal_operasional' => $yesterday,
            'waktu_masuk' => Carbon::yesterday()->setTime(10, 0, 0),
            'waktu_keluar' => Carbon::yesterday()->setTime(11, 15, 0),
            'durasi' => 75,
            'status' => 'selesai',
        ]);

        // Kunjungan hari ini - selesai (001)
        Kunjungan::create([
            'id_pengunjung' => $p2->id_pengunjung,
            'id_gelang' => $gelangModels['GLG-002']->id_gelang,
            'nomor_id' => '001',
            'tanggal_operasional' => $today,
            'waktu_masuk' => Carbon::now()->subMinutes(95),
            'waktu_keluar' => Carbon::now()->subMinutes(20),
            'durasi' => 75,
            'status' => 'selesai',
        ]);

        // Kunjungan hari ini - sedang berkunjung (002)
        Kunjungan::create([
            'id_pengunjung' => $p3->id_pengunjung,
            'id_gelang' => $gelangModels['GLG-003']->id_gelang,
            'nomor_id' => '002',
            'tanggal_operasional' => $today,
            'waktu_masuk' => Carbon::now()->subMinutes(35),
            'waktu_keluar' => null,
            'durasi' => null,
            'status' => 'sedang_berkunjung',
        ]);

        // Kunjungan hari ini - terdaftar menunggu check-in (003)
        Kunjungan::create([
            'id_pengunjung' => $p4->id_pengunjung,
            'id_gelang' => $gelangModels['GLG-004']->id_gelang,
            'nomor_id' => '003',
            'tanggal_operasional' => $today,
            'waktu_masuk' => null,
            'waktu_keluar' => null,
            'durasi' => null,
            'status' => 'terdaftar',
        ]);
    }
}
