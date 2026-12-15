<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\KrsDetail;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class JadwalController extends Controller
{
    /** @var list<string> */
    private const HARI_MINGGUAN = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function __invoke(): View
    {
        $mahasiswa = auth()->user()?->mahasiswa()->with(['kelas', 'dosenWali'])->first();

        abort_if($mahasiswa === null, 403, 'Data mahasiswa tidak ditemukan.');

        $krsDisetujui = $mahasiswa->krs()
            ->where('semester', $mahasiswa->semester_aktif)
            ->where('status', 'disetujui')
            ->with([
                'details.mataKuliah',
                'details.jadwal.mataKuliah',
                'details.jadwal.dosen',
                'details.jadwal.kelas',
            ])
            ->latest('id')
            ->first();

        $krsTerbaru = $krsDisetujui ?? $mahasiswa->krs()
            ->where('semester', $mahasiswa->semester_aktif)
            ->latest('id')
            ->first();

        $daftarJadwal = $krsDisetujui
            ? $krsDisetujui->details
                ->map(fn (KrsDetail $detail) => $detail->jadwal)
                ->filter()
                ->sortBy('jam_mulai')
                ->values()
            : collect();

        /** @var Collection<string, Collection<int, Jadwal>> $jadwalPerHari */
        $jadwalPerHari = collect(self::HARI_MINGGUAN)
            ->mapWithKeys(fn (string $hari) => [
                $hari => $daftarJadwal->where('hari', $hari)->values(),
            ]);

        $hariIni = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ][now()->dayOfWeekIso] ?? null;

        $totalSks = $krsDisetujui
            ? (int) $krsDisetujui->details->sum(fn (KrsDetail $detail) => (int) ($detail->mataKuliah?->sks ?? $detail->jadwal?->mataKuliah?->sks ?? 0))
            : 0;

        return view('mahasiswa.jadwal', [
            'mahasiswa' => $mahasiswa,
            'krsDisetujui' => $krsDisetujui,
            'krsTerbaru' => $krsTerbaru,
            'daftarJadwal' => $daftarJadwal,
            'jadwalPerHari' => $jadwalPerHari,
            'hariIni' => $hariIni,
            'totalSks' => $totalSks,
            'jumlahHariAktif' => $jadwalPerHari->filter->isNotEmpty()->count(),
        ]);
    }
}
