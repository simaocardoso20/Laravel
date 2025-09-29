<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       
       
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); 
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); 
 
// Limpa a tabela de usuários antes de inserir
        DB::table('users')->truncate();

        DB::table('users')->insert([
            [
                'name' => 'admin1',
                'email' => 'admin1@email.com',
                'password' => Hash::make('admin1'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'user1',
                'email' => 'user1@email.com',
                'password' => Hash::make('user1'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
