<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen lg:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-slate-900 text-white lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col">
            <div class="flex items-center gap-3 border-b border-slate-700 px-6 py-6">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">
                    S
                </div>
                <div>
                    <h1 class="text-xl font-bold">SIAKAD</h1>
                    <p class="text-xs text-slate-400">Sistem Informasi Akademik</p>
                </div>
            </div>

            <div class="px-5 py-5">
                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Menu Utama
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.mahasiswa.index') }}"
                       class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white">
                        Data Mahasiswa
                    </a>

                    <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                        Data Dosen
                    </a>

                    <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                        Mata Kuliah
                    </a>

                    <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                        Kurikulum
                    </a>

                    <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                        Data Kelas
                    </a>

                    <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                        Akun Pengguna
                    </a>
                </nav>
            </div>

            <div class="mt-auto hidden border-t border-slate-700 p-5 lg:block">
                <p class="text-xs text-slate-500">SIAKAD Admin Panel</p>
                <p class="mt-1 text-xs text-slate-400">Versi Pengembangan</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="min-w-0 flex-1 lg:ml-64">

            <!-- Header -->
            <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <div>
                    <p class="text-sm text-slate-500">Sistem Informasi Akademik</p>
                    <h2 class="mt-1 text-2xl font-bold text-slate-800">
                        Data Mahasiswa
                    </h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-semibold">Administrator</p>
                        <p class="text-xs text-slate-500">Admin Sistem</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                        A
                    </div>
                </div>
            </header>

            <div class="space-y-6 p-6 lg:p-8">

                <!-- Page Information -->
                <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-xl font-bold">Daftar Mahasiswa</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi seluruh mahasiswa yang terdaftar dalam sistem akademik.
                        </p>
                    </div>

                    <a href="{{ route('admin.mahasiswa.create') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        + Tambah Mahasiswa
                    </a>
                </section>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Student Table -->
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-800">Data Mahasiswa</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Total {{ $mahasiswas->total() }} mahasiswa
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-6 py-4">No</th>
                                    <th class="px-6 py-4">NIM</th>
                                    <th class="px-6 py-4">Nama</th>
                                    <th class="px-6 py-4">Program Studi</th>
                                    <th class="px-6 py-4">Angkatan</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @forelse ($mahasiswas as $mahasiswa)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            {{ $mahasiswas->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4 font-medium">
                                            {{ $mahasiswa->nim }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mahasiswa->nama }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mahasiswa->program_studi }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mahasiswa->angkatan }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                                {{ $mahasiswa->status_akademik }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-center">
    <div class="flex items-center justify-center gap-2">
        <a href="{{ route('admin.mahasiswa.edit', $mahasiswa->nim) }}"
           class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
            Edit
        </a>

        <form action="{{ route('admin.mahasiswa.destroy', $mahasiswa->nim) }}"
              method="POST"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini? Data akademik terkait juga akan terhapus.')">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-700">
                Hapus
            </button>
        </form>
    </div>
</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center">
                                            <p class="font-medium text-slate-600">
                                                Belum ada data mahasiswa
                                            </p>
                                            <p class="mt-1 text-sm text-slate-400">
                                                Data mahasiswa akan muncul di sini setelah ditambahkan.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="border-t border-slate-200 px-6 py-4">
                        {{ $mahasiswas->links() }}
                    </div>
                </section>

                <footer class="pb-2 text-center text-xs text-slate-400">
                    &copy; 2026 SIAKAD - Sistem Informasi Akademik
                </footer>

            </div>
        </main>
    </div>

</body>
</html>
