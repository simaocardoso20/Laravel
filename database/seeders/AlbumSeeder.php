<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlbumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void

{
    // Desativa foreign keys temporariamente
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    // Limpa a tabela antes de inserir
    DB::table('albums')->truncate();

    // Reativa foreign keys
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    // Inserir álbuns
    DB::table('albums')->insert([
         [
            'band_id' => 1,
            'name' => 'Nevermind',
            'image' => 'images/albums/nevermind.jpg',
            'release_date' => '1991-09-24',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'band_id' => 2,
            'name' => 'Pearl Jam',
            'image' => 'images/albums/vitalogy.jpg',
            'release_date' => '1994-11-22',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'band_id' => 3,
            'name' => 'Spheres',
            'image' => 'images/albums/MusicOfTheSpheres.jpg',
            'release_date' => '2021-10-15',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'band_id' => 4,
            'name' => 'Morning Glory',
            'image' => 'images/albums/MorningGlory.jpg',
            'release_date' => '1995-10-02',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}

}
