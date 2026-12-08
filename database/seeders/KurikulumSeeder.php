<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KurikulumSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('kurikulums')->insert([
            [
                'kode_kurikulum' => 'KUR-IF-2022',
                'nama_kurikulum' => 'Kurikulum Informatika 2022',
                'tahun_mulai'    => 2022,
                'is_aktif'       => true,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode_kurikulum' => 'KUR-IF-2018',
                'nama_kurikulum' => 'Kurikulum Informatika 2018',
                'tahun_mulai'    => 2018,
                'is_aktif'       => false,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }
}