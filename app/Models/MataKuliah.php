<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliahs';

    protected $primaryKey = 'kode_mk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_mk',
        'kurikulum_id',
        'nama_mk',
        'sks',
        'semester',
        'program_studi',
        'kategori',
    ];

    public function kurikulum(): BelongsTo
    {
        return $this->belongsTo(Kurikulum::class, 'kurikulum_id', 'id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'kode_mk', 'kode_mk');
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'kode_mk', 'kode_mk');
    }
}
