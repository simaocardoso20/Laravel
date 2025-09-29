<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desativa foreign keys temporariamente
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Limpa a tabela antes de inserir
        DB::table('bands')->truncate();

        // Reativa foreign keys
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Inserir bandas
        DB::table('bands')->insert([
            [
                'name' => 'Nirvana',
                'photo' => 'images/bands/nirvana.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pearl Jam',
                'photo' => 'images/bands/pearl_jam.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Coldplay',
                'photo' => 'images/bands/coldplay.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Oasis',
                'photo' => 'images/bands/oasis.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
