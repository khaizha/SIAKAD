<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen - SIAKAD</title>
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
        <div class="mb-8">
            <a href="{{ route('admin.dosen.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                ← Kembali ke Data Dosen
            </a>

            <h2 class="mt-4 text-2xl font-bold">Edit Data Dosen</h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi dosen dan akun pengguna
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
                <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.dosen.update', $dosen->nidn) }}"
              method="POST"
              class="max-w-4xl space-y-6 rounded-xl bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <h3 class="mb-4 border-b pb-3 font-semibold">
                    Informasi Pribadi
                </h3>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium">NIDN</label>
                        <input type="text" name="nidn"
                               value="{{ old('nidn', $dosen->nidn) }}"
                               required maxlength="20"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">Nama Lengkap</label>
                        <input type="text" name="nama"
                               value="{{ old('nama', $dosen->nama) }}"
                               required
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $dosen->email) }}"
                               required
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">Nomor HP</label>
                        <input type="text" name="no_hp"
                               value="{{ old('no_hp', $dosen->no_hp) }}"
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-4 border-b pb-3 font-semibold">
                    Informasi Akademik
                </h3>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium">Jabatan</label>
                        <input type="text" name="jabatan"
                               value="{{ old('jabatan', $dosen->jabatan) }}"
                               required
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">Program Studi</label>
                        <input type="text" name="program_studi"
                               value="{{ old('program_studi', $dosen->program_studi) }}"
                               required
                               class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                    </div>
                </div>

                <label class="mt-5 flex items-center gap-3 text-sm font-medium">
                    <input type="checkbox" name="is_wali" value="1"
                           @checked(old('is_wali', $dosen->is_wali))
                           class="h-4 w-4 rounded border-slate-300 text-blue-600">
                    Dosen bertugas sebagai dosen wali
                </label>
            </div>

            <div>
                <h3 class="mb-4 border-b pb-3 font-semibold">
                    Akun Pengguna
                </h3>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Password Baru
                    </label>
                    <input type="password" name="password" minlength="8"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                    <p class="mt-2 text-xs text-slate-500">
                        Username akun mengikuti NIDN. Password lama tetap digunakan jika kolom ini kosong.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t pt-6">
                <a href="{{ route('admin.dosen.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </main>
</div>

</body>
</html>
