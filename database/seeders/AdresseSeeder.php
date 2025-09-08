<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdresseSeeder extends Seeder
{
       public function run(): void
    {
        DB::table('adresses')->insert([

            [
                'precision_adresse' => 'Isra',
                'quartier' => 'Medina Course',
                'village_ville' => 'Saint-Louis',
                'commune' => 'Saint-Louis',
                'region' => 'Saint-Louis',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'precision_adresse' => 'Deux voie Notaire',
                'quartier' => 'Sam-Notaire',
                'village_ville' => 'Guediawaye',
                'commune' => 'Guediawaye',
                'region' => 'Dakar',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'precision_adresse' => 'Salsalbe',
                'quartier' => 'Salsalbe',
                'village_ville' => 'Pete Djery',
                'commune' => 'Pete-Djery',
                'region' => 'Saint-Louis',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'precision_adresse' => 'Bambeye',
                'quartier' => 'Campus 2',
                'village_ville' => 'Bambeye Tah',
                'commune' => 'Bambeye',
                'region' => 'Diourbel',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]

        ]);
    }
}