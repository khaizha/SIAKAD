<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        @include('admin.partials.sidebar', ['active' => 'akun'])

        <main class="min-w-0 flex-1 p-6 lg:ml-64 lg:p-8">
            <div class="mx-auto max-w-3xl">
                <div class="mb-6">
                    <a href="{{ route('admin.akun.index') }}"
                       class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        &larr; Kembali ke Akun Pengguna
                    </a>
                    <h2 class="mt-3 text-2xl font-bold">Edit Akun Pengguna</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Perbarui informasi akun {{ $user->username }}.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.akun.update', $user->id) }}" method="POST"
                      class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:p-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <h3 class="mb-1 text-lg font-semibold">Form Edit Akun</h3>
                        <p class="mb-6 text-sm text-slate-500">
                            Perbarui informasi pengguna di bawah ini.
                        </p>

                        <div class="space-y-5">
                            <div>
                                <label class="mb-2 block text-sm font-medium">Username</label>
                                <input type="text" name="username"
                                       value="{{ old('username', $user->username) }}"
                                       maxlength="30" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Nama Lengkap</label>
                                <input type="text" name="name"
                                       value="{{ old('name', $user->name) }}"
                                       maxlength="100" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Email</label>
                                <input type="email" name="email"
                                       value="{{ old('email', $user->email) }}"
                                       maxlength="100" required
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Role</label>
                                <select name="role" required
                                        class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                                    <option value="dosen" @selected(old('role', $user->role) === 'dosen')>Dosen</option>
                                    <option value="mahasiswa" @selected(old('role', $user->role) === 'mahasiswa')>Mahasiswa</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-5">
                        <h4 class="mb-1 text-base font-semibold">Ganti Password</h4>
                        <p class="mb-4 text-sm text-slate-500">
                            Kosongkan kedua kolom password jika tidak ingin menggantinya.
                        </p>

                        <div class="space-y-5">
                            <div>
                                <label class="mb-2 block text-sm font-medium">Password Baru</label>
                                <input type="password" name="password"
                                       minlength="8"
                                       autocomplete="new-password"
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation"
                                       minlength="8"
                                       autocomplete="new-password"
                                       class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                        <a href="{{ route('admin.akun.index') }}"
                           class="rounded-lg border border-slate-300 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
