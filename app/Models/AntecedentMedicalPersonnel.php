<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentMedicalPersonnel extends Model
{
    protected $table = 'antecedent_medical_personnels';

    protected $fillable = [
        'date_diagnostic',
        'annee_diagnostic',
        'age_diagnostic',
        'preuve',
        'patient_id',
        'maladie_id',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function maladie()
    {
        return $this->belongsTo(Maladie::class);
    }
}
