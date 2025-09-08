<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoinsHospitalisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'voie_administration',
        'frequence',
        'date_debut_application',
        'dosage',
        'duree',
        'motif',
        'note',
        'application',
        'medicament_id',
        'hospitalisation_id'
    ];
}
