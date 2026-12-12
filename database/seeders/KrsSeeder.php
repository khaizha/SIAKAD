<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $now       = now();
        $sks       = DB::table('mata_kuliahs')->pluck('sks', 'kode_mk');
        $mahasiswa = DB::table('mahasiswas')->orderBy('nim')->get()->values();

        $taGenap  = '2025/2026'; // semester 2 (Genap)
        $taGanjil = '2026/2027'; // semester 3 (Ganjil)

        $semester2 = ['IF201', 'IF202', 'IF203', 'IF204'];
        $semester3 = ['IF301', 'IF302', 'IF303', 'IF304', 'IF305', 'IF306'];

        // Membuat 1 KRS beserta detail mata kuliahnya.
        $buatKrs = function (object $m, int $semester, string $tahunAjaran, array $kodeMk, string $status, ?string $catatan = null) use ($sks, $now): void {
            $krsId = DB::table('krs')->insertGetId([
                'nim'          => $m->nim,
                'semester'     => $semester,
                'tahun_ajaran' => $tahunAjaran,
                'total_sks'    => collect($kodeMk)->sum(fn ($kode) => $sks[$kode]),
                'status'       => $status,
                'catatan_wali' => $catatan,
                'verified_at'  => in_array($status, ['disetujui', 'ditolak'], true) ? $now : null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

            foreach ($kodeMk as $kode) {
                $jadwalId = DB::table('jadwals')
                    ->where('kelas_id', $m->kelas_id)
                    ->where('kode_mk', $kode)
                    ->where('tahun_ajaran', $tahunAjaran)
                    ->value('id');

                DB::table('krs_details')->insert([
                    'krs_id'     => $krsId,
                    'jadwal_id'  => $jadwalId,
                    'kode_mk'    => $kode,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        };

        foreach ($mahasiswa as $i => $m) {
            // Semester 2: semua mahasiswa sudah punya KRS disetujui (basis data KHS & transkrip).
            $buatKrs($m, 2, $taGenap, $semester2, 'disetujui');

            // Semester 3: sengaja dibuat bervariasi agar semua status bisa diuji.
            match ($i) {
                0 => $buatKrs($m, 3, $taGanjil, array_slice($semester3, 0, 3), 'draft'),
                1 => $buatKrs($m, 3, $taGanjil, $semester3, 'menunggu'),
                2 => $buatKrs($m, 3, $taGanjil, $semester3, 'disetujui'),
                3 => $buatKrs($m, 3, $taGanjil, $semester3, 'ditolak',
                        'Mohon ganti Kewirausahaan Digital dengan mata kuliah pilihan lain sesuai rencana studi.'),
                default => null, // mahasiswa 5-8 belum mengisi KRS semester 3
            };
        }
    }
}