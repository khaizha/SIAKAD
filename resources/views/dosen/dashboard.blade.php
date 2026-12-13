
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden w-64 bg-slate-900 p-6 text-white md:block">
            <h1 class="text-2xl font-bold">SIAKAD</h1>
            <p class="mt-1 text-sm text-slate-400">Panel Dosen</p>

            <nav class="mt-10 space-y-2">
                <a href="/dosen/dashboard"
                   class="block rounded-lg bg-blue-600 px-4 py-3 font-medium">
                    Dashboard
                </a>
                <a href="#" class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                    Jadwal Mengajar
                </a>
                <a href="#" class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                    Mata Kuliah
                </a>
                <a href="#" class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                    Mahasiswa
                </a>
                <a href="#" class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                    Persetujuan KRS
                </a>
                <a href="#" class="block rounded-lg px-4 py-3 hover:bg-slate-800">
                    Input Nilai
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold">Dashboard Dosen</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Selamat datang di Sistem Informasi Akademik.
                    </p>
                </div>

                <div class="rounded-lg bg-white px-4 py-2 shadow-sm">
                    <p class="text-sm font-semibold">Dosen</p>
                    <p class="text-xs text-slate-500">Panel Akademik</p>
                </div>
            </header>

            <!-- Statistik sementara -->
            <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Mata Kuliah</p>
                    <h3 class="mt-2 text-3xl font-bold">4</h3>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Jadwal Mengajar</p>
                    <h3 class="mt-2 text-3xl font-bold">8</h3>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Mahasiswa Bimbingan</p>
                    <h3 class="mt-2 text-3xl font-bold">12</h3>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">KRS Menunggu</p>
                    <h3 class="mt-2 text-3xl font-bold text-amber-500">3</h3>
                </div>
            </section>

            <!-- Jadwal -->
            <section class="mt-8 rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-lg font-bold">Jadwal Mengajar</h3>
                    <p class="text-sm text-slate-500">
                        Ringkasan jadwal perkuliahan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-slate-50 text-slate-500">
                            <tr>
                                <th class="p-3">Mata Kuliah</th>
                                <th class="p-3">Kelas</th>
                                <th class="p-3">Hari</th>
                                <th class="p-3">Waktu</th>
                                <th class="p-3">Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="p-3 font-medium">Pemrograman Web</td>
                                <td class="p-3">IF-25A</td>
                                <td class="p-3">Senin</td>
                                <td class="p-3">08.00 - 10.30</td>
                                <td class="p-3">R.101</td>
                            </tr>
                            <tr class="border-b">
                                <td class="p-3 font-medium">Basis Data</td>
                                <td class="p-3">IF-25B</td>
                                <td class="p-3">Rabu</td>
                                <td class="p-3">13.00 - 15.30</td>
                                <td class="p-3">R.102</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-medium">Rekayasa Perangkat Lunak</td>
                                <td class="p-3">IF-25A</td>
                                <td class="p-3">Jumat</td>
                                <td class="p-3">09.00 - 11.30</td>
                                <td class="p-3">R.103</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="mt-6 text-xs text-slate-400">
                SIAKAD - Sistem Informasi Akademik
            </p>
        </main>
    </div>

</body>
</html>
