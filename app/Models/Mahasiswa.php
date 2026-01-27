<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['username', 'email', 'jurusan', 'password'];
    protected $hidden = ['password']; // Agar password tidak muncul saat ditarik datanya
}
