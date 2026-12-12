<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">

<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-900 px-6 py-8 text-white">
        <h1 class="mb-10 text-2xl font-bold">SIAKAD</h1>

        <nav class="space-y-3">
            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-lg px-4 py-3 hover:bg-slate-700">
                Dashboard
            </a>

            <a href="{{ route('admin.mahasiswa.index') }}"
               class="block rounded-lg px-4 py-3 hover:bg-slate-700">
                Data Mahasiswa
            </a>

            <a href="{{ route('admin.dosen.index') }}"
               class="block rounded-lg bg-blue-600 px-4 py-3 font-semibold">
                Data Dosen
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <header class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Data Dosen</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola informasi dosen SIAKAD
                </p>
            </div>

            <a href="{{ route('admin.dosen.create') }}"
               class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                + Tambah Dosen
            </a>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">NIDN</th>
                            <th class="px-6 py-4">Nama Dosen</th>
                            <th class="px-6 py-4">Program Studi</th>
                            <th class="px-6 py-4">Jabatan</th>
                            <th class="px-6 py-4">Dosen Wali</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($dosens as $dosen)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    {{ $dosens->firstItem() + $loop->index }}
                                </td>
                                <td class="px-6 py-4 font-medium">
                                    {{ $dosen->nidn }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold">
                                        {{ $dosen->nama }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $dosen->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $dosen->program_studi }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $dosen->jabatan }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($dosen->is_wali)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Ya
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.dosen.edit', $dosen->nidn) }}"
                                           class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.dosen.destroy', $dosen->nidn) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')">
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
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada data dosen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $dosens->links() }}
            </div>
        </div>
    </main>
</div>

</body>
</html>
