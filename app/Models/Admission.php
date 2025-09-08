<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
            'motif',
            'duree_evolution_signes',
            'type_consultation_id',
            'heure',
            'date',
            'patient_id',
            'service_id',
            'type_admission_id',
    ];
        public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id'); 
    }
    public function typeConsultation()
    {
        return $this->belongsTo(TypeConsultation::class, 'type_consultation_id'); 
    }
    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'admission_id', 'id');
    }


}
