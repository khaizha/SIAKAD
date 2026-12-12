<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KurikulumController extends Controller
{
    public function index(): View
    {
        $kurikulums = Kurikulum::latest()->paginate(10);

        return view('admin.kurikulum.index', compact('kurikulums'));
    }

    public function create(): View
    {
        return view('admin.kurikulum.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kurikulum' => [
                'required', 'string', 'max:20',
                'unique:kurikulums,kode_kurikulum',
            ],
            'nama_kurikulum' => ['required', 'string', 'max:100'],
            'tahun_mulai' => ['required', 'integer', 'min:2000', 'max:2100'],
            'is_aktif' => ['required', 'boolean'],
        ]);

        Kurikulum::create($validated);

        return redirect()
            ->route('admin.kurikulum.index')
            ->with('success', 'Data kurikulum berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum): View
    {
        return view('admin.kurikulum.edit', compact('kurikulum'));
    }

    public function update(Request $request, Kurikulum $kurikulum): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kurikulum' => [
                'required', 'string', 'max:20',
                Rule::unique('kurikulums', 'kode_kurikulum')
                    ->ignore($kurikulum->id),
            ],
            'nama_kurikulum' => ['required', 'string', 'max:100'],
            'tahun_mulai' => ['required', 'integer', 'min:2000', 'max:2100'],
            'is_aktif' => ['required', 'boolean'],
        ]);

        Kurikulum::where('id', $kurikulum->id)->update($validated);

        return redirect()
            ->route('admin.kurikulum.index')
            ->with('success', 'Data kurikulum berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum): RedirectResponse
    {
        if (
            $kurikulum->mahasiswas()->exists() ||
            $kurikulum->mataKuliahs()->exists()
        ) {
            return redirect()
                ->route('admin.kurikulum.index')
                ->with('error', 'Kurikulum tidak dapat dihapus karena masih digunakan.');
        }

        $kurikulum->delete();

        return redirect()
            ->route('admin.kurikulum.index')
            ->with('success', 'Data kurikulum berhasil dihapus.');
    }
}
