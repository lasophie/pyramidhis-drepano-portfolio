<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CentreSuiviSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('centre_suivis')->insert([

            [
                'nom_centre' => 'CERPAD',
                'telephone_pr_centre' => '338134516',
                'telephone_sec_centre' => '776543215',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_centre' => 'CNTS',
                'telephone_pr_centre' => '335423541',
                'telephone_sec_centre' => '703241212',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_centre' => 'USAID',
                'telephone_pr_centre' => '334527618',
                'telephone_sec_centre' => '763241234',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],






        ]);
    }
}
