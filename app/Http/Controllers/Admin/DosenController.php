<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index(): View
    {
        $dosens = Dosen::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create(): View
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nidn' => ['required', 'string', 'max:20', 'unique:dosens,nidn'],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'string', 'max:100'],
            'is_wali' => ['nullable', 'boolean'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'username' => $validated['nidn'],
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'dosen',
            ]);

            Dosen::create([
                'nidn' => $validated['nidn'],
                'user_id' => $user->id,
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'jabatan' => $validated['jabatan'],
                'program_studi' => $validated['program_studi'],
                'is_wali' => $request->boolean('is_wali'),
            ]);
        });

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen): View
    {
        $dosen->load('user');

        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen): RedirectResponse
    {
        $validated = $request->validate([
            'nidn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('dosens', 'nidn')->ignore($dosen->nidn, 'nidn'),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($dosen->user_id),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'string', 'max:100'],
            'is_wali' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($validated, $request, $dosen) {
            $dosen->user->update([
                'username' => $validated['nidn'],
                'name' => $validated['nama'],
                'email' => $validated['email'],
                ...(!empty($validated['password'])
                    ? ['password' => $validated['password']]
                    : []),
            ]);

            $dosen->update([
                'nidn' => $validated['nidn'],
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'jabatan' => $validated['jabatan'],
                'program_studi' => $validated['program_studi'],
                'is_wali' => $request->boolean('is_wali'),
            ]);
        });

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen): RedirectResponse
    {
        DB::transaction(function () use ($dosen) {
            $user = $dosen->user;

            $dosen->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
