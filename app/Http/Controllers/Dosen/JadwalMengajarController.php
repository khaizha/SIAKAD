<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalMengajarController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! ($user instanceof User)) {
            abort(401);
        }

        abort_unless($user->role === 'dosen', 403);

        $lecturer = $user->dosen;

        abort_unless($lecturer, 403, 'Akun ini belum memiliki data dosen.');

        $academicYears = DB::table('jadwals')
            ->where('nidn', $lecturer->nidn)
            ->distinct()
            ->orderByDesc('tahun_ajaran')
            ->pluck('tahun_ajaran');

        $requestedAcademicYear = $request->query('tahun_ajaran');

        if (
            $requestedAcademicYear !== null
            && $requestedAcademicYear !== ''
            && (
                ! is_string($requestedAcademicYear)
                || ! $academicYears->contains($requestedAcademicYear)
            )
        ) {
            abort(404);
        }

        $selectedAcademicYear = $requestedAcademicYear === ''
            ? null
            : ($requestedAcademicYear ?? $academicYears->first());

        $schedules = DB::table('jadwals')
            ->join('mata_kuliahs', 'jadwals.kode_mk', '=', 'mata_kuliahs.kode_mk')
            ->join('kelas', 'jadwals.kelas_id', '=', 'kelas.id')
            ->where('jadwals.nidn', $lecturer->nidn)
            ->when(
                $selectedAcademicYear !== null,
                fn ($query) => $query->where('jadwals.tahun_ajaran', $selectedAcademicYear)
            )
            ->select(
                'jadwals.kode_mk',
                'mata_kuliahs.nama_mk',
                'mata_kuliahs.sks',
                'kelas.nama_kelas as kelas',
                'jadwals.hari',
                'jadwals.jam_mulai',
                'jadwals.jam_selesai',
                'jadwals.ruangan',
                'jadwals.tahun_ajaran'
            )
            ->orderByRaw("
                CASE jadwals.hari
                    WHEN 'Senin' THEN 1
                    WHEN 'Selasa' THEN 2
                    WHEN 'Rabu' THEN 3
                    WHEN 'Kamis' THEN 4
                    WHEN 'Jumat' THEN 5
                    WHEN 'Sabtu' THEN 6
                    ELSE 7
                END
            ")
            ->orderBy('jadwals.jam_mulai')
            ->get()
            ->map(fn ($schedule) => [
                'kode_mk' => $schedule->kode_mk,
                'nama_mk' => $schedule->nama_mk,
                'sks' => $schedule->sks,
                'kelas' => $schedule->kelas,
                'hari' => $schedule->hari,
                'jam_mulai' => substr($schedule->jam_mulai, 0, 5),
                'jam_selesai' => substr($schedule->jam_selesai, 0, 5),
                'ruangan' => $schedule->ruangan,
                'tahun_ajaran' => $schedule->tahun_ajaran,
            ])
            ->all();

        return view('dosen.jadwal.index', [
            'academicTerm' => $selectedAcademicYear
                ? "Tahun Ajaran {$selectedAcademicYear}"
                : 'Semua Tahun Ajaran',
            'academicYears' => $academicYears,
            'lecturer' => [
                'nama' => $lecturer->nama,
                'nidn' => $lecturer->nidn,
                'program_studi' => $lecturer->program_studi,
            ],
            'schedules' => $schedules,
            'selectedAcademicYear' => $selectedAcademicYear,
        ]);
    }
}
