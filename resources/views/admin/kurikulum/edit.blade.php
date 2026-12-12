<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kurikulum - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen lg:flex">

        @include('admin.partials.sidebar', ['active' => 'kurikulum'])

        <main class="min-w-0 flex-1 p-6 lg:ml-64 lg:p-8">

            <div class="mx-auto max-w-3xl">

                <a href="{{ route('admin.kurikulum.index') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    ← Kembali ke Data Kurikulum
                </a>

                <div class="mt-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Data Kurikulum
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui informasi kurikulum akademik.
                    </p>
                </div>

                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">

                    <form action="{{ route('admin.kurikulum.update', $kurikulum) }}"
                          method="POST"
                          class="space-y-5">

                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kode Kurikulum
                            </label>
                            <input type="text"
                                   name="kode_kurikulum"
                                   value="{{ old('kode_kurikulum', $kurikulum->kode_kurikulum) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Kurikulum
                            </label>
                            <input type="text"
                                   name="nama_kurikulum"
                                   value="{{ old('nama_kurikulum', $kurikulum->nama_kurikulum) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tahun Mulai
                            </label>
                            <input type="number"
                                   name="tahun_mulai"
                                   value="{{ old('tahun_mulai', $kurikulum->tahun_mulai) }}"
                                   min="2000"
                                   max="2100"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status Kurikulum
                            </label>
                            <select name="is_aktif"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>
                                <option value="1" {{ old('is_aktif', (string) (int) $kurikulum->is_aktif) == '1' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="0" {{ old('is_aktif', (string) (int) $kurikulum->is_aktif) == '0' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">
                            <a href="{{ route('admin.kurikulum.index') }}"
                               class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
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