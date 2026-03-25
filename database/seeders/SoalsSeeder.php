<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Soal;

class SoalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
        {
            $faker = \Faker\Factory::create('id_ID');

            for ($i = 0; $i < 20; $i++) {
                Soal::create([
                    'soal_kategori_id' => rand(1, 3), // Acak kategori PU, PK, atau LBing
                    'soal' => $faker->sentence(15) . '?',
                    'jawaban_a' => $faker->word(),
                    'jawaban_b' => $faker->word(),
                    'jawaban_c' => $faker->word(),
                    'jawaban_d' => $faker->word(),
                    'jawaban_benar' => collect(['a', 'b', 'c', 'd'])->random(),
                ]);
            }
        }
}
