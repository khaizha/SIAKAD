<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        mt_srand(2026); // seed tetap supaya data nilai selalu sama setiap kali seeding

        // Nilai hanya dibuat untuk KRS semester 2 yang sudah disetujui.
        $details = DB::table('krs_details')
            ->join('krs', 'krs.id', '=', 'krs_details.krs_id')
            ->where('krs.status', 'disetujui')
            ->where('krs.semester', 2)
            ->select('krs_details.id as detail_id', 'krs_details.kode_mk', 'krs.nim')
            ->orderBy('krs.nim')
            ->orderBy('krs_details.id')
            ->get();

        $rows = [];
        foreach ($details as $d) {
            $tugas = mt_rand(60, 100);
            $uts   = mt_rand(45, 95);
            $uas   = mt_rand(40, 98);

            // Rumus PRD: 10% Tugas + 30% UTS + 60% UAS
            $akhir = round((0.10 * $tugas) + (0.30 * $uts) + (0.60 * $uas), 2);

            $rows[] = [
                'nim'           => $d->nim,
                'kode_mk'       => $d->kode_mk,
                'krs_detail_id' => $d->detail_id,
                'nilai_tugas'   => $tugas,
                'nilai_uts'     => $uts,
                'nilai_uas'     => $uas,
                'nilai_akhir'   => $akhir,
                'nilai_huruf'   => $this->huruf($akhir),
                'bobot'         => $this->bobot($akhir),
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }

        DB::table('nilais')->insert($rows);
    }

    /** Konversi huruf mutu sesuai PRD. */
    private function huruf(float $nilai): string
    {
        return match (true) {
            $nilai >= 80 => 'A',
            $nilai >= 75 => 'A-',
            $nilai >= 70 => 'B+',
            $nilai >= 65 => 'B',
            $nilai >= 55 => 'C',
            $nilai >= 40 => 'D',
            default      => 'E',
        };
    }

    /** Bobot huruf mutu sesuai PRD. */
    private function bobot(float $nilai): float
    {
        return match (true) {
            $nilai >= 80 => 4.00,
            $nilai >= 75 => 3.75,
            $nilai >= 70 => 3.50,
            $nilai >= 65 => 3.00,
            $nilai >= 55 => 2.00,
            $nilai >= 40 => 1.00,
            default      => 0.00,
        };
    }
}