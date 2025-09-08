<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationDiagnostic extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_premiere_consultation',
        'specialiste_premiere_contact',
        'date_consultation_CITH',
        'date_confirmation_diagnostic',
        'delais_confirmation_diagnostic',
        'type_maladie_hereditaire',
        'taux_facteur_residuel',
        'severite_hemophilie',
        'severite_MvW',
        'date_bilan_de_confirmation',
        'age_au_diagnostic',
        'circonstance_diagnostic_id',
        'autre_circonstance_diagnostic',
        'patient_id',
        'siege_id',
        'type_manifestation_id',
        'consultation_id',
        'user_id'
    ];
        public function typeManifestation()
    {
        return $this->belongsTo(TypeManifestationHemoragique::class);
    }
        public function siege()
    {
        return $this->belongsTo(Siege::class);
    }
        public function circonstanceDiagnostic()
    {
        return $this->belongsTo(CirconstanceDiagnostic::class);
    }
}
