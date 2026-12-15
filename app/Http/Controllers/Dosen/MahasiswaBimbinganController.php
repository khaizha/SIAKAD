<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MahasiswaBimbinganController extends Controller
{
    public function index(Request $request): View
    {
        $lecturer = $this->authenticatedLecturer($request);
        $searchTerm = $this->searchTerm($request);

        $studentQuery = DB::table('mahasiswas')
            ->where('dosen_wali_nidn', $lecturer->nidn)
            ->select(
                'nim',
                'nama',
                'program_studi',
                'angkatan',
                'semester_aktif',
                'status_akademik'
            );

        if ($searchTerm !== '') {
            $searchPattern = "%{$searchTerm}%";

            $studentQuery->where(function (Builder $query) use ($searchPattern): void {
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

        return view('dosen.mahasiswa-bimbingan.index', [
            'academicTerm' => 'Mahasiswa Bimbingan',
            'lecturer' => $this->lecturerSummary($lecturer),
            'searchTerm' => $searchTerm,
            'students' => $students,
        ]);
    }

    public function show(Request $request, string $nim): View
    {
        $lecturer = $this->authenticatedLecturer($request);

        $student = DB::table('mahasiswas')
            ->where('dosen_wali_nidn', $lecturer->nidn)
            ->where('nim', $nim)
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

        $krsRecords = DB::table('krs')
            ->where('nim', $student->nim)
            ->select('semester', 'tahun_ajaran', 'total_sks', 'status')
            ->orderByDesc('tahun_ajaran')
            ->orderByDesc('semester')
            ->orderByDesc('id')
            ->get();

        return view('dosen.mahasiswa-bimbingan.show', [
            'academicTerm' => 'Mahasiswa Bimbingan',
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

    private function searchTerm(Request $request): string
    {
        $searchTerm = $request->query('search', '');

        if (! is_string($searchTerm)) {
            abort(404);
        }

        return trim($searchTerm);
    }
}
