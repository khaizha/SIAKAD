<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $primaryKey = 'nim';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'user_id',
        'dosen_wali_nidn',
        'kelas_id',
        'kurikulum_id',
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'program_studi',
        'angkatan',
        'semester_aktif',
        'jatah_sks',
        'status_akademik',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dosenWali(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_nidn', 'nidn');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function kurikulum(): BelongsTo
    {
        return $this->belongsTo(Kurikulum::class, 'kurikulum_id');
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class, 'nim', 'nim');
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'nim', 'nim');
    }

    /**
     * Total SKS dari KRS disetujui dan IPK kumulatif dari nilai yang sudah ada.
     *
     * @return array{
     *     total_sks_diambil: int,
     *     total_sks_dinilai: int,
     *     total_mutu: float,
     *     jumlah_mk: int,
     *     ipk: float|null,
     *     per_semester: list<array{semester: int, tahun_ajaran: string, sks_diambil: int, ips: float|null}>
     * }
     */
    public function ringkasanAkademik(): array
    {
        $krsDisetujui = $this->krs()
            ->where('status', 'disetujui')
            ->orderBy('semester')
            ->get();

        $nilai = DB::table('nilais')
            ->join('krs_details', 'krs_details.id', '=', 'nilais.krs_detail_id')
            ->join('krs', 'krs.id', '=', 'krs_details.krs_id')
            ->join('mata_kuliahs', 'mata_kuliahs.kode_mk', '=', 'nilais.kode_mk')
            ->where('nilais.nim', $this->nim)
            ->get([
                'krs.semester',
                'mata_kuliahs.sks',
                'nilais.bobot',
            ]);

        $totalMutu = 0.0;
        $totalSksDinilai = 0;
        $mutuPerSemester = [];

        foreach ($nilai as $row) {
            $sks = (int) $row->sks;
            $bobot = (float) $row->bobot;
            $semester = (int) $row->semester;

            $totalSksDinilai += $sks;
            $totalMutu += $sks * $bobot;

            $mutuPerSemester[$semester]['sks'] = ($mutuPerSemester[$semester]['sks'] ?? 0) + $sks;
            $mutuPerSemester[$semester]['mutu'] = ($mutuPerSemester[$semester]['mutu'] ?? 0) + ($sks * $bobot);
        }

        $perSemester = $krsDisetujui
            ->groupBy('semester')
            ->map(function ($baris, $semester) use ($mutuPerSemester) {
                $semester = (int) $semester;
                $sksDinilai = $mutuPerSemester[$semester]['sks'] ?? 0;
                $mutu = $mutuPerSemester[$semester]['mutu'] ?? 0;

                return [
                    'semester' => $semester,
                    'tahun_ajaran' => $baris->pluck('tahun_ajaran')->unique()->implode(', '),
                    'sks_diambil' => (int) $baris->sum('total_sks'),
                    'ips' => $sksDinilai > 0 ? round($mutu / $sksDinilai, 2) : null,
                ];
            })
            ->values()
            ->all();

        return [
            'total_sks_diambil' => (int) $krsDisetujui->sum('total_sks'),
            'total_sks_dinilai' => $totalSksDinilai,
            'total_mutu' => round($totalMutu, 2),
            'jumlah_mk' => $nilai->count(),
            'ipk' => $totalSksDinilai > 0 ? round($totalMutu / $totalSksDinilai, 2) : null,
            'per_semester' => $perSemester,
        ];
    }
}
