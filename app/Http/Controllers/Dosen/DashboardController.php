<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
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

        $academicTerm = 'Semester Ganjil 2026/2027';

        // Jadwal mengajar dosen.
        $schedules = DB::table('jadwals')
            ->join('mata_kuliahs', 'jadwals.kode_mk', '=', 'mata_kuliahs.kode_mk')
            ->join('kelas', 'jadwals.kelas_id', '=', 'kelas.id')
            ->where('jadwals.nidn', $lecturer->nidn)
            ->where('jadwals.tahun_ajaran', '2026/2027')
            ->select(
                'jadwals.kode_mk',
                'mata_kuliahs.nama_mk as mata_kuliah',
                'mata_kuliahs.sks',
                'kelas.nama_kelas as kelas',
                'jadwals.hari',
                'jadwals.jam_mulai',
                'jadwals.jam_selesai',
                'jadwals.ruangan'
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
                'mata_kuliah' => $schedule->mata_kuliah,
                'sks' => $schedule->sks,
                'kelas' => $schedule->kelas,
                'hari' => $schedule->hari,
                'jam_mulai' => substr($schedule->jam_mulai, 0, 5),
                'jam_selesai' => substr($schedule->jam_selesai, 0, 5),
                'ruangan' => $schedule->ruangan,
                'status' => 'Terjadwal',
                'tone' => 'blue',
            ])
            ->all();

        // Mahasiswa bimbingan.
        $adviseeCount = DB::table('mahasiswas')
            ->where('dosen_wali_nidn', $lecturer->nidn)
            ->count();

        // KRS mahasiswa bimbingan yang masih menunggu.
        $pendingKrs = DB::table('krs')
            ->join('mahasiswas', 'krs.nim', '=', 'mahasiswas.nim')
            ->where('mahasiswas.dosen_wali_nidn', $lecturer->nidn)
            ->where('krs.status', 'menunggu')
            ->select(
                'krs.id',
                'krs.nim',
                'mahasiswas.nama',
                'krs.semester',
                'krs.total_sks'
            )
            ->limit(5)
            ->get()
            ->map(fn ($krs) => [
                'nim' => $krs->nim,
                'nama' => $krs->nama,
                'semester' => $krs->semester,
                'total_sks' => $krs->total_sks,
                'status' => 'Menunggu',
                'tone' => 'amber',
            ])
            ->all();

        $stats = [
            [
                'label' => 'Mata Kuliah Diampu',
                'value' => collect($schedules)->pluck('kode_mk')->unique()->count(),
                'description' => 'Mata kuliah semester berjalan',
                'tone' => 'blue',
                'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'label' => 'Jadwal Mengajar',
                'value' => count($schedules),
                'description' => 'Total sesi mengajar',
                'tone' => 'slate',
                'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            ],
            [
                'label' => 'Mahasiswa Bimbingan',
                'value' => $adviseeCount,
                'description' => 'Mahasiswa perwalian',
                'tone' => 'emerald',
                'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'label' => 'KRS Menunggu',
                'value' => count($pendingKrs),
                'description' => 'Perlu verifikasi dosen wali',
                'tone' => 'amber',
                'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
        ];

        return view('dosen.dashboard', [
            'academicTerm' => $academicTerm,
            'lecturer' => [
                'nidn' => $lecturer->nidn,
                'nama' => $lecturer->nama,
                'jabatan' => $lecturer->jabatan,
                'program_studi' => $lecturer->program_studi,
            ],
            'stats' => $stats,
            'schedules' => $schedules,
            'pendingKrs' => $pendingKrs,
        ]);
    }
}
