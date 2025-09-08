<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransfertConsultation extends Model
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
        'structure_sanitaire_id',
        'service_id',
    ];
}
