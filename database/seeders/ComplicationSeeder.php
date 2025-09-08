<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('complications')->insert([

            [
                'nom_complication' => 'Crise vaso-occlusive ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Syndrome thoracique aigu ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'AVC ischémique ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'AVC hémorragique ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Infection bactérienne sévère ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Séquestration splénique ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Priapisme aigu ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Crise hémolytique ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Crise aplasique ',
                'type_complication' => 'aiguee',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Anémie chronique ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Ulcères des membres inférieurs ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Rétinopathie drépanocytaire ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Néphropathie drépanocytaire ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Lithiase biliaire ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Ostéonécrose ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Déformations osseuses ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Hypertension pulmonaire ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Cardiomyopathie ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Troubles de croissance ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_complication' => 'Surcharge en fer ',
                'type_complication' => 'chronique',
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);
    }
}
