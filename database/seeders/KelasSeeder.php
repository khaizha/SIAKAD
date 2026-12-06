<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // [kode, nama, angkatan]
        $daftar = [
            ['IF-25A', 'Informatika 2025 A', 2025],
            ['IF-25B', 'Informatika 2025 B', 2025],
            ['IF-24A', 'Informatika 2024 A', 2024],
        ];

        $rows = array_map(fn (array $k) => [
            'kode_kelas'    => $k[0],
            'nama_kelas'    => $k[1],
            'program_studi' => 'Informatika',
            'angkatan'      => $k[2],
            'kapasitas'     => 40,
            'created_at'    => $now,
            'updated_at'    => $now,
        ], $daftar);

        DB::table('kelas')->insert($rows);
    }
}