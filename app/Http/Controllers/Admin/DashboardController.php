<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\Nilai;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Total Mahasiswa',
                    'value' => number_format(Mahasiswa::count(), 0, ',', '.'),
                    'description' => 'Mahasiswa terdaftar',
                    'icon' => 'users',
                ],
                [
                    'label' => 'Total Dosen',
                    'value' => number_format(Dosen::count(), 0, ',', '.'),
                    'description' => 'Dosen terdaftar',
                    'icon' => 'user-check',
                ],
                [
                    'label' => 'Mata Kuliah',
                    'value' => number_format(MataKuliah::count(), 0, ',', '.'),
                    'description' => 'Mata kuliah tersedia',
                    'icon' => 'book-open',
                ],
                [
                    'label' => 'Total Kelas',
                    'value' => number_format(Kelas::count(), 0, ',', '.'),
                    'description' => 'Kelas tersedia',
                    'icon' => 'graduation-cap',
                ],
            ],

            'activities' => [
                [
                    'title' => 'Total Jadwal Kuliah',
                    'description' => Jadwal::count() . ' jadwal telah terdaftar.',
                    'date' => 'Data terbaru',
                    'status' => 'Akademik',
                ],
                [
                    'title' => 'Pengajuan KRS',
                    'description' => Krs::count() . ' data KRS telah tercatat.',
                    'date' => 'Data terbaru',
                    'status' => 'Akademik',
                ],
                [
                    'title' => 'Data Nilai',
                    'description' => Nilai::count() . ' data nilai telah tercatat.',
                    'date' => 'Data terbaru',
                    'status' => 'Akademik',
                ],
            ],
        ]);
    }
}
