<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $users       = DB::table('users')->where('role', 'mahasiswa')->get()->keyBy('username');
        $kelas       = DB::table('kelas')->pluck('id', 'kode_kelas');
        $kurikulumId = DB::table('kurikulums')->where('kode_kurikulum', 'KUR-IF-2022')->value('id');

        // nim => [jenis_kelamin, tanggal_lahir, kode_kelas, nidn_dosen_wali, alamat, no_hp]
        $data = [
            '412250001' => ['L', '2006-03-14', 'IF-25A', '0412038801', 'Jl. Gatot Subroto No. 12, Cimahi',   '081200000001'],
            '412250002' => ['P', '2006-07-21', 'IF-25A', '0412038801', 'Jl. Baros No. 45, Cimahi',           '081200000002'],
            '412250003' => ['L', '2006-01-09', 'IF-25A', '0415048502', 'Jl. Kolonel Masturi No. 8, Cimahi',  '081200000003'],
            '412250004' => ['P', '2006-11-30', 'IF-25A', '0415048502', 'Jl. Encep Kartawirya No. 3, Cimahi', '081200000004'],
            '412250005' => ['L', '2006-05-17', 'IF-25B', '0412038801', 'Jl. Pasirkaliki No. 27, Bandung',    '081200000005'],
            '412250006' => ['P', '2006-09-02', 'IF-25B', '0412038801', 'Jl. Cihampelas No. 101, Bandung',    '081200000006'],
            '412250007' => ['L', '2005-12-25', 'IF-25B', '0415048502', 'Jl. Raya Batujajar No. 5, Bandung Barat', '081200000007'],
            '412250008' => ['P', '2006-04-08', 'IF-25B', '0415048502', 'Jl. Leuwigajah No. 66, Cimahi',      '081200000008'],
        ];

        foreach ($data as $nim => [$jk, $tglLahir, $kodeKelas, $nidnWali, $alamat, $noHp]) {
            DB::table('mahasiswas')->insert([
                'nim'             => $nim,
                'user_id'         => $users[$nim]->id,
                'dosen_wali_nidn' => $nidnWali,
                'kelas_id'        => $kelas[$kodeKelas],
                'kurikulum_id'    => $kurikulumId,
                'nama'            => $users[$nim]->name,
                'tanggal_lahir'   => $tglLahir,
                'jenis_kelamin'   => $jk,
                'alamat'          => $alamat,
                'no_hp'           => $noHp,
                'program_studi'   => 'Informatika',
                'angkatan'        => 2025,
                'semester_aktif'  => 3,
                'jatah_sks'       => 24,
                'status_akademik' => 'Aktif',
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        }
    }
}