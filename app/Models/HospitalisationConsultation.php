<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalisationConsultation extends Model
{
    use HasFactory;
    protected $primaryKey = ['consultation_id'];
    public $incrementing = false;

    protected $fillable = [
        'consultation_id',
        'motif',
        'date_sortie_prevue',
        'heure',
        'day_date_french',
        'histoire_maladie',
        'examen_malade',
    ];
}
