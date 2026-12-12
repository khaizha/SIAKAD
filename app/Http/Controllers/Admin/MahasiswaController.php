<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kurikulum;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        $mahasiswas = Mahasiswa::with(['user', 'dosenWali', 'kelas'])
            ->orderBy('nim')
            ->paginate(10);

        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function create(): View
    {
        return view('admin.mahasiswa.create', [
            'dosens' => Dosen::where('is_wali', true)->orderBy('nama')->get(),
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'kurikulums' => Kurikulum::where('is_aktif', true)
                ->orderBy('tahun_mulai', 'desc')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'username' => ['required', 'string', 'max:30', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'program_studi' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:2000'],
            'semester_aktif' => ['required', 'integer', 'min:1', 'max:14'],
            'jatah_sks' => ['required', 'integer', 'min:1', 'max:24'],
            'dosen_wali_nidn' => ['nullable', 'exists:dosens,nidn'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'kurikulum_id' => ['nullable', 'exists:kurikulums,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'nim' => $validated['nim'],
                'user_id' => $user->id,
                'nama' => $validated['nama'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'program_studi' => $validated['program_studi'],
                'angkatan' => $validated['angkatan'],
                'semester_aktif' => $validated['semester_aktif'],
                'jatah_sks' => $validated['jatah_sks'],
                'dosen_wali_nidn' => $validated['dosen_wali_nidn'] ?? null,
                'kelas_id' => $validated['kelas_id'] ?? null,
                'kurikulum_id' => $validated['kurikulum_id'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('admin.mahasiswa.edit', [
            'mahasiswa' => $mahasiswa->load('user'),
            'dosens' => Dosen::where('is_wali', true)->orderBy('nama')->get(),
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'kurikulums' => Kurikulum::where('is_aktif', true)
                ->orderBy('tahun_mulai', 'desc')
                ->get(),
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'username')->ignore($mahasiswa->user_id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($mahasiswa->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'program_studi' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:2000'],
            'semester_aktif' => ['required', 'integer', 'min:1', 'max:14'],
            'jatah_sks' => ['required', 'integer', 'min:1', 'max:24'],
            'dosen_wali_nidn' => ['nullable', 'exists:dosens,nidn'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'kurikulum_id' => ['nullable', 'exists:kurikulums,id'],
        ]);

        DB::transaction(function () use ($validated, $mahasiswa) {
            $userData = [
                'username' => $validated['username'],
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $mahasiswa->user->update($userData);

            $mahasiswa->update([
                'nama' => $validated['nama'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'program_studi' => $validated['program_studi'],
                'angkatan' => $validated['angkatan'],
                'semester_aktif' => $validated['semester_aktif'],
                'jatah_sks' => $validated['jatah_sks'],
                'dosen_wali_nidn' => $validated['dosen_wali_nidn'] ?? null,
                'kelas_id' => $validated['kelas_id'] ?? null,
                'kurikulum_id' => $validated['kurikulum_id'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
{
    DB::transaction(function () use ($mahasiswa) {
        $user = $mahasiswa->user;

        // Hapus data mahasiswa dan data akademik terkait
        $mahasiswa->delete();

        // Hapus akun pengguna terkait
        if ($user) {
            $user->delete();
        }
    });

    return redirect()
        ->route('admin.mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
}
}
