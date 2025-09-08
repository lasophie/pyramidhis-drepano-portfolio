<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaccinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vaccins')->insert([

            [
                'nom_vaccin' => 'Diphtérie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_vaccin' => 'Tétanos',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_vaccin' => 'Poliomyélite',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom_vaccin' => 'Coqueluche',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_vaccin' => 'BCG',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_vaccin' => 'Pneumocoque',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_vaccin' => 'Hépatite B',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_vaccin' => 'Hemophilus influenzae B',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nom_vaccin' => 'S. typhi (Salmonella typhi)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'nom_vaccin' => 'Méningocoque',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);
    }
}
