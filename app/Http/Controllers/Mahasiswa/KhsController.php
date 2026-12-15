<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KhsController extends Controller
{
    public function index(Request $request): View
    {
        return view('mahasiswa.khs', $this->siapkanData($request));
    }

    public function nilai(Request $request): View
    {
        return view('mahasiswa.nilai', $this->siapkanData($request));
    }

    /**
     * @return array<string, mixed>
     */
    private function siapkanData(Request $request): array
    {
        $mahasiswa = $this->mahasiswaAktif();
        $rekap = $mahasiswa->rekapHasilStudi();

        $daftarSemester = collect($rekap['per_semester']);
        $semesterDipilih = $request->integer('semester') ?: null;

        if ($semesterDipilih !== null && $daftarSemester->contains('semester', $semesterDipilih)) {
            $semesterDitampilkan = $daftarSemester->where('semester', $semesterDipilih)->values()->all();
        } else {
            $semesterDipilih = null;
            $semesterDitampilkan = $daftarSemester->all();
        }

        $semesterTerakhir = $daftarSemester->last(fn (array $s): bool => $s['ips'] !== null) ?? $daftarSemester->last();

        return [
            'mahasiswa' => $mahasiswa,
            'rekap' => $rekap,
            'daftarSemester' => $daftarSemester->pluck('semester')->all(),
            'semesterDipilih' => $semesterDipilih,
            'semesterDitampilkan' => $semesterDitampilkan,
            'semesterTerakhir' => $semesterTerakhir,
        ];
    }

    private function mahasiswaAktif(): Mahasiswa
    {
        $mahasiswa = auth()->user()?->mahasiswa()->with(['dosenWali', 'kelas', 'kurikulum'])->first();

        abort_if($mahasiswa === null, 403, 'Data mahasiswa tidak ditemukan.');

        return $mahasiswa;
    }
}
