<?php

namespace App\Http\Controllers\Dosen\Concerns;

use App\Models\Dosen;
use App\Models\Jadwal;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Helper bersama untuk semua controller Modul Dosen.
 * Langkah 2-4 (perwalian, input nilai, KHS) tinggal `use` trait ini juga.
 */
trait InteractsWithDosen
{
    /** Ambil data dosen milik user yang sedang login. */
    protected function currentDosen(Request $request): Dosen
    {
        return Dosen::where('user_id', $request->user()->id)->first()
            ?? abort(403, 'Akun ini belum terhubung ke data dosen.');
    }

    /** Tahun ajaran terbaru yang punya jadwal untuk dosen ini. */
    protected function tahunAjaranAktif(Dosen $dosen): ?string
    {
        return Jadwal::where('nidn', $dosen->nidn)->max('tahun_ajaran');
    }

    /**
     * Jadwal mengajar dosen, terurut Senin -> Sabtu lalu jam mulai.
     * Tiap jadwal membawa `jumlah_peserta` = mahasiswa dengan KRS berstatus disetujui.
     */
    protected function jadwalDosen(Dosen $dosen, ?string $tahunAjaran): Collection
    {
        $urutan = array_flip(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);

        return Jadwal::with(['mataKuliah', 'kelas'])
            ->withCount(['krsDetails as jumlah_peserta' => function ($q) {
                $q->whereHas('krs', fn ($k) => $k->where('status', 'disetujui'));
            }])
            ->where('nidn', $dosen->nidn)
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->get()
            ->sort(function ($a, $b) use ($urutan) {
                return [$urutan[$a->hari] ?? 99, $a->jam_mulai] <=> [$urutan[$b->hari] ?? 99, $b->jam_mulai];
            })
            ->values();
    }

    /** Nama hari dalam bahasa Indonesia, sesuai nilai enum kolom `jadwals.hari`. */
    protected function namaHari(CarbonInterface $tanggal): string
    {
        return [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'][$tanggal->dayOfWeekIso];
    }
}
