<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaladieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('maladies')->insert([

            [
                'nom_maladies' => 'Diabète',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_maladies' => 'Asthme',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_maladies' => 'HTA',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_maladies' => 'Drépanocytose',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            // [
            //     'nom_maladies' => 'Autres',
            //     'user_id' => 1,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ],



        ]);
    }
}
