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
}
