<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AkunPenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->orderBy('role')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $akuns = $query->paginate(10)->withQueryString();

        return view('admin.akun-pengguna.index', compact('akuns'));
    }

    public function create(): View
    {
        return view('admin.akun-pengguna.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:30', 'unique:users,username'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.akun-pengguna.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required', 'string', 'max:30',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $terhubungDenganMahasiswa = DB::table('mahasiswas')
            ->where('user_id', $user->id)
            ->exists();

        $terhubungDenganDosen = DB::table('dosens')
            ->where('user_id', $user->id)
            ->exists();

        if ($terhubungDenganMahasiswa || $terhubungDenganDosen) {
            return redirect()
                ->route('admin.akun.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih terhubung dengan data mahasiswa atau dosen.');
        }

        $user->delete();

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
