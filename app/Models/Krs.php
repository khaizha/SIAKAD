<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Krs extends Model
{
    protected $table = 'krs';

    protected $fillable = [
        'nim',
        'semester',
        'tahun_ajaran',
        'total_sks',
        'status',
        'catatan_wali',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'total_sks' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function details(): HasMany
    {
        return $this->hasMany(KrsDetail::class, 'krs_id', 'id');
    }

    public function bisaDiedit(): bool
    {
        return in_array($this->status, ['draft', 'ditolak'], true);
    }

    public function hitungUlangTotalSks(): int
    {
        $total = (int) $this->details()
            ->join('mata_kuliahs', 'mata_kuliahs.kode_mk', '=', 'krs_details.kode_mk')
            ->sum('mata_kuliahs.sks');

        $this->update(['total_sks' => $total]);

        return $total;
    }
}
