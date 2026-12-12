<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function index(): View
    {
        $mataKuliahs = MataKuliah::with('kurikulum')
            ->latest()
            ->paginate(10);

        return view('admin.mata-kuliah.index', compact('mataKuliahs'));
    }

    public function create(): View
    {
        $kurikulums = Kurikulum::orderBy('tahun_mulai', 'desc')->get();

        return view('admin.mata-kuliah.create', compact('kurikulums'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_mk' => ['required', 'string', 'max:20', 'unique:mata_kuliahs,kode_mk'],
            'kurikulum_id' => ['required', 'exists:kurikulums,id'],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'program_studi' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(['Wajib', 'Pilihan'])],
        ]);

        MataKuliah::create($validated);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah): View
    {
        $kurikulums = Kurikulum::orderBy('tahun_mulai', 'desc')->get();

        return view('admin.mata-kuliah.edit', compact('mataKuliah', 'kurikulums'));
    }

    public function update(Request $request, MataKuliah $mataKuliah): RedirectResponse
    {
        $validated = $request->validate([
            'kode_mk' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_kuliahs', 'kode_mk')->ignore($mataKuliah->kode_mk, 'kode_mk'),
            ],
            'kurikulum_id' => ['required', 'exists:kurikulums,id'],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'program_studi' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(['Wajib', 'Pilihan'])],
        ]);

        $mataKuliah->update($validated);

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->delete();

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
