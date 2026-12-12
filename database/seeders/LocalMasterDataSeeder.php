<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LocalMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123');

        /*
        |--------------------------------------------------------------------------
        | 1. AKUN PENGGUNA
        |--------------------------------------------------------------------------
        | Akun yang sudah ada tidak akan ditimpa.
        */

        $users = [
            ['admin001', 'Administrator Akademik', 'admin@siakad.test', 'admin'],

            ['0412038801', 'Dr. Ahmad Fauzi, M.T.', 'ahmad.fauzi@siakad.test', 'dosen'],
            ['0415048502', 'Siti Nurhaliza, M.Kom.', 'siti.nurhaliza@siakad.test', 'dosen'],

            ['412250001', 'Raka Pratama', '412250001@student.siakad.test', 'mahasiswa'],
            ['412250002', 'Salsabila Putri', '412250002@student.siakad.test', 'mahasiswa'],
            ['412250003', 'Dimas Aditya', '412250003@student.siakad.test', 'mahasiswa'],
            ['412250004', 'Nadia Rahmawati', '412250004@student.siakad.test', 'mahasiswa'],
            ['412250005', 'Fajar Nugraha', '412250005@student.siakad.test', 'mahasiswa'],
            ['412250006', 'Citra Maharani', '412250006@student.siakad.test', 'mahasiswa'],
            ['412250007', 'Bagas Saputra', '412250007@student.siakad.test', 'mahasiswa'],
            ['412250008', 'Alya Zahra', '412250008@student.siakad.test', 'mahasiswa'],
        ];

        foreach ($users as $u) {
            if (!DB::table('users')->where('username', $u[0])->exists()) {
                DB::table('users')->insert([
                    'username' => $u[0],
                    'name' => $u[1],
                    'email' => $u[2],
                    'password' => $password,
                    'role' => $u[3],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. KURIKULUM
        |--------------------------------------------------------------------------
        */

        $kurikulums = [
            ['KUR-IF-2022', 'Kurikulum Informatika 2022', 2022, true],
            ['KUR-IF-2018', 'Kurikulum Informatika 2018', 2018, false],
        ];

        foreach ($kurikulums as $k) {
            if (!DB::table('kurikulums')->where('kode_kurikulum', $k[0])->exists()) {
                DB::table('kurikulums')->insert([
                    'kode_kurikulum' => $k[0],
                    'nama_kurikulum' => $k[1],
                    'tahun_mulai' => $k[2],
                    'is_aktif' => $k[3],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $kurikulumId = DB::table('kurikulums')
            ->where('kode_kurikulum', 'KUR-IF-2022')
            ->value('id');

        /*
        |--------------------------------------------------------------------------
        | 3. KELAS
        |--------------------------------------------------------------------------
        */

        $kelasData = [
            ['IF-25A', 'Informatika 2025 A', 2025],
            ['IF-25B', 'Informatika 2025 B', 2025],
            ['IF-24A', 'Informatika 2024 A', 2024],
        ];

        foreach ($kelasData as $k) {
            if (!DB::table('kelas')->where('kode_kelas', $k[0])->exists()) {
                DB::table('kelas')->insert([
                    'kode_kelas' => $k[0],
                    'nama_kelas' => $k[1],
                    'program_studi' => 'Informatika',
                    'angkatan' => $k[2],
                    'kapasitas' => 40,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $kelas = DB::table('kelas')->pluck('id', 'kode_kelas');

        /*
        |--------------------------------------------------------------------------
        | 4. DOSEN
        |--------------------------------------------------------------------------
        | Budi Santoso menggunakan NIDN lokal 0123456789.
        */

        $dosenData = [
            [
                '0412038801',
                '0412038801',
                'Lektor Kepala',
                '081311110001',
                true,
            ],
            [
                '0415048502',
                '0415048502',
                'Lektor',
                '081311110002',
                true,
            ],
        ];

        foreach ($dosenData as $d) {
            $user = DB::table('users')
                ->where('username', $d[1])
                ->first();

            if ($user && !DB::table('dosens')->where('nidn', $d[0])->exists()) {
                DB::table('dosens')->insert([
                    'nidn' => $d[0],
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_hp' => $d[3],
                    'jabatan' => $d[2],
                    'program_studi' => 'Informatika',
                    'is_wali' => $d[4],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 5. MAHASISWA
        |--------------------------------------------------------------------------
        | Mahasiswa yang sudah ada tidak akan diubah.
        */

        $mahasiswaData = [
            '412250001' => ['L', '2006-03-14', 'IF-25A', '0412038801', 'Jl. Gatot Subroto No. 12, Cimahi', '081200000001'],
            '412250002' => ['P', '2006-07-21', 'IF-25A', '0412038801', 'Jl. Baros No. 45, Cimahi', '081200000002'],
            '412250003' => ['L', '2006-01-09', 'IF-25A', '0415048502', 'Jl. Kolonel Masturi No. 8, Cimahi', '081200000003'],
            '412250004' => ['P', '2006-11-30', 'IF-25A', '0415048502', 'Jl. Encep Kartawirya No. 3, Cimahi', '081200000004'],
            '412250005' => ['L', '2006-05-17', 'IF-25B', '0412038801', 'Jl. Pasirkaliki No. 27, Bandung', '081200000005'],
            '412250006' => ['P', '2006-09-02', 'IF-25B', '0412038801', 'Jl. Cihampelas No. 101, Bandung', '081200000006'],
            '412250007' => ['L', '2005-12-25', 'IF-25B', '0415048502', 'Jl. Raya Batujajar No. 5, Bandung Barat', '081200000007'],
            '412250008' => ['P', '2006-04-08', 'IF-25B', '0415048502', 'Jl. Leuwigajah No. 66, Cimahi', '081200000008'],
        ];

        foreach ($mahasiswaData as $nim => $m) {
            $user = DB::table('users')
                ->where('username', $nim)
                ->first();

            if (!$user || DB::table('mahasiswas')->where('nim', $nim)->exists()) {
                continue;
            }

            DB::table('mahasiswas')->insert([
                'nim' => $nim,
                'user_id' => $user->id,
                'dosen_wali_nidn' => $m[3],
                'kelas_id' => $kelas[$m[2]],
                'kurikulum_id' => $kurikulumId,
                'nama' => $user->name,
                'tanggal_lahir' => $m[1],
                'jenis_kelamin' => $m[0],
                'alamat' => $m[4],
                'no_hp' => $m[5],
                'program_studi' => 'Informatika',
                'angkatan' => 2025,
                'semester_aktif' => 3,
                'jatah_sks' => 24,
                'status_akademik' => 'Aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 6. MATA KULIAH
        |--------------------------------------------------------------------------
        */

        $mataKuliah = [
            ['IF201', 'Struktur Data', 3, 2, 'Wajib'],
            ['IF202', 'Basis Data', 3, 2, 'Wajib'],
            ['IF203', 'Aljabar Linear', 3, 2, 'Wajib'],
            ['IF204', 'Bahasa Inggris', 2, 2, 'Wajib'],
            ['IF301', 'Pemrograman Berorientasi Objek', 3, 3, 'Wajib'],
            ['IF302', 'Jaringan Komputer', 3, 3, 'Wajib'],
            ['IF303', 'Sistem Operasi', 3, 3, 'Wajib'],
            ['IF304', 'Rekayasa Perangkat Lunak', 3, 3, 'Wajib'],
            ['IF305', 'Statistika', 2, 3, 'Wajib'],
            ['IF306', 'Kewirausahaan Digital', 2, 3, 'Pilihan'],
        ];

        foreach ($mataKuliah as $m) {
            if (!DB::table('mata_kuliahs')->where('kode_mk', $m[0])->exists()) {
                DB::table('mata_kuliahs')->insert([
                    'kode_mk' => $m[0],
                    'kurikulum_id' => $kurikulumId,
                    'nama_mk' => $m[1],
                    'sks' => $m[2],
                    'semester' => $m[3],
                    'program_studi' => 'Informatika',
                    'kategori' => $m[4],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $this->command->info('Data master lokal berhasil diperiksa dan ditambahkan.');
    }
}
