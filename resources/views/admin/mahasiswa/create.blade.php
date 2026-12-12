<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="min-h-screen lg:flex">

    <!-- Sidebar -->
    <aside class="w-full bg-slate-900 text-white lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col">
        <div class="flex items-center gap-3 border-b border-slate-700 px-6 py-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">S</div>
            <div>
                <h1 class="text-xl font-bold">SIAKAD</h1>
                <p class="text-xs text-slate-400">Sistem Informasi Akademik</p>
            </div>
        </div>

        <div class="px-5 py-5">
            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Menu Utama</p>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Dashboard</a>
                <a href="{{ route('admin.mahasiswa.index') }}" class="block rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white">Data Mahasiswa</a>
                <a href="#" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Data Dosen</a>
                <a href="#" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Mata Kuliah</a>
                <a href="#" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Kurikulum</a>
                <a href="#" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Data Kelas</a>
                <a href="#" class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">Akun Pengguna</a>
            </nav>
        </div>

        <div class="mt-auto hidden border-t border-slate-700 p-5 lg:block">
            <p class="text-xs text-slate-500">SIAKAD Admin Panel</p>
            <p class="mt-1 text-xs text-slate-400">Versi Pengembangan</p>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-w-0 flex-1 lg:ml-64">

        <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <div>
                <p class="text-sm text-slate-500">Sistem Informasi Akademik</p>
                <h2 class="mt-1 text-2xl font-bold">Tambah Mahasiswa</h2>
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

            <div>
                <a href="{{ route('admin.mahasiswa.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    ← Kembali ke Data Mahasiswa
                </a>
                <p class="mt-3 text-sm text-slate-500">
                    Lengkapi informasi mahasiswa dan akun pengguna.
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Terdapat kesalahan:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.mahasiswa.store') }}" method="POST"
                  class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                <!-- Account -->
                <section>
                    <h3 class="mb-4 border-b border-slate-200 pb-3 text-lg font-bold">Informasi Akun</h3>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium">Username *</label>
                            <input type="text" name="username" value="{{ old('username') }}" required maxlength="30"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                            @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="100"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium">Password *</label>
                            <input type="password" name="password" required minlength="8"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                            <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </section>

                <!-- Personal Data -->
                <section>
                    <h3 class="mb-4 border-b border-slate-200 pb-3 text-lg font-bold">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium">NIM *</label>
                            <input type="text" name="nim" value="{{ old('nim') }}" required maxlength="20"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                            @error('nim') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Nama Lengkap *</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                            @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Nomor HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" maxlength="20"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Alamat</label>
                            <textarea name="alamat" rows="3"
                                      class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">{{ old('alamat') }}</textarea>
                        </div>

                    </div>
                </section>

                <!-- Academic Data -->
                <section>
                    <h3 class="mb-4 border-b border-slate-200 pb-3 text-lg font-bold">Informasi Akademik</h3>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium">Program Studi *</label>
                            <input type="text" name="program_studi" value="{{ old('program_studi') }}" required maxlength="100"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Angkatan *</label>
                            <input type="number" name="angkatan" value="{{ old('angkatan') }}" required min="2000"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Semester Aktif *</label>
                            <input type="number" name="semester_aktif" value="{{ old('semester_aktif', 1) }}" required min="1" max="14"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Jatah SKS *</label>
                            <input type="number" name="jatah_sks" value="{{ old('jatah_sks', 24) }}" required min="1" max="24"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Dosen Wali</label>
                            <select name="dosen_wali_nidn" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                                <option value="">Belum ditentukan</option>
                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->nidn }}" @selected(old('dosen_wali_nidn') == $dosen->nidn)>
                                        {{ $dosen->nama }} ({{ $dosen->nidn }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium">Kelas</label>
                            <select name="kelas_id" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                                <option value="">Belum ditentukan</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}" @selected(old('kelas_id') == $item->id)>
                                        {{ $item->nama_kelas }} - {{ $item->angkatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium">Kurikulum</label>
                            <select name="kurikulum_id" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
                                <option value="">Belum ditentukan</option>
                                @foreach ($kurikulums as $kurikulum)
                                    <option value="{{ $kurikulum->id }}" @selected(old('kurikulum_id') == $kurikulum->id)>
                                        {{ $kurikulum->nama_kurikulum }} ({{ $kurikulum->tahun_mulai }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </section>

                <!-- Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.mahasiswa.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-3 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        Simpan Mahasiswa
                    </button>
                </div>

            </form>

            <footer class="pb-2 text-center text-xs text-slate-400">
                © 2026 SIAKAD - Sistem Informasi Akademik
            </footer>

        </div>
    </main>
</div>

</body>
</html>
