<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        $rekap = $this->rekapHasilStudi();

        return [
            'total_sks_diambil' => $rekap['total_sks_diambil'],
            'total_sks_dinilai' => $rekap['total_sks_dinilai'],
            'total_mutu' => $rekap['total_mutu'],
            'jumlah_mk' => $rekap['jumlah_mk'],
            'ipk' => $rekap['ipk'],
            'per_semester' => array_map(
                fn (array $semester): array => [
                    'semester' => $semester['semester'],
                    'tahun_ajaran' => $semester['tahun_ajaran'],
                    'sks_diambil' => $semester['sks_diambil'],
                    'ips' => $semester['ips'],
                ],
                $rekap['per_semester'],
            ),
        ];
    }

    /**
     * Rekap lengkap KHS dan nilai per semester beserta perhitungan otomatis IPS dan IPK.
     *
     * @return array{
     *     total_sks_diambil: int,
     *     total_sks_dinilai: int,
     *     total_sks_lulus: int,
     *     total_mutu: float,
     *     jumlah_mk: int,
     *     ipk: float|null,
     *     per_semester: list<array{
     *         semester: int,
     *         tahun_ajaran: string,
     *         sks_diambil: int,
     *         sks_dinilai: int,
     *         sks_lulus: int,
     *         total_mutu: float,
     *         ips: float|null,
     *         ipk_kumulatif: float|null,
     *         items: list<array{
     *             kode_mk: string,
     *             nama_mk: string,
     *             sks: int,
     *             kategori: string,
     *             dosen: string,
     *             nilai_tugas: float|null,
     *             nilai_uts: float|null,
     *             nilai_uas: float|null,
     *             nilai_akhir: float|null,
     *             nilai_huruf: string|null,
     *             bobot: float|null,
     *             mutu: float|null,
     *             sudah_dinilai: bool
     *         }>
     *     }>
     * }
     */
    public function rekapHasilStudi(): array
    {
        $krsDisetujui = $this->krs()
            ->where('status', 'disetujui')
            ->with([
                'details' => fn ($query) => $query->orderBy('kode_mk'),
                'details.mataKuliah',
                'details.jadwal.dosen',
                'details.nilai',
            ])
            ->orderBy('semester')
            ->get();

        $totalSksDinilai = 0;
        $totalSksLulus = 0;
        $totalMutu = 0.0;
        $jumlahMkDinilai = 0;

        $perSemester = $krsDisetujui
            ->groupBy('semester')
            ->map(function ($barisKrs, $semester) use (&$totalSksDinilai, &$totalSksLulus, &$totalMutu, &$jumlahMkDinilai): array {
                $semester = (int) $semester;
                $sksDinilaiSemester = 0;
                $sksLulusSemester = 0;
                $mutuSemester = 0.0;
                $items = [];

                foreach ($barisKrs as $krs) {
                    foreach ($krs->details as $detail) {
                        $mk = $detail->mataKuliah;
                        $nilai = $detail->nilai;
                        $sks = (int) ($mk?->sks ?? 0);
                        $sudahDinilai = $nilai !== null && filled($nilai->nilai_huruf);
                        $bobot = $sudahDinilai ? (float) $nilai->bobot : null;
                        $mutu = $sudahDinilai ? round($sks * $bobot, 2) : null;

                        if ($sudahDinilai) {
                            $sksDinilaiSemester += $sks;
                            $mutuSemester += $sks * $bobot;
                            $totalSksDinilai += $sks;
                            $totalMutu += $sks * $bobot;
                            $jumlahMkDinilai++;

                            if ($nilai->nilai_huruf !== 'E') {
                                $sksLulusSemester += $sks;
                                $totalSksLulus += $sks;
                            }
                        }

                        $items[] = [
                            'kode_mk' => $detail->kode_mk,
                            'nama_mk' => $mk?->nama_mk ?? $detail->kode_mk,
                            'sks' => $sks,
                            'kategori' => $mk?->kategori ?? 'Wajib',
                            'dosen' => $detail->jadwal?->dosen?->nama ?? '-',
                            'nilai_tugas' => $sudahDinilai ? (float) $nilai->nilai_tugas : null,
                            'nilai_uts' => $sudahDinilai ? (float) $nilai->nilai_uts : null,
                            'nilai_uas' => $sudahDinilai ? (float) $nilai->nilai_uas : null,
                            'nilai_akhir' => $sudahDinilai ? (float) $nilai->nilai_akhir : null,
                            'nilai_huruf' => $sudahDinilai ? $nilai->nilai_huruf : null,
                            'bobot' => $bobot,
                            'mutu' => $mutu,
                            'sudah_dinilai' => $sudahDinilai,
                        ];
                    }
                }

                usort($items, fn (array $a, array $b): int => strcmp($a['kode_mk'], $b['kode_mk']));

                return [
                    'semester' => $semester,
                    'tahun_ajaran' => $barisKrs->pluck('tahun_ajaran')->unique()->implode(', '),
                    'sks_diambil' => (int) $barisKrs->sum('total_sks'),
                    'sks_dinilai' => $sksDinilaiSemester,
                    'sks_lulus' => $sksLulusSemester,
                    'total_mutu' => round($mutuSemester, 2),
                    'ips' => $sksDinilaiSemester > 0 ? round($mutuSemester / $sksDinilaiSemester, 2) : null,
                    'ipk_kumulatif' => $totalSksDinilai > 0 ? round($totalMutu / $totalSksDinilai, 2) : null,
                    'items' => $items,
                ];
            })
            ->values()
            ->all();

        return [
            'total_sks_diambil' => (int) $krsDisetujui->sum('total_sks'),
            'total_sks_dinilai' => $totalSksDinilai,
            'total_sks_lulus' => $totalSksLulus,
            'total_mutu' => round($totalMutu, 2),
            'jumlah_mk' => $jumlahMkDinilai,
            'ipk' => $totalSksDinilai > 0 ? round($totalMutu / $totalSksDinilai, 2) : null,
            'per_semester' => $perSemester,
        ];
    }
}
