<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilUjian extends Model
{
    protected $table = 'hasil_jawabans';
    protected $fillable = [
        'user_id',
        'nilai_pu',
        'nilai_pk',
        'nilai_lbing',
        'nilai_akhir',
        'status'
    ];

    /**
     * Relasi balik ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Booted function: Menghitung nilai_akhir otomatis sebelum data disimpan
     */
    protected static function booted()
    {
        static::saving(function ($model) {
            if ($model->nilai_pu === null || $model->nilai_pk === null || $model->nilai_lbing === null) {
                $model->nilai_akhir = null;
                return;
            }

            $total = $model->nilai_pu + $model->nilai_pk + $model->nilai_lbing;
            $model->nilai_akhir = $total / 3;
        });
    }
}
