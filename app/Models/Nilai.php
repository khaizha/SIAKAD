<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    /**
     * Konversi nilai huruf menjadi bobot.
     */
    public const BOBOT_HURUF = [
        'A' => 4.00,
        'A-' => 3.75,
        'B+' => 3.50,
        'B' => 3.00,
        'C' => 2.00,
        'D' => 1.00,
        'E' => 0.00,
    ];

    protected $table = 'nilais';

    protected $fillable = [
        'nim',
        'kode_mk',
        'krs_detail_id',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'nilai_huruf',
        'bobot',
    ];

    protected function casts(): array
    {
        return [
            'nilai_tugas' => 'float',
            'nilai_uts' => 'float',
            'nilai_uas' => 'float',
            'nilai_akhir' => 'float',
            'bobot' => 'float',
        ];
    }

    public static function hitungNilaiAkhir(
        float $tugas,
        float $uts,
        float $uas
    ): float {
        return round(
            (0.10 * $tugas) + (0.30 * $uts) + (0.60 * $uas),
            2
        );
    }

    public static function konversiHuruf(float $nilaiAkhir): string
    {
        return match (true) {
            $nilaiAkhir >= 80 => 'A',
            $nilaiAkhir >= 75 => 'A-',
            $nilaiAkhir >= 70 => 'B+',
            $nilaiAkhir >= 65 => 'B',
            $nilaiAkhir >= 55 => 'C',
            $nilaiAkhir >= 40 => 'D',
            default => 'E',
        };
    }

    public static function konversiBobot(float|string $nilai): float
    {
        if (is_string($nilai)) {
            return self::BOBOT_HURUF[$nilai] ?? 0.00;
        }

        return self::BOBOT_HURUF[
            self::konversiHuruf($nilai)
        ] ?? 0.00;
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function krsDetail(): BelongsTo
    {
        return $this->belongsTo(KrsDetail::class, 'krs_detail_id', 'id');
    }
}
