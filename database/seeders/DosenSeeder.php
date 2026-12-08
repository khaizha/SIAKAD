<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Nama & email diambil dari tabel users agar selalu konsisten.
        $users = DB::table('users')->where('role', 'dosen')->get()->keyBy('username');

        // nidn => [jabatan, no_hp, is_wali]
        $data = [
            '0412038801' => ['Lektor Kepala', '081311110001', true],
            '0415048502' => ['Lektor',        '081311110002', true],
            '0420058003' => ['Asisten Ahli',  '081311110003', false],
        ];

        foreach ($data as $nidn => [$jabatan, $noHp, $isWali]) {
            $user = $users[$nidn];

            DB::table('dosens')->insert([
                'nidn'          => $nidn,
                'user_id'       => $user->id,
                'nama'          => $user->name,
                'email'         => $user->email,
                'no_hp'         => $noHp,
                'jabatan'       => $jabatan,
                'program_studi' => 'Informatika',
                'is_wali'       => $isWali,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
    }
}
