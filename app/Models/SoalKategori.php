<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoalKategori extends Model
{
    public function soals():HasMany
    {
        return $this -> hasMany(Soal::class,'soal_kategori_id');
    }

    public function jawabans(): HasMany
    {
        return $this -> hasMany(SoalJawaban::class);
    }

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'durasi_menit'
    ];
}
