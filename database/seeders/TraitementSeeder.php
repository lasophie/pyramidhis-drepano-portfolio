<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TraitementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('traitements')->insert([

            [
                'nom_traitement' => 'Antibioprophylaxie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_traitement' => 'Hydroxyurée',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_traitement' => 'Tramadol',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_traitement' => 'Morphine',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_traitement' => 'Chélateurs du fer',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_traitement' => 'Transfusions',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_traitement' => 'Echanges transfusionnels',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_traitement' => 'Splénectomie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_traitement' => 'Cholécystectomie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_vaccin' => 'Autres',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
