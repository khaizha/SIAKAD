<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwals';

    protected $fillable = [
        'kode_mk',
        'nidn',
        'kelas_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'tahun_ajaran',
    ];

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
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public function krsDetails(): HasMany
    {
        return $this->hasMany(KrsDetail::class, 'jadwal_id', 'id');
    }

    /**
     * Cek apakah jadwal ini beririsan waktu dengan jadwal lain
     * pada hari yang sama.
     */
    public function bentrokDengan(self $lain): bool
    {
        if ($this->hari !== $lain->hari) {
            return false;
        }

        $mulaiA = substr((string) $this->jam_mulai, 0, 5);
        $selesaiA = substr((string) $this->jam_selesai, 0, 5);
        $mulaiB = substr((string) $lain->jam_mulai, 0, 5);
        $selesaiB = substr((string) $lain->jam_selesai, 0, 5);

        return $mulaiA < $selesaiB && $selesaiA > $mulaiB;
    }
}
