<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntecedentSaignementPersonel extends Model
{
    use HasFactory;

    protected $fillable = [
        'saignement_anterieur',
        'type_1ere_saignement',
        'age_1ere_saignement',
        'age_1ere_saignement_articulaire',
        'patient_id',
        'consultation_id',
        'user_id'
    ];
}