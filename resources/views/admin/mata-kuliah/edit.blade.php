<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah - SIAKAD</title>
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
            <div class="max-w-3xl mx-auto">

                <a href="{{ route('admin.mata-kuliah.index') }}"
                   class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Kembali ke Data Mata Kuliah
                </a>

                <div class="mt-6 mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Edit Mata Kuliah
                    </h2>
                    <p class="text-gray-500 mt-2">
                        Perbarui informasi mata kuliah
                    </p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
                    <form action="{{ route('admin.mata-kuliah.update', $mataKuliah->kode_mk) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Informasi Mata Kuliah
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="kode_mk" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kode Mata Kuliah
                                </label>
                                <input type="text" name="kode_mk" id="kode_mk"
                                       value="{{ old('kode_mk', $mataKuliah->kode_mk) }}"
                                       required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label for="nama_mk" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Mata Kuliah
                                </label>
                                <input type="text" name="nama_mk" id="nama_mk"
                                       value="{{ old('nama_mk', $mataKuliah->nama_mk) }}"
                                       required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label for="sks" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah SKS
                                </label>
                                <input type="number" name="sks" id="sks"
                                       value="{{ old('sks', $mataKuliah->sks) }}"
                                       min="1" max="6" required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">
                                    Semester
                                </label>
                                <select name="semester" id="semester" required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    @for ($i = 1; $i <= 14; $i++)
                                        <option value="{{ $i }}"
                                            @selected(old('semester', $mataKuliah->semester) == $i)>
                                            Semester {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div>
                                <label for="program_studi" class="block text-sm font-medium text-gray-700 mb-2">
                                    Program Studi
                                </label>
                                <input type="text" name="program_studi" id="program_studi"
                                       value="{{ old('program_studi', $mataKuliah->program_studi) }}"
                                       required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kategori Mata Kuliah
                                </label>
                                <select name="kategori" id="kategori" required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="Wajib"
                                        @selected(old('kategori', $mataKuliah->kategori) == 'Wajib')>
                                        Wajib
                                    </option>
                                    <option value="Pilihan"
                                        @selected(old('kategori', $mataKuliah->kategori) == 'Pilihan')>
                                        Pilihan
                                    </option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label for="kurikulum_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kurikulum
                                </label>
                                <select name="kurikulum_id" id="kurikulum_id" required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    @foreach ($kurikulums as $kurikulum)
                                        <option value="{{ $kurikulum->id }}"
                                            @selected(old('kurikulum_id', $mataKuliah->kurikulum_id) == $kurikulum->id)>
                                            {{ $kurikulum->nama_kurikulum }}
                                            ({{ $kurikulum->tahun_mulai }})
                                            {{ $kurikulum->is_aktif ? '- Aktif' : '' }}
                                        </option>
                                    @endforeach
                                </select>

                                @if ($kurikulums->isEmpty())
                                    <p class="text-sm text-red-600 mt-2">
                                        Belum ada data kurikulum.
                                    </p>
                                @endif
                            </div>

                        </div>

                        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.mata-kuliah.index') }}"
                               class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium">
                                Batal
                            </a>

                            <button type="submit"
                                    @disabled($kurikulums->isEmpty())
                                    class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold disabled:opacity-50 disabled:cursor-not-allowed">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>
</body>
</html>
