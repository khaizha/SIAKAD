<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $lecturer = $this->authenticatedLecturer($request);
        $courses = $this->courseOptionsForLecturer($lecturer);
        $selectedCourseCode = $this->resolveCourseCode($request->query('kode_mk'), $courses);
        $classes = $selectedCourseCode === null
            ? collect()
            : $this->classOptionsForCourse($lecturer, $selectedCourseCode);
        $selectedClassId = $this->resolveClassId($request->query('kelas_id'), $classes);
        $searchTerm = $this->searchTerm($request);
        $students = null;

        if ($selectedClassId !== null) {
            $studentQuery = DB::table('mahasiswas')
                ->where('kelas_id', $selectedClassId)
                ->select('nim', 'nama', 'program_studi', 'angkatan', 'status_akademik');

            if ($searchTerm !== '') {
                $searchPattern = "%{$searchTerm}%";

                $studentQuery->where(function ($query) use ($searchPattern): void {
                    $query
                        ->where('nim', 'like', $searchPattern)
                        ->orWhere('nama', 'like', $searchPattern);
                });
            }

            $students = $studentQuery
                ->orderBy('nama')
                ->orderBy('nim')
                ->paginate(15)
                ->withQueryString();
        }

        return view('dosen.mahasiswa.index', [
            'academicTerm' => 'Mahasiswa per Kelas',
            'classes' => $classes,
            'courses' => $courses,
            'lecturer' => $this->lecturerSummary($lecturer),
            'searchTerm' => $searchTerm,
            'selectedClassId' => $selectedClassId,
            'selectedCourseCode' => $selectedCourseCode,
            'students' => $students,
        ]);
    }

    public function show(Request $request, string $nim): View
    {
        $lecturer = $this->authenticatedLecturer($request);
        $courses = $this->courseOptionsForLecturer($lecturer);
        $selectedCourseCode = $this->resolveCourseCode($request->query('kode_mk'), $courses);

        abort_unless($selectedCourseCode !== null, 404);

        $classes = $this->classOptionsForCourse($lecturer, $selectedCourseCode);
        $selectedClassId = $this->resolveClassId($request->query('kelas_id'), $classes);

        abort_unless($selectedClassId !== null, 404);

        $student = DB::table('mahasiswas')
            ->where('nim', $nim)
            ->where('kelas_id', $selectedClassId)
            ->select(
                'nim',
                'nama',
                'program_studi',
                'angkatan',
                'semester_aktif',
                'jatah_sks',
                'status_akademik'
            )
            ->first();

        abort_unless($student, 404);

        $course = $courses->first(
            fn (object $availableCourse): bool => $availableCourse->kode_mk === $selectedCourseCode
        );
        $class = $classes->first(
            fn (object $availableClass): bool => (int) $availableClass->kelas_id === $selectedClassId
        );

        $krsRecords = DB::table('krs')
            ->join('krs_details', 'krs.id', '=', 'krs_details.krs_id')
            ->join('jadwals', 'krs_details.jadwal_id', '=', 'jadwals.id')
            ->where('krs.nim', $student->nim)
            ->where('jadwals.nidn', $lecturer->nidn)
            ->where('jadwals.kode_mk', $selectedCourseCode)
            ->where('jadwals.kelas_id', $selectedClassId)
            ->select('krs.semester', 'krs.tahun_ajaran', 'krs.total_sks', 'krs.status')
            ->distinct()
            ->orderByDesc('krs.tahun_ajaran')
            ->orderByDesc('krs.semester')
            ->get();

        return view('dosen.mahasiswa.show', [
            'academicTerm' => 'Detail Mahasiswa',
            'class' => $class,
            'course' => $course,
            'krsRecords' => $krsRecords,
            'lecturer' => $this->lecturerSummary($lecturer),
            'student' => $student,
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
     * @return Collection<int, object>
     */
    private function courseOptionsForLecturer(Dosen $lecturer): Collection
    {
        return DB::table('jadwals')
            ->join('mata_kuliahs', 'jadwals.kode_mk', '=', 'mata_kuliahs.kode_mk')
            ->where('jadwals.nidn', $lecturer->nidn)
            ->select('mata_kuliahs.kode_mk', 'mata_kuliahs.nama_mk')
            ->distinct()
            ->orderBy('mata_kuliahs.nama_mk')
            ->orderBy('mata_kuliahs.kode_mk')
            ->get();
    }

    /**
     * @return Collection<int, object>
     */
    private function classOptionsForCourse(Dosen $lecturer, string $courseCode): Collection
    {
        return DB::table('jadwals')
            ->join('kelas', 'jadwals.kelas_id', '=', 'kelas.id')
            ->where('jadwals.nidn', $lecturer->nidn)
            ->where('jadwals.kode_mk', $courseCode)
            ->select(
                'kelas.id as kelas_id',
                'kelas.kode_kelas',
                'kelas.nama_kelas'
            )
            ->distinct()
            ->orderBy('kelas.kode_kelas')
            ->get();
    }

    private function resolveCourseCode(mixed $courseCode, Collection $courses): ?string
    {
        if ($courseCode === null || $courseCode === '') {
            return null;
        }

        if (! is_string($courseCode)) {
            abort(404);
        }

        abort_unless(
            $courses->contains(fn (object $course): bool => $course->kode_mk === $courseCode),
            404
        );

        return $courseCode;
    }

    private function resolveClassId(mixed $classId, Collection $classes): ?int
    {
        if ($classId === null || $classId === '') {
            return null;
        }

        if (! is_string($classId) || ! ctype_digit($classId)) {
            abort(404);
        }

        $selectedClassId = (int) $classId;

        abort_unless(
            $classes->contains(
                fn (object $class): bool => (int) $class->kelas_id === $selectedClassId
            ),
            404
        );

        return $selectedClassId;
    }

    private function searchTerm(Request $request): string
    {
        $searchTerm = $request->query('search', '');

        if (! is_string($searchTerm)) {
            abort(404);
        }

        return trim($searchTerm);
    }
}
