<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class UsersSeeder extends Seeder
{


    public function run(): void
    {

    $user=[
        [
        'username' => 'hengker',
        'email' => '1@gmail.com ',
        'nama_lengkap' => 'Hengker',
        'password'=> '1',
        'role'=> 'admin'
        ],
        [
        'username' => 'Mochi',
        'email' => '2@gmail.com ',
        'nama_lengkap' => 'Tony Falecio Farrel',
        'password'=> '2',
        'role'=> 'user'
        ],
        [
        'username' => 'asfasf',
        'email' => '3@gmail.com ',
        'nama_lengkap' => 'Hengker',
        'password'=> '3',
        'role'=> 'user'
        ],
    ];

        foreach($user as $x){
            User::create($x);
        }
    }
}
