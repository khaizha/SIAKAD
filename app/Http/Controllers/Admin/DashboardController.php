<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Kelas;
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
                    'title' => 'Tahun ajaran baru',
                    'description' => 'Persiapan data akademik semester baru.',
                    'date' => '01 Desember 2026',
                    'status' => 'Informasi',
                ],
                [
                    'title' => 'Pembaruan data mahasiswa',
                    'description' => 'Data mahasiswa perlu diperiksa kembali.',
                    'date' => '30 November 2026',
                    'status' => 'Pengingat',
                ],
                [
                    'title' => 'Pengelolaan jadwal kuliah',
                    'description' => 'Pastikan jadwal kuliah sudah diperbarui.',
                    'date' => '28 November 2026',
                    'status' => 'Informasi',
                ],
            ],
        ]);
    }
}
