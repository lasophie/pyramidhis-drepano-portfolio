<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientsHabitudeVie extends Model
{
    use HasFactory;
    protected $primaryKey = ['habitude_vie_id','patient_id'];
    public $incrementing = false;

    protected $fillable = [
        'habitude_vie_id',
        'patient_id',
        'confirmation',
        'date_debut',
        'date_arret',
        'nbpaquets',
        'note_autres',
    ];
}

