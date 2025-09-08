<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([

            [
                'email' => 'admin@gmail.com',
                'password' => Hash::make('azertyuiop'),
                'type' => 3,
                'personne_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'secretaire@gmail.com',
                'password' => Hash::make('azertyuiop'),
                'type' => 1,
                'personne_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'medecin@gmail.com',
                'password' => Hash::make('azertyuiop'),
                'type' => 2,
                'personne_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);    
    }
}
