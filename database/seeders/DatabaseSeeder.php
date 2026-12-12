<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KurikulumSeeder::class,
            KelasSeeder::class,
            DosenSeeder::class,
            MahasiswaSeeder::class,
            MataKuliahSeeder::class,
            JadwalSeeder::class,
            KrsSeeder::class,
            NilaiSeeder::class,
        ]);
    }
}