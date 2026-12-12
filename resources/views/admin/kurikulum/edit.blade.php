<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kurikulum - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-6 md:p-10">
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('admin.kurikulum.index') }}" class="text-blue-600 hover:underline">← Kembali ke Data Kurikulum</a>

        <div class="bg-white rounded-xl shadow p-8 mt-5">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Kurikulum</h1>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kurikulum.update', $kurikulum) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium mb-2">Kode Kurikulum</label>
                    <input type="text" name="kode_kurikulum"
                           value="{{ old('kode_kurikulum', $kurikulum->kode_kurikulum) }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Nama Kurikulum</label>
                    <input type="text" name="nama_kurikulum"
                           value="{{ old('nama_kurikulum', $kurikulum->nama_kurikulum) }}"
                           class="w-full border rounded-lg p-3" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Tahun Mulai</label>
                    <input type="number" name="tahun_mulai"
                           value="{{ old('tahun_mulai', $kurikulum->tahun_mulai) }}"
                           min="2000" max="2100" class="w-full border rounded-lg p-3" required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Status Kurikulum</label>
                    <select name="is_aktif" class="w-full border rounded-lg p-3" required>
                        <option value="1" {{ old('is_aktif', (string) (int) $kurikulum->is_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_aktif', (string) (int) $kurikulum->is_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.kurikulum.index') }}" class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
