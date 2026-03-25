<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Soal extends Model
{
    public function kategori(): BelongsTo
    {
        // Gunakan nama kolom FK yang sesuai dengan migrasi/DB
        return $this->belongsTo(SoalKategori::class, 'soal_kategori_id');
    }

    public function jawabans(): HasMany
    {
        return $this->hasMany(soalJawaban::class, 'soal_id');
    }

    protected $fillable = [
        // Harus cocok dengan nama input / kolom di database
        'soal_kategori_id',
        'soal',
        'jawaban_a',
        'jawaban_b',
        'jawaban_c',
        'jawaban_d',
        'jawaban_benar',
    ];
}
