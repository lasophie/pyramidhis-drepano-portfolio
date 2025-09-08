<?php

namespace App\Services;

use App\Models\ModcarvTable\PatientModcarv;
use Illuminate\Support\Facades\Auth;

class PatientService
{
    public function getAllPatients()
    {
        // Si l'utilisateur est authentifié
        if (Auth::check()) {
            $user = Auth::user();

            $patientModcarvs = $user->patientModcarvs()
                ->join('personnes', 'personnes.id', '=', 'patient_modcarvs.personne_id')
                ->orWhere(function ($query) {
                    $query->where('patient_modcarvs.user_id', '!=', null);
                })
                ->select(
                    'patient_modcarvs.id as patient_id',
                    'patient_modcarvs.*',
                    'personnes.nom',
                    'personnes.prenom',
                    'personnes.age',
                    'personnes.telephone_personnel',
                    'personnes.adresse',
                    'personnes.sexe',
                )
                ->orderByRaw('patient_id DESC')
                ->get();

            return (object)[
                'isSuccess' => true,
                'data' => $patientModcarvs
            ];
        }

        // Si l'utilisateur n'est pas connecté
        return (object)[
            'isSuccess' => false,
            'data' => [],
            'message' => 'Utilisateur non authentifié.'
        ];
    }

    public function getPatientById($id)
    {
        return PatientModcarv::with('personne')->findOrFail($id);
    }
}
