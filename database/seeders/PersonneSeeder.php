<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('personnes')->insert([

            [
                'nom' => 'DEV',
                'prenom' => 'SIMENS',
                'telephone_personnel' => '775708807',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'SECRETAIRE',
                'prenom' => 'SIMENS',
                'telephone_personnel' => '775708807',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'MEDECIN',
                'prenom' => 'SIMENS',
                'telephone_personnel' => '775708807',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);    
    }
}
