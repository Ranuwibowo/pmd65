<?php

namespace Database\Seeders;

use App\Models\SoalKategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SoalKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'PU',
                'deskripsi' => 'Pengetahuan Umum',
                'durasi_menit' => 20,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'PK',
                'deskripsi' => 'Penalaran Kuantitatif',
                'durasi_menit' => 45,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'LBing',
                'deskripsi' => 'Literasi Bahasa Inggris',
                'durasi_menit' => 20,
                'is_active' => true,
            ],
        ];

        foreach ($kategoris as $kategori) {
            SoalKategori::create($kategori);
        }
    }
}
