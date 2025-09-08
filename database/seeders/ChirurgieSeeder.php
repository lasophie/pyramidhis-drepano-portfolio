<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChirurgieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chirurgies')->insert([

            [
                'nom_chirurgie' => 'Amygdalectomie ',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_chirurgie' => 'Cholécystectomie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_chirurgie' => 'Chirurgie orthopédique',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_chirurgie' => 'Splénectomie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_chirurgie' => 'Autres',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],



        ]);
    }
}
