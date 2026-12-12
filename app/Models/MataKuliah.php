<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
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
}
