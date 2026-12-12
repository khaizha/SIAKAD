<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="min-h-screen lg:flex">

    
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
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>♙</span> Data Mahasiswa
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>♧</span> Data Dosen
                </a>

                <a href="{{ route('admin.mata-kuliah.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>▤</span> Mata Kuliah
                </a>

                <a href="{{ route('admin.kurikulum.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>▣</span> Kurikulum
                </a>

                <a href="{{ route('admin.kelas.index') }}"
                class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white">
                    <span>▦</span> Data Kelas
                </a>

                <a href="{{ route('admin.akun.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>⚙</span> Akun Pengguna
                </a>
            </nav>
        </div>

        <div class="mt-auto hidden border-t border-slate-700 p-5 lg:block">
            <p class="text-xs text-slate-500">SIAKAD Admin Panel</p>
            <p class="mt-1 text-xs text-slate-400">Versi Pengembangan</p>
        </div>
    </aside>

    <main class="min-w-0 flex-1 lg:ml-64">
        <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <div>
                <p class="text-sm text-slate-500">Sistem Informasi Akademik</p>
                <h2 class="mt-1 text-2xl font-bold">Data Kelas</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold">Administrator</p>
                    <p class="text-xs text-slate-500">Admin Sistem</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">A</div>
            </div>
        </header>

        <div class="space-y-6 p-6 lg:p-8">
            <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-xl font-bold">Daftar Kelas</h3>
                    <p class="mt-1 text-sm text-slate-500">Informasi kelas yang terdaftar dalam sistem akademik.</p>
                </div>
                <a href="{{ route('admin.kelas.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    + Tambah Kelas
                </a>
            </section>

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold">Data Kelas</h3>
                        <p class="mt-1 text-sm text-slate-500">Total {{ $kelass->total() }} kelas</p>
                    </div>

                    <form action="{{ route('admin.kelas.index') }}" method="GET" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari kelas..."
                               class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none">
                        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            Cari
                        </button>
                        <a href="{{ route('admin.kelas.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">
                            Reset
                        </a>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Kode Kelas</th>
                                <th class="px-6 py-4">Nama Kelas</th>
                                <th class="px-6 py-4">Program Studi</th>
                                <th class="px-6 py-4">Angkatan</th>
                                <th class="px-6 py-4">Kapasitas</th>
                                <th class="px-6 py-4">Mahasiswa</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($kelass as $kelas)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">{{ $kelass->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $kelas->kode_kelas }}</td>
                                    <td class="px-6 py-4">{{ $kelas->nama_kelas }}</td>
                                    <td class="px-6 py-4">{{ $kelas->program_studi }}</td>
                                    <td class="px-6 py-4">{{ $kelas->angkatan }}</td>
                                    <td class="px-6 py-4">{{ $kelas->kapasitas }}</td>
                                    <td class="px-6 py-4">
                                        {{ $kelas->mahasiswas_count }} / {{ $kelas->kapasitas }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.kelas.edit', $kelas) }}"
                                               class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.kelas.destroy', $kelas) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $kelass->links() }}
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
