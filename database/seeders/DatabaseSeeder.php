<?php

namespace Database\Seeders;

use App\Models\Personne;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PersonneSeeder::class,
            UtilisateurAdminSeeder::class,
            ProfessionSeeder::class,
            GroupeSanguinSeeder::class,
            TypeAdmissionSeeder::class,
            NationaliteActuelleSeeder::class,
            ServiceSeeder::class,
            EthnieSeeder::class,
            ScolariteSeeder::class,
            LienFamilialSeeder::class,
            //SiegeSeeder::class,
            TypeConsultationSeeder::class,
            //TypeManifestationHemoragiqueSeeder::class,
            CirconstanceDiagnosticSeeder::class,
            SituationMatrimoniale::class,
            RegimeMatrimoniale::class,
            TypeSdmSeeder::class,
            CentreSuiviSeeder::class,
            MaladieSeeder::class,
            ChirurgieSeeder::class,
            TraitementSeeder::class,
            VaccinSeeder::class,
            CategorieAllergieSeeder::class,
            AllergieSeeder::class,
            ComplicationSeeder::class,
        ]);
    }
}
