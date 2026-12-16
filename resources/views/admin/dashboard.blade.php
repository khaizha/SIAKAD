<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen lg:flex">

        {{-- Sidebar bersama --}}
        @include('admin.partials.sidebar', ['active' => 'dashboard'])

        {{-- Main Content --}}
        <main class="min-w-0 flex-1 lg:ml-64">

            {{-- Header --}}
            <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <div>
                    <p class="text-sm text-slate-500">Sistem Informasi Akademik</p>
                    <h2 class="mt-1 text-2xl font-bold text-slate-800">
                        Dashboard Admin
                    </h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-slate-500">Admin Sistem</p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <div class="space-y-8 p-6 lg:p-8">

                {{-- Welcome --}}
                <section class="rounded-2xl bg-gradient-to-r from-blue-700 to-indigo-600 p-6 text-white shadow-sm sm:p-8">
                    <p class="text-sm font-medium text-blue-100">
                        Selamat Datang
                    </p>
                    <h3 class="mt-2 text-2xl font-bold sm:text-3xl">
                        Panel Administrasi SIAKAD
                    </h3>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-blue-100">
                        Kelola data akademik kampus dengan mudah melalui satu halaman administrasi.
                        Pantau informasi mahasiswa, dosen, mata kuliah, dan kelas.
                    </p>
                </section>

                {{-- Statistics --}}
                <section>
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-slate-800">Ringkasan Akademik</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Gambaran umum data akademik saat ini.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($stats as $stat)
                            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-slate-500">
                                        {{ $stat['label'] }}
                                    </p>

                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-lg text-blue-600">
                                        @if ($stat['icon'] === 'users')
                                            ♙
                                        @elseif ($stat['icon'] === 'user-check')
                                            ✓
                                        @elseif ($stat['icon'] === 'book-open')
                                            ▤
                                        @else
                                            ▦
                                        @endif
                                    </div>
                                </div>

                                <p class="mt-4 text-3xl font-bold text-slate-800">
                                    {{ $stat['value'] }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $stat['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Academic Information --}}
                <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-lg font-bold text-slate-800">
                            Informasi Akademik Terbaru
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi dan pengingat untuk administrator.
                        </p>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($activities as $activity)
                            <div class="flex flex-col gap-3 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h4 class="font-semibold text-slate-800">
                                        {{ $activity['title'] }}
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $activity['description'] }}
                                    </p>

                                    <p class="mt-2 text-xs text-slate-400">
                                        {{ $activity['date'] }}
                                    </p>
                                </div>

                                <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                    {{ $activity['status'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Footer --}}
                <footer class="pb-2 text-center text-xs text-slate-400">
                    &copy; 2026 SIAKAD - Sistem Informasi Akademik
                </footer>

            </div>
        </main>
    </div>

</body>
</html>
