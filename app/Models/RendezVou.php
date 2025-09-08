<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVou extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'heure',
        'rv_motif_id',
        'patient_id',
        'day_date_french',
    ];
}
