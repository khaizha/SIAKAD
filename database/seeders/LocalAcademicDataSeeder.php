<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocalAcademicDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            // Pemetaan dosen lokal.
            $d1 = '0412038801';
            $d2 = '0415048502';
            $d3 = '0123456789'; // Budi Santoso lokal

            $kelas = DB::table('kelas')->pluck('id', 'kode_kelas');

            $mahasiswa = DB::table('mahasiswas')
                ->whereNotNull('kelas_id')
                ->orderBy('nim')
                ->get();

            $semester2 = ['IF201', 'IF202', 'IF203', 'IF204'];
            $semester3 = ['IF301', 'IF302', 'IF303', 'IF304', 'IF305', 'IF306'];

            $genap = '2025/2026';
            $ganjil = '2026/2027';

            // Data jadwal:
            // tahun ajaran, kelas, kode MK, NIDN, hari,
            // jam mulai, jam selesai, ruangan.
            $jadwalData = [];

            foreach (['IF-25A', 'IF-25B'] as $kodeKelas) {
                $pagi = $kodeKelas === 'IF-25A';

                $offset = $pagi ? '08:00' : '13:00';
                $ruangan = $pagi ? 'R.101' : 'R.102';

                foreach ([
                    [$genap, 'IF201', $d1, 'Senin',  '08:00', '10:30'],
                    [$genap, 'IF202', $d2, 'Selasa', '08:00', '10:30'],
                    [$genap, 'IF203', $d3, 'Rabu',   '08:00', '10:30'],
                    [$genap, 'IF204', $d3, 'Kamis',  '08:00', '09:40'],
                ] as $j) {
                    $mulai = $pagi ? $j[4] : str_replace('08:', '13:', $j[4]);
                    $selesai = $pagi ? $j[5] : str_replace('10:', '15:', $j[5]);

                    if ($j[1] === 'IF204') {
                        $mulai = $pagi ? '08:00' : '13:00';
                        $selesai = $pagi ? '09:40' : '14:40';
                    }

                    $jadwalData[] = [
                        $j[0], $kodeKelas, $j[1], $j[2],
                        $j[3], $mulai, $selesai, $ruangan,
                    ];
                }

                $semester3Data = [
                    ['IF301', $d1, 'Senin',  '08:00', '10:30'],
                    ['IF302', $d2, 'Senin',  '10:30', '13:00'],
                    ['IF303', $d3, 'Selasa', '08:00', '10:30'],
                    ['IF304', $d1, 'Selasa', '10:30', '13:00'],
                    ['IF305', $d2, 'Rabu',   '08:00', '09:40'],
                    ['IF306', $d3, 'Rabu',   '09:40', '11:20'],
                ];

                foreach ($semester3Data as $j) {
                    $jadwalData[] = [
                        $ganjil,
                        $kodeKelas,
                        $j[0],
                        $j[1],
                        $j[2],
                        $pagi ? $j[3] : date('H:i', strtotime($j[3]) + 5 * 3600),
                        $pagi ? $j[4] : date('H:i', strtotime($j[4]) + 5 * 3600),
                        $ruangan,
                    ];
                }
            }

            // Tambahkan jadwal jika belum tersedia.
            foreach ($jadwalData as $j) {
                $kelasId = $kelas[$j[1]] ?? null;

                if (!$kelasId) {
                    continue;
                }

                $exists = DB::table('jadwals')
                    ->where('tahun_ajaran', $j[0])
                    ->where('kelas_id', $kelasId)
                    ->where('kode_mk', $j[2])
                    ->exists();

                if (!$exists) {
                    DB::table('jadwals')->insert([
                        'kode_mk' => $j[2],
                        'nidn' => $j[3],
                        'kelas_id' => $kelasId,
                        'hari' => $j[4],
                        'jam_mulai' => $j[5],
                        'jam_selesai' => $j[6],
                        'ruangan' => $j[7],
                        'tahun_ajaran' => $j[0],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $sks = DB::table('mata_kuliahs')->pluck('sks', 'kode_mk');

            // Buat KRS dan detail untuk mahasiswa yang memiliki kelas.
            foreach ($mahasiswa as $i => $m) {
                $rencana = [
                    [2, $genap, $semester2, 'disetujui', null],
                ];

                $semester3Plan = match ($i) {
                    0 => [$semester3[0], $semester3[1], $semester3[2]],
                    default => $semester3,
                };

                $status = match ($i) {
                    0 => 'draft',
                    1 => 'menunggu',
                    2 => 'disetujui',
                    3 => 'ditolak',
                    default => null,
                };

                if ($status !== null) {
                    $rencana[] = [
                        3,
                        $ganjil,
                        $semester3Plan,
                        $status,
                        $status === 'ditolak'
                            ? 'Mohon ganti mata kuliah pilihan sesuai rencana studi.'
                            : null,
                    ];
                }

                foreach ($rencana as [$semester, $ta, $kodeMks, $statusKrs, $catatan]) {
                    $krs = DB::table('krs')
                        ->where('nim', $m->nim)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $ta)
                        ->first();

                    if (!$krs) {
                        $krsId = DB::table('krs')->insertGetId([
                            'nim' => $m->nim,
                            'semester' => $semester,
                            'tahun_ajaran' => $ta,
                            'total_sks' => collect($kodeMks)->sum(
                                fn ($kode) => $sks[$kode] ?? 0
                            ),
                            'status' => $statusKrs,
                            'catatan_wali' => $catatan,
                            'verified_at' => in_array(
                                $statusKrs,
                                ['disetujui', 'ditolak'],
                                true
                            ) ? $now : null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    } else {
                        $krsId = $krs->id;
                    }

                    foreach ($kodeMks as $kode) {
                        $jadwalId = DB::table('jadwals')
                            ->where('kelas_id', $m->kelas_id)
                            ->where('kode_mk', $kode)
                            ->where('tahun_ajaran', $ta)
                            ->value('id');

                        if (!$jadwalId) {
                            continue;
                        }

                        $detail = DB::table('krs_details')
                            ->where('krs_id', $krsId)
                            ->where('kode_mk', $kode)
                            ->first();

                        if (!$detail) {
                            $detailId = DB::table('krs_details')
                                ->insertGetId([
                                    'krs_id' => $krsId,
                                    'jadwal_id' => $jadwalId,
                                    'kode_mk' => $kode,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ]);
                        } else {
                            $detailId = $detail->id;
                        }

                        // Nilai hanya untuk KRS semester 2 yang disetujui.
                        if ($semester === 2 &&
                            $statusKrs === 'disetujui' &&
                            !DB::table('nilais')
                                ->where('krs_detail_id', $detailId)
                                ->exists()) {

                            $tugas = 80;
                            $uts = 75;
                            $uas = 85;
                            $akhir = round(
                                (0.10 * $tugas) +
                                (0.30 * $uts) +
                                (0.60 * $uas),
                                2
                            );

                            [$huruf, $bobot] = match (true) {
                                $akhir >= 80 => ['A', 4.00],
                                $akhir >= 75 => ['A-', 3.75],
                                $akhir >= 70 => ['B+', 3.50],
                                $akhir >= 65 => ['B', 3.00],
                                $akhir >= 55 => ['C', 2.00],
                                $akhir >= 40 => ['D', 1.00],
                                default => ['E', 0.00],
                            };

                            DB::table('nilais')->insert([
                                'nim' => $m->nim,
                                'kode_mk' => $kode,
                                'krs_detail_id' => $detailId,
                                'nilai_tugas' => $tugas,
                                'nilai_uts' => $uts,
                                'nilai_uas' => $uas,
                                'nilai_akhir' => $akhir,
                                'nilai_huruf' => $huruf,
                                'bobot' => $bobot,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                    }
                }
            }
        });

        $this->command->info(
            'Jadwal, KRS, detail KRS, dan nilai berhasil diperiksa dan ditambahkan.'
        );
    }
}
