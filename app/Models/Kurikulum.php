<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kurikulum extends Model
{
    protected $table = 'kurikulums';

    protected $fillable = [
        'kode_kurikulum',
        'nama_kurikulum',
        'tahun_mulai',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function mahasiswas(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'kurikulum_id', 'id');
    }

    public function mataKuliahs(): HasMany
    {
        return $this->hasMany(MataKuliah::class, 'kurikulum_id', 'id');
    }
}
