<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieAllergieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categorie_allergies')->insert([

            [
                'nom_categorie' => 'Médicaments ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_categorie' => 'Produits sanguins',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_categorie' => 'Allergènes environnementaux ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_categorie' => 'Allergènes alimentaires ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_categorie' => 'Vaccins',
                'created_at' => now(),
                'updated_at' => now(),
            ],



        ]);
    }
}
