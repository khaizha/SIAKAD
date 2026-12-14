<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dosen\Concerns\InteractsWithDosen;
use Illuminate\Http\Request;

class JadwalMengajarController extends Controller
{
    use InteractsWithDosen;

    public function index(Request $request)
    {
        $dosen = $this->currentDosen($request);
        $tahunAjaran = $this->tahunAjaranAktif($dosen);

        // Sudah terurut Senin -> Sabtu, jadi groupBy mempertahankan urutan hari.
        $jadwalPerHari = $this->jadwalDosen($dosen, $tahunAjaran)->groupBy('hari');
        $hariIni = $this->namaHari(now());

        return view('dosen.jadwal', compact('dosen', 'tahunAjaran', 'jadwalPerHari', 'hariIni'));
    }
}
