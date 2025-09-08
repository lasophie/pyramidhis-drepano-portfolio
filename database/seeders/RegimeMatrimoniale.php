<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegimeMatrimoniale extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Regime_matrimoniales')->insert([

            [
                'designation' => 'Monogamie',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Polygamie (2 Femmes)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Polygamie (3 Femmes)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Polygamie (4 Femmes)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}

