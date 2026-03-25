<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoalJawaban extends Model
{
    protected $fillable = [
        'user_id',
        'soal_id',
        'soal_kategori_id',
        'jawaban_user',
        'is_correct'
    ];

    public function users() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function soals() : BelongsTo
    {
        return $this->belongsTo(Soal::class);
    }
    public function kategori() : BelongsTo
    {
        return $this->belongsTo(SoalKategori::class);
    }
}
