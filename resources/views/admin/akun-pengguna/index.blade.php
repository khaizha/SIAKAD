<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Pengguna | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
<div class="min-h-screen flex">
    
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
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <span>▦</span> Data Kelas
                </a>

                <a href="{{ route('admin.akun.index') }}"
                class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white">
                    <span>⚙</span> Akun Pengguna
                </a>
            </nav>
        </div>

        <div class="mt-auto hidden border-t border-slate-700 p-5 lg:block">
            <p class="text-xs text-slate-500">SIAKAD Admin Panel</p>
            <p class="mt-1 text-xs text-slate-400">Versi Pengembangan</p>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-6 lg:ml-64 lg:p-8">
        <header class="flex justify-between items-center mb-8">
            <div>
                <p class="text-sm text-gray-500">Sistem Informasi Akademik</p>
                <h2 class="text-2xl font-bold">Akun Pengguna</h2>
            </div>
            <div class="text-right">
                <p class="font-semibold">Administrator</p>
                <p class="text-sm text-gray-500">Admin Sistem</p>
            </div>
        </header>

        <section class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold">Daftar Akun Pengguna</h3>
                    <p class="text-sm text-gray-500 mt-1">Kelola akun Admin, Dosen, dan Mahasiswa.</p>
                </div>
                <a href="{{ route('admin.akun.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    + Tambah Akun
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.akun.index') }}" method="GET" class="flex gap-2 mb-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari username, nama, email, atau role..."
                       class="border rounded-lg px-4 py-2 flex-1">
                <button class="bg-slate-800 text-white px-5 py-2 rounded-lg">Cari</button>
                <a href="{{ route('admin.akun.index') }}"
                   class="border px-5 py-2 rounded-lg">Reset</a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Username</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Role</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($akuns as $akun)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $akuns->firstItem() + $loop->index }}</td>
                            <td class="p-3 font-semibold">{{ $akun->username }}</td>
                            <td class="p-3">{{ $akun->name }}</td>
                            <td class="p-3">{{ $akun->email }}</td>
                            <td class="p-3">
                                @php
                                    $roleColors = [
                                        'admin' => 'bg-purple-100 text-purple-700',
                                        'dosen' => 'bg-blue-100 text-blue-700',
                                        'mahasiswa' => 'bg-green-100 text-green-700',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $roleColors[$akun->role] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($akun->role) }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.akun.edit', $akun->id) }}"
                                       class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.akun.destroy', $akun->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada data akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $akuns->links() }}
            </div>
        </section>

        <footer class="text-center text-sm text-gray-400 mt-8">
            © 2026 SIAKAD - Sistem Informasi Akademik
        </footer>
    </main>
</div>
</body>
</html>
