<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstrumentauxTraitement extends Model
{
    use HasFactory;

    protected $fillable = [
        'endoscopie_interventionnelle',
        'radiologie_interventionnelle',
        'cardiologie_interventionnelle',
        'autres_interventions',
        'consultation_id',

    ];
}
