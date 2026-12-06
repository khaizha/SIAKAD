<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123'); // di-hash sekali saja agar seeding cepat

        // [username, nama, email, role]
        $daftar = [
            // Admin (NIP)
            ['admin001',   'Administrator Akademik',  'admin@siakad.test',              'admin'],

            // Dosen (NIDN)
            ['0412038801', 'Dr. Ahmad Fauzi, M.T.',   'ahmad.fauzi@siakad.test',        'dosen'],
            ['0415048502', 'Siti Nurhaliza, M.Kom.',  'siti.nurhaliza@siakad.test',     'dosen'],
            ['0420058003', 'Budi Santoso, M.Sc.',     'budi.santoso@siakad.test',       'dosen'],

            // Mahasiswa (NIM)
            ['412250001',  'Raka Pratama',            '412250001@student.siakad.test',  'mahasiswa'],
            ['412250002',  'Salsabila Putri',         '412250002@student.siakad.test',  'mahasiswa'],
            ['412250003',  'Dimas Aditya',            '412250003@student.siakad.test',  'mahasiswa'],
            ['412250004',  'Nadia Rahmawati',         '412250004@student.siakad.test',  'mahasiswa'],
            ['412250005',  'Fajar Nugraha',           '412250005@student.siakad.test',  'mahasiswa'],
            ['412250006',  'Citra Maharani',          '412250006@student.siakad.test',  'mahasiswa'],
            ['412250007',  'Bagas Saputra',           '412250007@student.siakad.test',  'mahasiswa'],
            ['412250008',  'Alya Zahra',              '412250008@student.siakad.test',  'mahasiswa'],
        ];

        $rows = array_map(fn (array $u) => [
            'username'   => $u[0],
            'name'       => $u[1],
            'email'      => $u[2],
            'password'   => $password,
            'role'       => $u[3],
            'avatar'     => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], $daftar);

        DB::table('users')->insert($rows);
    }
}