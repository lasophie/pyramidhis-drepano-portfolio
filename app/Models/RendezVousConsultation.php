<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVousConsultation extends Model
{
    use HasFactory;
    protected $primaryKey = ['consultation_id'];
    public $incrementing = false;

    protected $fillable = [
        'consultation_id',
        'motif',
        'date',
        'heure',
        'day_date_french',
        'rendezvous_delai_id',
        'vue',
    ];
}
