<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MataKuliahController extends Controller
{
    public function index(Request $request): View
    {
        $lecturer = $this->authenticatedLecturer($request);

        return view('dosen.mata-kuliah.index', [
            'academicTerm' => 'Mata Kuliah Diampu',
            'courses' => $this->coursesForLecturer($lecturer),
            'lecturer' => $this->lecturerSummary($lecturer),
        ]);
    }

    public function show(Request $request, string $kodeMk): View
    {
        $lecturer = $this->authenticatedLecturer($request);
        $course = $this->coursesForLecturer($lecturer, $kodeMk)->first();

        abort_unless($course !== null, 404);

        return view('dosen.mata-kuliah.show', [
            'academicTerm' => 'Detail Mata Kuliah',
            'course' => $course,
            'lecturer' => $this->lecturerSummary($lecturer),
        ]);
    }

    private function authenticatedLecturer(Request $request): Dosen
    {
        $user = $request->user();

        if (! ($user instanceof User)) {
            abort(401);
        }

        abort_unless($user->role === 'dosen', 403);

        $lecturer = $user->dosen;

        if (! ($lecturer instanceof Dosen)) {
            abort(403, 'Akun ini belum memiliki data dosen.');
        }

        return $lecturer;
    }

    /**
     * @return array{nama: string, nidn: string, program_studi: string}
     */
    private function lecturerSummary(Dosen $lecturer): array
    {
        return [
            'nama' => $lecturer->nama,
            'nidn' => $lecturer->nidn,
            'program_studi' => $lecturer->program_studi,
        ];
    }

    /**
     * @return Collection<int, array{
     *     kode_mk: string,
     *     nama_mk: string,
     *     sks: int|string,
     *     semester: int|string,
     *     jumlah_kelas: int,
     *     kelas: list<array{
     *         kode_kelas: string,
     *         nama_kelas: string,
     *         jadwals: list<array{
     *             tahun_ajaran: string,
     *             hari: string,
     *             jam_mulai: string,
     *             jam_selesai: string,
     *             ruangan: string
     *         }>
     *     }>
     * }>
     */
    private function coursesForLecturer(Dosen $lecturer, ?string $courseCode = null): Collection
    {
        $scheduleRows = DB::table('jadwals')
            ->join('mata_kuliahs', 'jadwals.kode_mk', '=', 'mata_kuliahs.kode_mk')
            ->join('kelas', 'jadwals.kelas_id', '=', 'kelas.id')
            ->where('jadwals.nidn', $lecturer->nidn)
            ->when(
                $courseCode !== null,
                fn ($query) => $query->where('jadwals.kode_mk', $courseCode)
            )
            ->select(
                'jadwals.kode_mk',
                'mata_kuliahs.nama_mk',
                'mata_kuliahs.sks',
                'mata_kuliahs.semester',
                'jadwals.kelas_id',
                'kelas.kode_kelas',
                'kelas.nama_kelas',
                'jadwals.hari',
                'jadwals.jam_mulai',
                'jadwals.jam_selesai',
                'jadwals.ruangan',
                'jadwals.tahun_ajaran'
            )
            ->orderBy('mata_kuliahs.semester')
            ->orderBy('mata_kuliahs.kode_mk')
            ->orderBy('kelas.kode_kelas')
            ->orderBy('jadwals.tahun_ajaran')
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
            ->get();

        return $scheduleRows
            ->groupBy('kode_mk')
            ->map(function (Collection $courseRows): array {
                $course = $courseRows->first();
                $classes = $courseRows
                    ->groupBy('kelas_id')
                    ->map(function (Collection $classRows): array {
                        $class = $classRows->first();

                        return [
                            'kode_kelas' => $class->kode_kelas,
                            'nama_kelas' => $class->nama_kelas,
                            'jadwals' => $classRows
                                ->map(fn ($schedule) => [
                                    'tahun_ajaran' => $schedule->tahun_ajaran,
                                    'hari' => $schedule->hari,
                                    'jam_mulai' => substr($schedule->jam_mulai, 0, 5),
                                    'jam_selesai' => substr($schedule->jam_selesai, 0, 5),
                                    'ruangan' => $schedule->ruangan,
                                ])
                                ->values()
                                ->all(),
                        ];
                    })
                    ->values()
                    ->all();

                return [
                    'kode_mk' => $course->kode_mk,
                    'nama_mk' => $course->nama_mk,
                    'sks' => $course->sks,
                    'semester' => $course->semester,
                    'jumlah_kelas' => count($classes),
                    'kelas' => $classes,
                ];
            })
            ->values();
    }
}
