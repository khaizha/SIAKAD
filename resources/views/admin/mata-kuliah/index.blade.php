<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">

        <aside class="w-64 bg-slate-900 text-white p-6 hidden md:block">
            <h1 class="text-2xl font-bold mb-10">SIAKAD</h1>

            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Dashboard
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Data Mahasiswa
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Data Dosen
                </a>

                <a href="{{ route('admin.mata-kuliah.index') }}"
                   class="block px-4 py-3 rounded-lg bg-blue-600">
                    Data Mata Kuliah
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">
                            Data Mata Kuliah
                        </h2>
                        <p class="text-gray-500 mt-2">
                            Kelola informasi mata kuliah SIAKAD
                        </p>
                    </div>

                    <a href="{{ route('admin.mata-kuliah.create') }}"
                       class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                        + Tambah Mata Kuliah
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">No</th>
                                    <th class="px-6 py-4">Kode MK</th>
                                    <th class="px-6 py-4">Nama Mata Kuliah</th>
                                    <th class="px-6 py-4">SKS</th>
                                    <th class="px-6 py-4">Semester</th>
                                    <th class="px-6 py-4">Program Studi</th>
                                    <th class="px-6 py-4">Kategori</th>
                                    <th class="px-6 py-4">Kurikulum</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @forelse ($mataKuliahs as $index => $mataKuliah)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            {{ $mataKuliahs->firstItem() + $index }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-gray-800">
                                            {{ $mataKuliah->kode_mk }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-700">
                                            {{ $mataKuliah->nama_mk }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mataKuliah->sks }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mataKuliah->semester }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mataKuliah->program_studi }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                                {{ $mataKuliah->kategori === 'Wajib'
                                                    ? 'bg-blue-100 text-blue-700'
                                                    : 'bg-purple-100 text-purple-700' }}">
                                                {{ $mataKuliah->kategori }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $mataKuliah->kurikulum?->nama_kurikulum ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('admin.mata-kuliah.edit', $mataKuliah->kode_mk) }}"
                                                   class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-lg">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.mata-kuliah.destroy', $mataKuliah->kode_mk) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                            Belum ada data mata kuliah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($mataKuliahs->hasPages())
                        <div class="p-5 border-t border-gray-100">
                            {{ $mataKuliahs->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
</body>
</html>
