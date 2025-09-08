<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScolariteSeeder extends Seeder
{
       public function run(): void
    {
        DB::table('scolarites')->insert([
            
            [
                'niveau_etude' => 'Non Scolarisé',
                'langue_etude' => '',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'Primaire',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'Collége',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'Lycée',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'License',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'Master',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'niveau_etude' => 'Doctorat',
                'langue_etude' => 'Français',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
