<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalRequest;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    /** Daftar jadwal + filter & pencarian (Langkah 1 & 3) */
    public function index(Request $request)
    {
        $jadwals = Jadwal::with(['mataKuliah', 'dosen', 'kelas'])
            ->filter($request->only(['q', 'hari', 'semester', 'kelas_id', 'ruangan']))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.jadwal.index', [
            'jadwals'        => $jadwals,
            'daftarHari'     => Jadwal::HARI,
            'daftarSemester' => MataKuliah::query()->distinct()->orderBy('semester')->pluck('semester'),
            'daftarKelas'    => Kelas::orderBy('nama_kelas')->get(),
            'daftarRuangan'  => Jadwal::query()->distinct()->orderBy('ruangan')->pluck('ruangan'),
        ]);
    }

    public function create()
    {
        return view('admin.jadwal.create', $this->dataForm(new Jadwal()));
    }

    public function store(JadwalRequest $request)
    {
        Jadwal::create($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('admin.jadwal.edit', $this->dataForm($jadwal));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal)
    {
        $jadwal->update($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        // krs_details.jadwal_id = cascade delete -> tanpa pengecekan ini,
        // menghapus jadwal akan diam-diam menghapus pilihan KRS mahasiswa.
        if (DB::table('krs_details')->where('jadwal_id', $jadwal->id)->exists()) {
            return back()->with('error', 'Jadwal tidak bisa dihapus karena sudah dipilih mahasiswa di KRS.');
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kuliah berhasil dihapus.');
    }

    private function dataForm(Jadwal $jadwal): array
    {
        return [
            'jadwal'        => $jadwal,
            'mataKuliahs'   => MataKuliah::orderBy('semester')->orderBy('nama_mk')->get(),
            'dosens'        => Dosen::orderBy('nama')->get(),
            'kelasList'     => Kelas::orderBy('nama_kelas')->get(),
            'daftarHari'    => Jadwal::HARI,
            'daftarRuangan' => Jadwal::query()->distinct()->orderBy('ruangan')->pluck('ruangan'),
        ];
    }
}
