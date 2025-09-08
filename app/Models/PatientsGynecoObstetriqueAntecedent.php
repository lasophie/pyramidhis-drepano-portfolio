<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientsGynecoObstetriqueAntecedent extends Model
{
    use HasFactory;
    protected $primaryKey = ['gyneco_obstetrique_antecedent_id','patient_id'];
    public $incrementing = false;

    protected $fillable = [
        'gyneco_obstetrique_antecedent_id',
        'patient_id',
        'confirmation',
        'duree',
        'regularite',
        'dysmenorrhee',
        'note'
    ];

}
