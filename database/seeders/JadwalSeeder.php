<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $now   = now();
        $kelas = DB::table('kelas')->pluck('id', 'kode_kelas');

        $d1 = '0412038801'; // Dr. Ahmad Fauzi
        $d2 = '0415048502'; // Siti Nurhaliza
        $d3 = '0420058003'; // Budi Santoso

        $genap  = '2025/2026'; // semester 2 (Genap)
        $ganjil = '2026/2027'; // semester 3 (Ganjil)

        // [tahun_ajaran, kode_kelas, kode_mk, nidn, hari, jam_mulai, jam_selesai, ruangan]
        // Dirancang tanpa bentrok: tidak ada ruangan atau dosen yang dipakai di waktu yang sama.
        $jadwal = [
            // ===== Semester 2 — Kelas IF-25A (pagi, R.101) =====
            [$genap, 'IF-25A', 'IF201', $d1, 'Senin',  '08:00', '10:30', 'R.101'],
            [$genap, 'IF-25A', 'IF202', $d2, 'Selasa', '08:00', '10:30', 'R.101'],
            [$genap, 'IF-25A', 'IF203', $d3, 'Rabu',   '08:00', '10:30', 'R.101'],
            [$genap, 'IF-25A', 'IF204', $d3, 'Kamis',  '08:00', '09:40', 'R.101'],
            // ===== Semester 2 — Kelas IF-25B (siang, R.102) =====
            [$genap, 'IF-25B', 'IF201', $d1, 'Senin',  '13:00', '15:30', 'R.102'],
            [$genap, 'IF-25B', 'IF202', $d2, 'Selasa', '13:00', '15:30', 'R.102'],
            [$genap, 'IF-25B', 'IF203', $d3, 'Rabu',   '13:00', '15:30', 'R.102'],
            [$genap, 'IF-25B', 'IF204', $d3, 'Kamis',  '13:00', '14:40', 'R.102'],

            // ===== Semester 3 — Kelas IF-25A (pagi, R.101) =====
            [$ganjil, 'IF-25A', 'IF301', $d1, 'Senin',  '08:00', '10:30', 'R.101'],
            [$ganjil, 'IF-25A', 'IF302', $d2, 'Senin',  '10:30', '13:00', 'R.101'],
            [$ganjil, 'IF-25A', 'IF303', $d3, 'Selasa', '08:00', '10:30', 'R.101'],
            [$ganjil, 'IF-25A', 'IF304', $d1, 'Selasa', '10:30', '13:00', 'R.101'],
            [$ganjil, 'IF-25A', 'IF305', $d2, 'Rabu',   '08:00', '09:40', 'R.101'],
            [$ganjil, 'IF-25A', 'IF306', $d3, 'Rabu',   '09:40', '11:20', 'R.101'],
            // ===== Semester 3 — Kelas IF-25B (siang, R.102) =====
            [$ganjil, 'IF-25B', 'IF301', $d1, 'Senin',  '13:00', '15:30', 'R.102'],
            [$ganjil, 'IF-25B', 'IF302', $d2, 'Senin',  '15:30', '18:00', 'R.102'],
            [$ganjil, 'IF-25B', 'IF303', $d3, 'Selasa', '13:00', '15:30', 'R.102'],
            [$ganjil, 'IF-25B', 'IF304', $d1, 'Selasa', '15:30', '18:00', 'R.102'],
            [$ganjil, 'IF-25B', 'IF305', $d2, 'Rabu',   '13:00', '14:40', 'R.102'],
            [$ganjil, 'IF-25B', 'IF306', $d3, 'Rabu',   '14:40', '16:20', 'R.102'],
        ];

        $rows = array_map(fn (array $j) => [
            'kode_mk'      => $j[2],
            'nidn'         => $j[3],
            'kelas_id'     => $kelas[$j[1]],
            'hari'         => $j[4],
            'jam_mulai'    => $j[5],
            'jam_selesai'  => $j[6],
            'ruangan'      => $j[7],
            'tahun_ajaran' => $j[0],
            'created_at'   => $now,
            'updated_at'   => $now,
        ], $jadwal);

        DB::table('jadwals')->insert($rows);
    }
}