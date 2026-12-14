<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dosen\Concerns\InteractsWithDosen;
use App\Models\Krs;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use InteractsWithDosen;

    public function index(Request $request)
    {
        $dosen = $this->currentDosen($request);
        $tahunAjaran = $this->tahunAjaranAktif($dosen);
        $jadwals = $this->jadwalDosen($dosen, $tahunAjaran);

        $hariIni = $this->namaHari(now());
        $jadwalHariIni = $jadwals->where('hari', $hariIni)->values();

        // Satu entri per mata kuliah (satu MK bisa punya beberapa jadwal/kelas).
        $mataKuliahDiampu = $jadwals->groupBy('kode_mk');

        $stat = [
            'mata_kuliah' => $mataKuliahDiampu->count(),
            'kelas'       => $jadwals->pluck('kelas_id')->unique()->count(),
            'pertemuan'   => $jadwals->count(),
        ];

        // KRS mahasiswa bimbingan yang menunggu verifikasi (dipakai di Langkah 2).
        $krsMenunggu = $dosen->is_wali
            ? Krs::where('status', 'menunggu')
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_wali_nidn', $dosen->nidn))
                ->count()
            : 0;

        return view('dosen.dashboard', compact(
            'dosen', 'tahunAjaran', 'hariIni', 'jadwalHariIni', 'mataKuliahDiampu', 'stat', 'krsMenunggu'
        ));
    }
}
