<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\DocBlock\Tags\Uses;

class Mahasiswa extends Model
{
    
    protected $fillable = ['user_id','nama', 'tanggal_lahir', 'alamat', 'jurusan', 'no_ujian'];
    protected $table = 'Mahasiswa';
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
    protected $primaryKey = 'user_id';
    public function users(){
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Generate nomor ujian unik dengan format U0001-U9999
     * @return string
     */
    public static function generateNoUjian()
    {
        $counter = 1;
        
        while ($counter <= 9999) {
            $noUjian = 'U' . str_pad($counter, 4, '0', STR_PAD_LEFT);
            
            // Cek apakah nomor ujian sudah digunakan
            if (!Mahasiswa::where('no_ujian', $noUjian)->exists()) {
                return $noUjian;
            }
            
            $counter++;
        }
        
        // Jika semua nomor habis (tidak seharusnya terjadi)
        throw new \Exception('Nomor ujian sudah penuh, tidak dapat membuat nomor baru.');
    }
}
