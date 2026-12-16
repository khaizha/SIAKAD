<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        @include('admin.partials.sidebar', ['active' => 'kelas'])

        <main class="min-w-0 flex-1 p-6 lg:ml-64 lg:p-8">
            <div class="mx-auto max-w-3xl">
                <div class="mb-6">
                    <a href="{{ route('admin.kelas.index') }}"
                       class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        &larr; Kembali ke Data Kelas
                    </a>
                    <h2 class="mt-3 text-2xl font-bold">Tambah Kelas</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Masukkan informasi kelas baru.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kelas.store') }}" method="POST"
                      class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:p-8">
                    @csrf

                    <div>
                        <h3 class="mb-5 border-b border-slate-200 pb-3 text-lg font-semibold">
                            Informasi Kelas
                        </h3>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium">Kode Kelas</label>
                                <input type="text" name="kode_kelas"
                                       value="{{ old('kode_kelas') }}"
                                       placeholder="Contoh: IF-26A" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Nama Kelas</label>
                                <input type="text" name="nama_kelas"
                                       value="{{ old('nama_kelas') }}"
                                       placeholder="Contoh: Informatika 2026 A" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Program Studi</label>
                                <input type="text" name="program_studi"
                                       value="{{ old('program_studi', 'Informatika') }}"
                                       required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Angkatan</label>
                                <input type="number" name="angkatan"
                                       value="{{ old('angkatan', date('Y')) }}"
                                       min="2000" max="2100" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Kapasitas Kelas</label>
                                <input type="number" name="kapasitas"
                                       value="{{ old('kapasitas', 40) }}"
                                       min="1" max="200" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <p class="mt-1 text-xs text-slate-500">
                                    Maksimal 200 mahasiswa.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                        <a href="{{ route('admin.kelas.index') }}"
                           class="rounded-lg border border-slate-300 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                            Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
