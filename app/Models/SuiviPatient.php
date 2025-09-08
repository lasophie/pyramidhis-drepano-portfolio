<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuiviPatient extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'duree_hospitalisation',
        'deces',
        'complications',
        'precision',
    ];
}
