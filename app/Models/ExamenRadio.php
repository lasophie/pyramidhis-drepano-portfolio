<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenRadio extends Model
{
    use HasFactory;
    protected $table = 'examen_radios';
    protected $fillable = [
        'nom_radio',
        'siege_radio',
        'date_radio',
        'resultat_radio',
        'conclusion_radio',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
