<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Kurikulum;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data contoh untuk menguji Modul Dosen (khusus development, aman dijalankan berulang).
 *
 * Login dosen   : username 0412087501 / password "password"
 * Hasil        : 1 dosen wali, 4 jadwal (1 jadwal jatuh di hari ini),
 *                3 mahasiswa bimbingan -> 1 KRS 'disetujui', 2 KRS 'menunggu'.
 */
class DosenDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Abaikan $fillable di model supaya seeder tidak tergantung isi model Dilla.
        Model::unguard();

        $tahunAjaran = '2026/2027 Ganjil';
        // Enum hari hanya Senin-Sabtu; kalau hari ini Minggu, pakai Senin.
        $hariIni = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'][now()->dayOfWeekIso] ?? 'Senin';

        $kurikulum = Kurikulum::updateOrCreate(
            ['kode_kurikulum' => 'K2024'],
            ['nama_kurikulum' => 'Kurikulum Informatika 2024', 'tahun_mulai' => 2024, 'is_aktif' => true]
        );

        $kelas = Kelas::updateOrCreate(
            ['kode_kelas' => 'IF-5A'],
            ['nama_kelas' => 'Informatika 5A', 'program_studi' => 'Informatika', 'angkatan' => 2023, 'kapasitas' => 40]
        );

        // --- Dosen (dosen wali) ---
        $userDosen = User::updateOrCreate(
            ['username' => '0412087501'],
            ['name' => 'Dr. Ahmad Hidayat, M.Kom.', 'email' => 'ahmad.hidayat@example.test',
             'password' => Hash::make('password'), 'role' => 'dosen']
        );

        $dosen = Dosen::updateOrCreate(
            ['nidn' => '0412087501'],
            ['user_id' => $userDosen->id, 'nama' => 'Dr. Ahmad Hidayat, M.Kom.', 'email' => 'ahmad.hidayat@example.test',
             'no_hp' => '081200000001', 'jabatan' => 'Lektor', 'program_studi' => 'Informatika', 'is_wali' => true]
        );

        // --- Mata kuliah + jadwal ---
        // [kode_mk, nama_mk, sks, hari, jam_mulai, jam_selesai, ruangan]
        $daftarMk = [
            ['IF501', 'Implementasi Perangkat Lunak', 3, $hariIni, '08:00', '10:30', 'Lab-04'],
            ['IF502', 'Pemrograman Web Lanjut',       3, 'Selasa', '10:00', '12:30', 'Lab-02'],
            ['IF503', 'Kecerdasan Buatan',            3, 'Rabu',   '13:00', '15:30', 'Teori-01'],
            ['IF504', 'Basis Data Lanjut',            3, 'Kamis',  '08:00', '10:30', 'Teori-03'],
        ];

        $jadwals = [];
        foreach ($daftarMk as [$kode, $nama, $sks, $hari, $mulai, $selesai, $ruang]) {
            MataKuliah::updateOrCreate(
                ['kode_mk' => $kode],
                ['kurikulum_id' => $kurikulum->id, 'nama_mk' => $nama, 'sks' => $sks,
                 'semester' => 5, 'program_studi' => 'Informatika', 'kategori' => 'Wajib']
            );

            $jadwals[$kode] = Jadwal::updateOrCreate(
                ['kode_mk' => $kode, 'nidn' => $dosen->nidn, 'kelas_id' => $kelas->id],
                ['hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai,
                 'ruangan' => $ruang, 'tahun_ajaran' => $tahunAjaran]
            );
        }
        $totalSks = array_sum(array_column($daftarMk, 2));

        // --- Mahasiswa bimbingan + KRS ---
        // [nim, nama, jenis_kelamin, status KRS]
        $daftarMhs = [
            ['2450081001', 'Budi Santoso',    'L', 'disetujui'],
            ['2450081002', 'Citra Lestari',   'P', 'menunggu'],
            ['2450081003', 'Dewi Anggraini',  'P', 'menunggu'],
        ];

        foreach ($daftarMhs as [$nim, $nama, $jk, $statusKrs]) {
            $userMhs = User::updateOrCreate(
                ['username' => $nim],
                ['name' => $nama, 'email' => $nim . '@example.test',
                 'password' => Hash::make('password'), 'role' => 'mahasiswa']
            );

            Mahasiswa::updateOrCreate(
                ['nim' => $nim],
                ['user_id' => $userMhs->id, 'dosen_wali_nidn' => $dosen->nidn, 'kelas_id' => $kelas->id,
                 'kurikulum_id' => $kurikulum->id, 'nama' => $nama, 'jenis_kelamin' => $jk,
                 'program_studi' => 'Informatika', 'angkatan' => 2023, 'semester_aktif' => 5,
                 'jatah_sks' => 24, 'status_akademik' => 'Aktif']
            );

            $krs = Krs::updateOrCreate(
                ['nim' => $nim, 'semester' => 5, 'tahun_ajaran' => $tahunAjaran],
                ['total_sks' => $totalSks, 'status' => $statusKrs,
                 'verified_at' => $statusKrs === 'disetujui' ? now() : null]
            );

            foreach ($jadwals as $kode => $jadwal) {
                KrsDetail::updateOrCreate(
                    ['krs_id' => $krs->id, 'jadwal_id' => $jadwal->id],
                    ['kode_mk' => $kode]
                );
            }
        }

        Model::reguard();
    }
}
