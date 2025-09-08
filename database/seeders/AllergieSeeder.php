<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AllergieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('allergies')->insert([

            /**
             * Catégorie Médicaments.
             */

            [

                'nom_allergie' => 'Paracétamol ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Morphine/Opioïdes ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_allergie' => 'Pénicilline ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_allergie' => 'Céphalosporines ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Hydroxyurée (Hydrea/Siklos) ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Anticoagulants/Anti-agrégants ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Produits de contraste iodés ',
                'categorie_allergie_id' => 1,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Autre médicament ',
                'categorie_allergie_id' => 1,
                'est_autre' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            /**
             * Catégorie Produits Sanguins
             */

            [
                'nom_allergie' => 'Réaction aux transfusions sanguines ',
                'categorie_allergie_id' => 2,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Allo-immunisation ',
                'categorie_allergie_id' => 2,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            /**
             * Catégorie Allergènes environnementaux 
             */

            [
                'nom_allergie' => 'Pollen ',
                'categorie_allergie_id' => 3,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Poussières ',
                'categorie_allergie_id' => 3,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Moisissures ',
                'categorie_allergie_id' => 3,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Sensibilité au froid ',
                'categorie_allergie_id' => 3,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            /**
             * Catégorie Allergènes alimentaires 
             */

            [
                'nom_allergie' => 'Arachides ',
                'categorie_allergie_id' => 4,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Fruits de mer ',
                'categorie_allergie_id' => 4,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Gluten ',
                'categorie_allergie_id' => 4,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Lait ',
                'categorie_allergie_id' => 4,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Autre aliment ',
                'categorie_allergie_id' => 4,
                'est_autre' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            /**
             * Catégorie Vaccins
             */

            [
                'nom_allergie' => 'Vaccin antipneumococcique ',
                'categorie_allergie_id' => 5,
                'est_autre' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_allergie' => 'Autres composants vaccinaux ',
                'categorie_allergie_id' => 5,
                'est_autre' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);
    }
}
