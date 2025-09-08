<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hemogramme extends Model
{
    use HasFactory;
    protected $table = 'hemogrammes';
    protected $fillable = [
        'date_hemogramme',
        'hb',
        'ccmh',
        'tcmh',
        'gr',
        'gb',
        'pnnva',
        'pnn',
        'vgm',
        'taux_reticylocytes',
        'pl',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
