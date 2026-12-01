<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Total Mahasiswa',
                    'value' => '1.250',
                    'description' => 'Mahasiswa terdaftar',
                    'icon' => 'users',
                ],
                [
                    'label' => 'Total Dosen',
                    'value' => '85',
                    'description' => 'Dosen aktif',
                    'icon' => 'user-check',
                ],
                [
                    'label' => 'Mata Kuliah',
                    'value' => '64',
                    'description' => 'Mata kuliah tersedia',
                    'icon' => 'book-open',
                ],
                [
                    'label' => 'Total Kelas',
                    'value' => '32',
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
