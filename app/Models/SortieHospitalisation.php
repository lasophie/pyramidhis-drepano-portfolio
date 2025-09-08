<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SortieHospitalisation extends Model
{
    use HasFactory;
    protected $fillable = [

        'date_sortie',
        'resume_medical',
        'motif_sortie',
        'hospitalisaton_id',
        'medecin_id',
        'approbation_sortie',
        'major_id',

    ];
}
