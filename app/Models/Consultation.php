<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $keyType = 'int';

    protected $fillable = [
        'heure',
        'date',
        'fait',
        'medecin_id',
        'admission_id',
        'circonstance_diagnostic_id',
        'autre_circonstance_diagnostic',
    ];

    public function constante()
    {
        return $this->hasOne(Constante::class);
    }

    public function bandelette()
    {
        return $this->hasOne(Bandelette::class);
    }
    public function diagnostic()
    {
        return $this->hasOne(ConsultationDiagnostic::class);
    }
    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }


    public function patient()
    {
        // Accecd patient avec admission
        return $this->hasOneThrough(Patient::class, Admission::class, 'id', 'id', 'admission_id', 'patient_id');
    }

    public function typeConsultation()
    {
        // Accecd patient avec admission
        return $this->hasOneThrough(TypeConsultation::class, Admission::class, 'id', 'id', 'admission_id', 'type_consultation_id');
    }

    public function ordonnancesMedicaments()
    {
        return $this->hasMany(OrdonnancesMedicament::class);
    }
    public function etatGeneral()
    {
        return $this->hasOne(EtatGeneral::class);
    }
    public function examenPhysique()
    {
        return $this->hasOne(ExamenPhysique::class);
    }

    public function hemogramme()
    {
        return $this->hasOne(Hemogramme::class);
    }

    public function electrophorese()
    {
        return $this->hasOne(Electrophorese::class);
    }
    public function grsh()
    {
        return $this->hasOne(Grsh::class);
    }
    public function transaminase()
    {
        return $this->hasOne(Transaminase::class);
    }
    public function microalbuminurie()
    {
        return $this->hasOne(Microalbuminurie::class);
    }
    public function ferritinemie()
    {
        return $this->hasOne(Ferritinemie::class);
    }
    public function examenophtalmo()
    {
        return $this->hasOne(ExamenOphtalmo::class);
    }
    public function examenradio()
    {
        return $this->hasMany(ExamenRadio::class);
    }
    public function antecedentcomplication()
    {
        return $this->hasMany(AntecedentComplication::class);
    }
}
