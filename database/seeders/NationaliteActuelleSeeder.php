<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class NationaliteActuelleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nationalite_actuelles')->insert([

            [
                'designation' => 'Sénégalaise',
                'nom_pays' => 'Sénégal',
                'code_pays' => 'SN',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Mauritanienne',
                'nom_pays' => 'Mauritanie',
                'code_pays' => 'MR',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Maliènne',
                'nom_pays' => 'Mali',
                'code_pays' => 'ML',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Guinéenne',
                'nom_pays' => 'Guinée',
                'code_pays' => 'GN',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Gambienne',
                'nom_pays' => 'Gambie',
                'code_pays' => 'GM',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Bissau-Guinéenne',
                'nom_pays' => 'Guinée-Bissau',
                'code_pays' => 'GW',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Cap-Verdienne',
                'nom_pays' => 'Cap-Vert',
                'code_pays' => 'CV',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Burkinabè',
                'nom_pays' => 'Burkina Faso',
                'code_pays' => 'BF',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Ivoirienne',
                'nom_pays' => "Côte d'Ivoire",
                'code_pays' => 'CI',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Nigérienne',
                'nom_pays' => 'Niger',
                'code_pays' => 'NE',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Nigériane',
                'nom_pays' => 'Nigéria',
                'code_pays' => 'NG',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Togolaise',
                'nom_pays' => 'Togo',
                'code_pays' => 'TG',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Béninoise',
                'nom_pays' => 'Bénin',
                'code_pays' => 'BJ',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Sierra-Léonaise',
                'nom_pays' => 'Sierra Leone',
                'code_pays' => 'SL',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Libérienne',
                'nom_pays' => 'Libéria',
                'code_pays' => 'LR',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Française',
                'nom_pays' => 'France',
                'code_pays' => 'FR',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Espagnole',
                'nom_pays' => 'Espagne',
                'code_pays' => 'ES',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Portugaise',
                'nom_pays' => 'Portugal',
                'code_pays' => 'PT',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Italienne',
                'nom_pays' => 'Italie',
                'code_pays' => 'IT',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Allemande',
                'nom_pays' => 'Allemagne',
                'code_pays' => 'DE',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);
    }
}
