
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white p-6">
            <h1 class="text-xl font-bold mb-10">SIAKAD</h1>

            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="block p-3 rounded-lg hover:bg-slate-800">
                    Dashboard
                </a>
                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="block p-3 rounded-lg bg-blue-600">
                    Data Mahasiswa
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">
                    Edit Mahasiswa
                </h2>
                <p class="text-gray-500 mt-1">
                    Perbarui informasi data mahasiswa.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.mahasiswa.update', $mahasiswa->nim) }}"
                  method="POST"
                  class="bg-white rounded-xl shadow-sm p-8 space-y-8">

                @csrf
                @method('PUT')

                <section>
                    <h3 class="text-lg font-semibold mb-5 border-b pb-3">
                        Informasi Akun
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Username
                            </label>
                            <input type="text" name="username"
                                value="{{ old('username', $mahasiswa->user->username) }}"
                                required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Email
                            </label>
                            <input type="email" name="email"
                                value="{{ old('email', $mahasiswa->user->email) }}"
                                required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-2">
                                Password Baru
                            </label>
                            <input type="password" name="password"
                                placeholder="Kosongkan jika tidak ingin mengganti password"
                                class="w-full border rounded-lg p-3">
                        </div>
                    </div>
                </section>

                <section>
                    <h3 class="text-lg font-semibold mb-5 border-b pb-3">
                        Informasi Pribadi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                NIM
                            </label>
                            <input type="text"
                                value="{{ $mahasiswa->nim }}"
                                disabled
                                class="w-full border rounded-lg p-3 bg-gray-100">
                            <p class="text-xs text-gray-500 mt-1">
                                NIM tidak dapat diubah.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama"
                                value="{{ old('nama', $mahasiswa->nama) }}"
                                required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}"
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin" required
                                class="w-full border rounded-lg p-3">
                                <option value="L"
                                    @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'L')>
                                    Laki-laki
                                </option>
                                <option value="P"
                                    @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'P')>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Nomor HP
                            </label>
                            <input type="text" name="no_hp"
                                value="{{ old('no_hp', $mahasiswa->no_hp) }}"
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Alamat
                            </label>
                            <textarea name="alamat" rows="3"
                                class="w-full border rounded-lg p-3">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                        </div>
                    </div>
                </section>

                <section>
                    <h3 class="text-lg font-semibold mb-5 border-b pb-3">
                        Informasi Akademik
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Program Studi
                            </label>
                            <input type="text" name="program_studi"
                                value="{{ old('program_studi', $mahasiswa->program_studi) }}"
                                required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Angkatan
                            </label>
                            <input type="number" name="angkatan"
                                value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                                required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Semester Aktif
                            </label>
                            <input type="number" name="semester_aktif"
                                value="{{ old('semester_aktif', $mahasiswa->semester_aktif) }}"
                                min="1" max="14" required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Jatah SKS
                            </label>
                            <input type="number" name="jatah_sks"
                                value="{{ old('jatah_sks', $mahasiswa->jatah_sks) }}"
                                min="1" max="24" required
                                class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Dosen Wali
                            </label>
                            <select name="dosen_wali_nidn"
                                class="w-full border rounded-lg p-3">
                                <option value="">Belum ditentukan</option>
                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->nidn }}"
                                        @selected(old('dosen_wali_nidn', $mahasiswa->dosen_wali_nidn) == $dosen->nidn)>
                                        {{ $dosen->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Kelas
                            </label>
                            <select name="kelas_id"
                                class="w-full border rounded-lg p-3">
                                <option value="">Belum ditentukan</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('kelas_id', $mahasiswa->kelas_id) == $item->id)>
                                        {{ $item->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Kurikulum
                            </label>
                            <select name="kurikulum_id"
                                class="w-full border rounded-lg p-3">
                                <option value="">Belum ditentukan</option>
                                @foreach ($kurikulums as $kurikulum)
                                    <option value="{{ $kurikulum->id }}"
                                        @selected(old('kurikulum_id', $mahasiswa->kurikulum_id) == $kurikulum->id)>
                                        {{ $kurikulum->nama_kurikulum }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-3 border-t pt-6">
                    <a href="{{ route('admin.mahasiswa.index') }}"
                       class="px-5 py-3 rounded-lg border text-gray-700 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
