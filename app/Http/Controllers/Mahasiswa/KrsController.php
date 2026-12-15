<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KrsController extends Controller
{
    public function index(): View
    {
        $mahasiswa = $this->mahasiswaAktif();

        $krs = $this->krsSemesterAktif($mahasiswa);
        $tahunAjaranAktif = $this->tahunAjaranAktif($mahasiswa, $krs);
        $jadwalsAktif = $this->daftarJadwalAktif($mahasiswa, $tahunAjaranAktif);

        $detailKrs = $krs ? $krs->details : collect();
        $totalSks = (int) $detailKrs->sum(fn (KrsDetail $detail) => (int) ($detail->mataKuliah?->sks ?? 0));
        $kodeMkDiambil = $detailKrs->pluck('kode_mk')->all();
        $jadwalDiambil = $detailKrs->pluck('jadwal')->filter();

        return view('mahasiswa.krs', [
            'mahasiswa' => $mahasiswa,
            'krs' => $krs,
            'detailKrs' => $detailKrs,
            'totalSks' => $totalSks,
            'sisaSks' => max(0, $mahasiswa->jatah_sks - $totalSks),
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'jadwalsAktif' => $jadwalsAktif,
            'kodeMkDiambil' => $kodeMkDiambil,
            'jadwalDiambil' => $jadwalDiambil,
        ]);
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $mahasiswa = $this->mahasiswaAktif();

        $jadwalIds = $this->ekstrakJadwalIds($request);

        $krsSaatIni = $this->krsSemesterAktif($mahasiswa);
        if ($krsSaatIni !== null && ! $krsSaatIni->bisaDiedit()) {
            return back()->withErrors([
                'krs' => 'KRS dengan status menunggu persetujuan atau sudah disetujui tidak dapat diubah.',
            ]);
        }

        $tahunAjaranAktif = $this->tahunAjaranAktif($mahasiswa, $krsSaatIni);

        $jadwalsBaru = Jadwal::query()
            ->with(['mataKuliah.kurikulum', 'kelas', 'dosen'])
            ->whereIn('id', $jadwalIds)
            ->get()
            ->keyBy('id');

        if ($jadwalsBaru->count() !== count($jadwalIds)) {
            throw ValidationException::withMessages([
                'krs' => 'Jadwal mata kuliah tidak ditemukan.',
            ]);
        }

        DB::transaction(function () use ($mahasiswa, $tahunAjaranAktif, $jadwalIds, $jadwalsBaru): void {
            $krs = Krs::query()
                ->where('nim', $mahasiswa->nim)
                ->where('semester', $mahasiswa->semester_aktif)
                ->where('tahun_ajaran', $tahunAjaranAktif)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($krs === null) {
                $krs = Krs::query()->create([
                    'nim' => $mahasiswa->nim,
                    'semester' => $mahasiswa->semester_aktif,
                    'tahun_ajaran' => $tahunAjaranAktif,
                    'total_sks' => 0,
                    'status' => 'draft',
                ]);
            } elseif (! $krs->bisaDiedit()) {
                throw ValidationException::withMessages([
                    'krs' => 'KRS dengan status menunggu persetujuan atau sudah disetujui tidak dapat diubah.',
                ]);
            }

            $detailSaatIni = $krs->details()->with(['jadwal.mataKuliah', 'mataKuliah'])->get();
            $kodeMkTerpakai = $detailSaatIni->pluck('kode_mk')->all();
            $jadwalTerpakai = $detailSaatIni->pluck('jadwal')->filter()->values()->all();
            $totalSks = (int) $detailSaatIni->sum(fn (KrsDetail $detail) => (int) ($detail->mataKuliah?->sks ?? 0));

            foreach ($jadwalIds as $jadwalId) {
                /** @var Jadwal $jadwal */
                $jadwal = $jadwalsBaru->get($jadwalId);
                $mk = $jadwal->mataKuliah;

                if (
                    $mk === null
                    || ! ($mk->kurikulum?->is_aktif ?? false)
                    || $mk->program_studi !== $mahasiswa->program_studi
                    || $jadwal->tahun_ajaran !== $tahunAjaranAktif
                ) {
                    throw ValidationException::withMessages([
                        'krs' => "Jadwal {$jadwal->kode_mk} tidak termasuk jadwal aktif untuk program studi Anda.",
                    ]);
                }

                if (in_array($jadwal->kode_mk, $kodeMkTerpakai, true)) {
                    throw ValidationException::withMessages([
                        'krs' => "Mata kuliah {$mk->kode_mk} ({$mk->nama_mk}) sudah ada di KRS Anda.",
                    ]);
                }

                foreach ($jadwalTerpakai as $existing) {
                    if ($jadwal->bentrokDengan($existing)) {
                        $jamBaru = substr((string) $jadwal->jam_mulai, 0, 5).'-'.substr((string) $jadwal->jam_selesai, 0, 5);
                        $jamLama = substr((string) $existing->jam_mulai, 0, 5).'-'.substr((string) $existing->jam_selesai, 0, 5);

                        throw ValidationException::withMessages([
                            'krs' => "Jadwal {$mk->nama_mk} ({$jadwal->hari} {$jamBaru}) bentrok dengan {$existing->mataKuliah?->nama_mk} ({$existing->hari} {$jamLama}).",
                        ]);
                    }
                }

                $totalSks += (int) $mk->sks;

                if ($totalSks > $mahasiswa->jatah_sks) {
                    throw ValidationException::withMessages([
                        'krs' => "Total SKS ({$totalSks} SKS) melebihi batas maksimal {$mahasiswa->jatah_sks} SKS.",
                    ]);
                }

                $kodeMkTerpakai[] = $jadwal->kode_mk;
                $jadwalTerpakai[] = $jadwal;

                KrsDetail::query()->create([
                    'krs_id' => $krs->id,
                    'jadwal_id' => $jadwal->id,
                    'kode_mk' => $jadwal->kode_mk,
                ]);
            }

            $krs->hitungUlangTotalSks();
        });

        $jumlah = count($jadwalIds);

        return redirect()
            ->route('mahasiswa.krs.index')
            ->with('status', "{$jumlah} mata kuliah berhasil ditambahkan ke KRS.");
    }

    public function destroyItem(KrsDetail $detail): RedirectResponse
    {
        $mahasiswa = $this->mahasiswaAktif();

        $detail->loadMissing(['krs', 'mataKuliah']);
        $krs = $detail->krs;

        abort_if($krs === null || $krs->nim !== $mahasiswa->nim, 403, 'Anda tidak memiliki akses ke item KRS ini.');

        if (! $krs->bisaDiedit()) {
            return back()->withErrors([
                'krs' => 'Mata kuliah tidak dapat dihapus karena KRS sedang menunggu persetujuan atau sudah disetujui.',
            ]);
        }

        $namaMk = $detail->mataKuliah?->nama_mk ?? $detail->kode_mk;

        DB::transaction(function () use ($detail, $krs): void {
            $detail->delete();
            $krs->hitungUlangTotalSks();
        });

        return redirect()
            ->route('mahasiswa.krs.index')
            ->with('status', "Mata kuliah {$namaMk} berhasil dihapus dari KRS.");
    }

    public function submit(): RedirectResponse
    {
        $mahasiswa = $this->mahasiswaAktif();
        $krs = $this->krsSemesterAktif($mahasiswa);

        if ($krs === null || $krs->details->isEmpty()) {
            return back()->withErrors([
                'krs' => 'Pilih minimal satu mata kuliah sebelum mengajukan KRS.',
            ]);
        }

        if (! $krs->bisaDiedit()) {
            return back()->withErrors([
                'krs' => 'KRS sudah diajukan atau sudah disetujui.',
            ]);
        }

        $totalSks = $krs->hitungUlangTotalSks();

        if ($totalSks > $mahasiswa->jatah_sks) {
            return back()->withErrors([
                'krs' => "Total SKS ({$totalSks} SKS) melebihi batas maksimal {$mahasiswa->jatah_sks} SKS.",
            ]);
        }

        $krs->update([
            'status' => 'menunggu',
            'verified_at' => null,
        ]);

        return redirect()
            ->route('mahasiswa.krs.index')
            ->with('status', 'KRS berhasil diajukan dan sedang menunggu persetujuan Dosen Wali.');
    }

    public function cancel(): RedirectResponse
    {
        $mahasiswa = $this->mahasiswaAktif();
        $krsSaatIni = $this->krsSemesterAktif($mahasiswa);

        if ($krsSaatIni === null || $krsSaatIni->status !== 'menunggu') {
            return back()->withErrors([
                'krs' => 'Pengajuan KRS hanya dapat dibatalkan saat status masih menunggu persetujuan.',
            ]);
        }

        DB::transaction(function () use ($krsSaatIni): void {
            $krs = Krs::query()
                ->whereKey($krsSaatIni->id)
                ->lockForUpdate()
                ->first();

            if ($krs === null || $krs->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'krs' => 'Pengajuan KRS hanya dapat dibatalkan saat status masih menunggu persetujuan.',
                ]);
            }

            $krs->update([
                'status' => 'draft',
                'verified_at' => null,
            ]);
        });

        return redirect()
            ->route('mahasiswa.krs.index')
            ->with('status', 'Pengajuan KRS dibatalkan. Anda dapat mengubah mata kuliah kembali.');
    }

    private function mahasiswaAktif(): Mahasiswa
    {
        $mahasiswa = auth()->user()?->mahasiswa()->with(['kurikulum', 'kelas', 'dosenWali'])->first();

        abort_if($mahasiswa === null, 403, 'Data mahasiswa tidak ditemukan.');

        return $mahasiswa;
    }

    private function krsSemesterAktif(Mahasiswa $mahasiswa): ?Krs
    {
        return $mahasiswa->krs()
            ->where('semester', $mahasiswa->semester_aktif)
            ->with([
                'details' => fn ($q) => $q->orderBy('id'),
                'details.mataKuliah',
                'details.jadwal.mataKuliah',
                'details.jadwal.dosen',
                'details.jadwal.kelas',
            ])
            ->latest('id')
            ->first();
    }

    private function tahunAjaranAktif(Mahasiswa $mahasiswa, ?Krs $krs): string
    {
        if ($krs !== null) {
            return $krs->tahun_ajaran;
        }

        $tahunDariSemester = Jadwal::query()
            ->join('mata_kuliahs', 'mata_kuliahs.kode_mk', '=', 'jadwals.kode_mk')
            ->join('kurikulums', 'kurikulums.id', '=', 'mata_kuliahs.kurikulum_id')
            ->where('kurikulums.is_aktif', true)
            ->where('mata_kuliahs.program_studi', $mahasiswa->program_studi)
            ->where('mata_kuliahs.semester', $mahasiswa->semester_aktif)
            ->orderByDesc('jadwals.tahun_ajaran')
            ->value('jadwals.tahun_ajaran');

        if ($tahunDariSemester !== null) {
            return $tahunDariSemester;
        }

        $tahunTerbaru = Jadwal::query()
            ->join('mata_kuliahs', 'mata_kuliahs.kode_mk', '=', 'jadwals.kode_mk')
            ->join('kurikulums', 'kurikulums.id', '=', 'mata_kuliahs.kurikulum_id')
            ->where('kurikulums.is_aktif', true)
            ->where('mata_kuliahs.program_studi', $mahasiswa->program_studi)
            ->orderByDesc('jadwals.tahun_ajaran')
            ->value('jadwals.tahun_ajaran');

        return $tahunTerbaru ?? '2026/2027';
    }

    /**
     * @return Collection<int, Jadwal>
     */
    private function daftarJadwalAktif(Mahasiswa $mahasiswa, string $tahunAjaranAktif): Collection
    {
        $urutanHari = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
        ];

        return Jadwal::query()
            ->with(['mataKuliah.kurikulum', 'dosen', 'kelas'])
            ->where('tahun_ajaran', $tahunAjaranAktif)
            ->whereHas('mataKuliah', function ($query) use ($mahasiswa): void {
                $query->where('program_studi', $mahasiswa->program_studi)
                    ->whereHas('kurikulum', fn ($kurikulumQuery) => $kurikulumQuery->where('is_aktif', true));
            })
            ->get()
            ->sortBy(function (Jadwal $jadwal) use ($mahasiswa, $urutanHari): array {
                return [
                    $jadwal->kelas_id === $mahasiswa->kelas_id ? 0 : 1,
                    $jadwal->mataKuliah?->semester === $mahasiswa->semester_aktif ? 0 : 1,
                    $jadwal->mataKuliah?->semester ?? 99,
                    $jadwal->kode_mk,
                    $urutanHari[$jadwal->hari] ?? 99,
                    $jadwal->jam_mulai,
                ];
            })
            ->values();
    }

    /**
     * @return list<int>
     */
    private function ekstrakJadwalIds(Request $request): array
    {
        if ($request->filled('jadwal_id')) {
            $validated = $request->validate([
                'jadwal_id' => ['required', 'integer', 'exists:jadwals,id'],
            ]);

            return [(int) $validated['jadwal_id']];
        }

        $validated = $request->validate([
            'jadwal_ids' => ['required', 'array', 'min:1'],
            'jadwal_ids.*' => ['required', 'integer', 'distinct', 'exists:jadwals,id'],
        ], [
            'jadwal_ids.required' => 'Pilih minimal satu jadwal mata kuliah untuk ditambahkan.',
            'jadwal_ids.min' => 'Pilih minimal satu jadwal mata kuliah untuk ditambahkan.',
        ]);

        return array_values(array_map('intval', $validated['jadwal_ids']));
    }
}
