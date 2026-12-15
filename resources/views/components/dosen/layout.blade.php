@props([
    'title' => 'Dashboard Dosen',
    'subtitle' => 'Ringkasan aktivitas pengajaran dan perwalian akademik.',
    'lecturer' => [
        'nama' => 'Dr. Ahmad Fauzi, M.Kom.',
        'nidn' => '0412088901',
        'program_studi' => 'Teknik Informatika',
    ],
    'academicTerm' => 'Semester Ganjil 2026/2027',
])

@php
    $navigationItems = [
        [
            'label' => 'Dashboard',
            'href' => route('dosen.dashboard'),
            'active' => request()->routeIs('dosen.dashboard'),
            'available' => true,
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'label' => 'Jadwal Mengajar',
            'href' => route('dosen.jadwal.index'),
            'active' => request()->routeIs('dosen.jadwal.*'),
            'available' => true,
            'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        ],
        [
            'label' => 'Mata Kuliah',
            'href' => route('dosen.mata-kuliah.index'),
            'active' => request()->routeIs('dosen.mata-kuliah.*'),
            'available' => true,
            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'label' => 'Mahasiswa per Kelas',
            'href' => route('dosen.mahasiswa.index'),
            'active' => request()->routeIs('dosen.mahasiswa.*'),
            'available' => true,
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'Mahasiswa Bimbingan',
            'href' => route('dosen.mahasiswa-bimbingan.index'),
            'active' => request()->routeIs('dosen.mahasiswa-bimbingan.*'),
            'available' => true,
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'Persetujuan KRS',
            'href' => '#antrean-krs',
            'active' => false,
            'available' => false,
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label' => 'Input Nilai',
            'href' => '#',
            'active' => false,
            'available' => false,
            'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        ],
    ];

    $lecturerName = $lecturer['nama'] ?? 'Dosen Pengampu';
    $lecturerNidn = $lecturer['nidn'] ?? '-';
    $lecturerProdi = $lecturer['program_studi'] ?? 'Panel Akademik';
    $initials = collect(explode(' ', preg_replace('/[^A-Za-z\s]/', '', $lecturerName)))
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - SIAKAD</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div
            data-dosen-sidebar-backdrop
            class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-xs md:hidden"
            aria-hidden="true"
        ></div>

        <!-- Sidebar -->
        <aside
            id="dosen-sidebar"
            data-dosen-sidebar
            class="fixed inset-y-0 left-0 z-40 flex w-68 -translate-x-full flex-col border-r border-slate-800 bg-slate-900 text-white transition-transform duration-200 ease-out md:static md:translate-x-0"
        >
            <div class="flex items-center justify-between border-b border-slate-800 px-6 py-5">
                <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white shadow-xs">
                        SK
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-white">SIAKAD</span>
                        <span class="block text-xs text-slate-400">Panel Dosen</span>
                    </div>
                </a>

                <button
                    type="button"
                    data-dosen-sidebar-close
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white md:hidden"
                    aria-label="Tutup navigasi"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-6" aria-label="Navigasi Dosen">
                <p class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    Menu Utama
                </p>

                @foreach ($navigationItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @class([
                            'group flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                            'bg-blue-600 text-white shadow-xs' => $item['active'],
                            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! $item['active'] && $item['available'],
                            'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' => ! $item['active'] && ! $item['available'],
                        ])
                        @if ($item['active']) aria-current="page" @endif
                    >
                        <span class="flex items-center gap-3">
                            <svg
                                @class([
                                    'h-5 w-5 shrink-0',
                                    'text-white' => $item['active'],
                                    'text-slate-400 group-hover:text-slate-200' => ! $item['active'],
                                ])
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </span>

                        @if (! $item['available'])
                            <span class="rounded-md bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">
                                Segera
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-800 p-4">
                <div class="rounded-xl bg-slate-800/70 p-3.5">
                    <p class="text-xs font-semibold text-slate-200">{{ $lecturerProdi }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">NIDN: {{ $lecturerNidn }}</p>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur-xs">
                <div class="flex flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            data-dosen-sidebar-open
                            aria-controls="dosen-sidebar"
                            aria-expanded="false"
                            aria-label="Buka navigasi"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-2 text-slate-600 shadow-2xs hover:bg-slate-50 hover:text-slate-900 md:hidden"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div>
                            <h1 class="text-lg font-bold tracking-tight text-slate-900 sm:text-xl">
                                {{ $title }}
                            </h1>
                            <p class="text-xs text-slate-500 sm:text-sm">
                                {{ $subtitle }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 sm:inline-flex">
                            {{ $academicTerm }}
                        </span>

                        <div class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-1.5">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-semibold text-white">
                                {{ $initials !== '' ? $initials : 'DS' }}
                            </div>
                            <div class="hidden text-left sm:block">
                                <p class="text-xs font-semibold text-slate-900">{{ $lecturerName }}</p>
                                <p class="text-[11px] text-slate-500">NIDN {{ $lecturerNidn }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span>SIAKAD &mdash; Sistem Informasi Akademik</span>
                    <span>Modul Dosen</span>
                </div>
            </footer>
        </div>
    </div>

</body>
</html>
