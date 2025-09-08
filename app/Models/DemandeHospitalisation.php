<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeHospitalisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'motif',
        'date_demande',
        'date_sortie_prevue',
        'acceptation_demande',
        'major_id',
        'consultation_id',
    ];


}
