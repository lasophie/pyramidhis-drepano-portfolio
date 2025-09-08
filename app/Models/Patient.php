<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_dossier',
        'ordre',
        'mois',
        'annee',
        'personne_id',
        'origine_geographique',
        'numero_dossier_source',
        'date_inclusion',
        'type_sdm_id',
        'centre_suivi_id',
        'user_id'
    ];

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }
    public function admissions()
    {
        return $this->hasMany(Admission::class, 'patient_id', 'id');
    }
    public function parentPatients()
    {
        return $this->hasMany(ParentPatient::class, 'patient_id', 'id');
    }

    public function typeSdm()
    {
        return $this->belongsTo(TypeSdm::class, 'type_sdm_id');
    }

    public function centreSuivi()
    {
        return $this->belongsTo(CentreSuivi::class, 'centre_suivi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function allergies()
    {
        return $this->hasMany(PatientAllergie::class, 'patient_id');
    }
}
