<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KrsDetail extends Model
{
    protected $table = 'krs_details';

    protected $fillable = [
        'krs_id',
        'jadwal_id',
        'kode_mk',
    ];

    public function krs(): BelongsTo
    {
        return $this->belongsTo(Krs::class, 'krs_id', 'id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function nilai(): HasOne
    {
        return $this->hasOne(Nilai::class, 'krs_detail_id', 'id');
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'krs_detail_id', 'id');
    }
}
