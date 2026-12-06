<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $kurikulumId = DB::table('kurikulums')->where('kode_kurikulum', 'KUR-IF-2022')->value('id');

        // [kode_mk, nama_mk, sks, semester, kategori]
        $daftar = [
            // Semester 2 (sudah selesai, dipakai untuk data KHS)
            ['IF201', 'Struktur Data',                      3, 2, 'Wajib'],
            ['IF202', 'Basis Data',                         3, 2, 'Wajib'],
            ['IF203', 'Aljabar Linear',                     3, 2, 'Wajib'],
            ['IF204', 'Bahasa Inggris',                     2, 2, 'Wajib'],

            // Semester 3 (semester berjalan, dipakai untuk pengisian KRS)
            ['IF301', 'Pemrograman Berorientasi Objek',     3, 3, 'Wajib'],
            ['IF302', 'Jaringan Komputer',                  3, 3, 'Wajib'],
            ['IF303', 'Sistem Operasi',                     3, 3, 'Wajib'],
            ['IF304', 'Rekayasa Perangkat Lunak',           3, 3, 'Wajib'],
            ['IF305', 'Statistika',                         2, 3, 'Wajib'],
            ['IF306', 'Kewirausahaan Digital',              2, 3, 'Pilihan'],
        ];

        $rows = array_map(fn (array $m) => [
            'kode_mk'       => $m[0],
            'kurikulum_id'  => $kurikulumId,
            'nama_mk'       => $m[1],
            'sks'           => $m[2],
            'semester'      => $m[3],
            'program_studi' => 'Informatika',
            'kategori'      => $m[4],
            'created_at'    => $now,
            'updated_at'    => $now,
        ], $daftar);

        DB::table('mata_kuliahs')->insert($rows);
    }
}