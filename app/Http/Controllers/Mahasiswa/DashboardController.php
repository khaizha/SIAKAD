<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $mahasiswa = auth()->user()?->mahasiswa;

        abort_if($mahasiswa === null, 403, 'Data mahasiswa tidak ditemukan.');

        return view('mahasiswa.dashboard', [
            'mahasiswa' => $mahasiswa,
            'ringkasan' => $mahasiswa->ringkasanAkademik(),
        ]);
    }
}
