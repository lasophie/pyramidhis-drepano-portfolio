<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('professions')->insert([
            [
                'designation' => 'Enseignant(e)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Commerçant(e)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Médecin',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Analyste programmeur',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Avocat(e)',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Éleveur',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Soudeur',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Développeur web',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'designation' => 'Coiffeur',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
// Voici une liste variée de professions réparties par secteur :

//  Secteur de la santé
// Médecin

// Infirmier / Infirmière

// Sage-femme

// Chirurgien

// Pharmacien

// Aide-soignant(e)

// Dentiste

// Kinésithérapeute

// Psychologue

//  Éducation et formation
// Enseignant(e)

// Professeur d’université

// Formateur / Formatrice

// Éducateur / Éducatrice spécialisé(e)

// Conseiller pédagogique

//  Technologies de l'information
// Développeur web

// Analyste programmeur

// Administrateur systèmes et réseaux

// Ingénieur logiciel

// Technicien informatique

// Data analyst

//  Droit et administration
// Avocat(e)

// Juge

// Greffier

// Notaire

// Secrétaire juridique

// Fonctionnaire

//  Art et culture
// Artiste peintre

// Musicien(ne)

// Architecte

// Photographe

// Graphiste

// Écrivain(e)

// BTP et artisanat
// Maçon

// Électricien

// Plombier

// Charpentier

// Mécanicien

// Soudeur

//  Commerce et services
// Vendeur / Vendeuse

// Caissier / Caissière

// Représentant commercial

// Coiffeur / Coiffeuse

// Serveur / Serveuse

// Barman / Barmaid

//  Transport et logistique
// Chauffeur

// Conducteur de train

// Pilote

// Logisticien

// Magasinier

// Livreur

//  Agriculture et environnement
// Agriculteur / Agricultrice

// Éleveur

// Forestier

// Technicien en environnement

// Pêcheur
