<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Constante extends Model
{
    use HasFactory;

    protected $fillable= [
        "poids",
        "taille",
        "temperature",
        "pression_arterielle_max",
        "pression_arterielle_min",
        "pouls",
        "frequence_respiratoire",
        "glycemie_capillaire",
        "consultation_id",
        "infirmier_id"
    ];
    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id'); 
    }

}
