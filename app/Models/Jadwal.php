<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Jadwal extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    protected $table = 'jadwals';

    protected $fillable = [
        'kode_mk', 'nidn', 'kelas_id', 'hari',
        'jam_mulai', 'jam_selesai', 'ruangan', 'tahun_ajaran',
    ];

    /* ------------------------------------------------------------------
     | Relasi
     | ------------------------------------------------------------------ */

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function krsDetails(): HasMany
    {
        return $this->hasMany(KrsDetail::class, 'jadwal_id');
    }

    /* ------------------------------------------------------------------
     | Accessor
     | ------------------------------------------------------------------ */

    /** Contoh: "08:00 - 10:30" */
    protected function jamLabel(): Attribute
    {
        return Attribute::get(
            fn () => substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5)
        );
    }

    /* ------------------------------------------------------------------
     | Scope (Langkah 3: filter & pencarian)
     | ------------------------------------------------------------------ */

    public function scopeFilter(Builder $query, array $filter): Builder
    {
        $ada = fn (string $key) => isset($filter[$key]) && $filter[$key] !== '';

        return $query
            ->when($ada('hari'), fn ($q) => $q->where('hari', $filter['hari']))
            ->when($ada('ruangan'), fn ($q) => $q->where('ruangan', $filter['ruangan']))
            ->when($ada('kelas_id'), fn ($q) => $q->where('kelas_id', $filter['kelas_id']))
            // semester tidak ada di tabel jadwals -> diambil dari mata_kuliahs.semester
            ->when($ada('semester'), fn ($q) => $q->whereHas(
                'mataKuliah',
                fn ($m) => $m->where('semester', $filter['semester'])
            ))
            ->when($ada('q'), function ($q) use ($filter) {
                $kata = '%' . $filter['q'] . '%';
                $q->where(function ($w) use ($kata) {
                    $w->where('ruangan', 'like', $kata)
                        ->orWhereHas('mataKuliah', fn ($m) => $m
                            ->where('nama_mk', 'like', $kata)
                            ->orWhere('kode_mk', 'like', $kata))
                        ->orWhereHas('dosen', fn ($d) => $d->where('nama', 'like', $kata));
                });
            });
    }

    /** Urut Senin -> Sabtu, lalu jam mulai (jalan di SQLite maupun MySQL). */
    public function scopeUrut(Builder $query): Builder
    {
        $kasus = '';
        foreach (self::HARI as $i => $hari) {
            $kasus .= " WHEN '{$hari}' THEN {$i}";
        }

        return $query->orderByRaw("CASE hari{$kasus} END")->orderBy('jam_mulai');
    }

    /* ------------------------------------------------------------------
     | Langkah 2: deteksi bentrok
     | ------------------------------------------------------------------ */

    /**
     * Cari jadwal lain yang bentrok: tahun ajaran & hari sama, jam beririsan,
     * DAN (ruangan sama ATAU dosen sama).
     * Jam yang hanya "bersambung" (10:30 selesai, 10:30 mulai) TIDAK dianggap bentrok.
     */
    public static function cariBentrok(
        string $tahunAjaran,
        string $hari,
        string $jamMulai,
        string $jamSelesai,
        string $ruangan,
        string $nidn,
        ?int $abaikanId = null
    ): Collection {
        return static::query()
            ->with(['mataKuliah', 'dosen', 'kelas'])
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('hari', $hari)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->where(fn ($q) => $q
                ->whereRaw('LOWER(ruangan) = ?', [mb_strtolower($ruangan)])
                ->orWhere('nidn', $nidn))
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get();
    }

    /* ------------------------------------------------------------------
     | Langkah 4: integrasi KRS (dipakai Dika)
     | ------------------------------------------------------------------ */

    /** Jadwal yang ditawarkan di halaman KRS, sudah eager-load & terurut. */
    public function scopeUntukKrs(
        Builder $query,
        string $tahunAjaran,
        ?int $semester = null,
        ?int $kelasId = null
    ): Builder {
        return $query
            ->with(['mataKuliah', 'dosen', 'kelas'])
            ->where('tahun_ajaran', $tahunAjaran)
            ->when($semester, fn ($q) => $q->whereHas('mataKuliah', fn ($m) => $m->where('semester', $semester)))
            ->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))
            ->urut();
    }

    /** Dua jadwal bentrok waktu? (untuk validasi KRS: 2 MK yang dipilih mahasiswa) */
    public function bentrokWaktuDengan(self $lain): bool
    {
        if ($this->hari !== $lain->hari) {
            return false;
        }

        $mulaiA = substr($this->jam_mulai, 0, 5);
        $selesaiA = substr($this->jam_selesai, 0, 5);
        $mulaiB = substr($lain->jam_mulai, 0, 5);
        $selesaiB = substr($lain->jam_selesai, 0, 5);

        return $mulaiA < $selesaiB && $selesaiA > $mulaiB;
    }

    /** Nama lama yang dipakai KrsController (modul Mahasiswa). */
    public function bentrokDengan(self $lain): bool
    {
        return $this->bentrokWaktuDengan($lain);
    }

    /** Format array standar untuk halaman KRS. */
    public function toKrsFormat(): array
    {
        $mk = $this->mataKuliah;

        return [
            'jadwal_id'    => $this->id,
            'kode_mk'      => $this->kode_mk,
            'nama_mk'      => $mk?->nama_mk,
            'sks'          => (int) ($mk?->sks ?? 0),
            'semester'     => $mk?->semester,
            'kategori'     => $mk?->kategori,
            'nidn'         => $this->nidn,
            'nama_dosen'   => $this->dosen?->nama,
            'kelas_id'     => $this->kelas_id,
            'nama_kelas'   => $this->kelas?->nama_kelas,
            'hari'         => $this->hari,
            'jam_mulai'    => substr($this->jam_mulai, 0, 5),
            'jam_selesai'  => substr($this->jam_selesai, 0, 5),
            'ruangan'      => $this->ruangan,
            'tahun_ajaran' => $this->tahun_ajaran,
        ];
    }
}
