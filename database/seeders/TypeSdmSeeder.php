<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeSdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('type_sdms')->insert([

            [
                'nom_type_sdm' => 'SS',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_type_sdm' => 'SC',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_type_sdm' => 'S/β+',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_type_sdm' => 'S/β°',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],





        ]);
    }
}
