<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeVpa extends Model
{
    use HasFactory;

    protected $fillable = [
        'observation',
        'diagnostic' ,
        'intervention_prevue',
        'consultation_id',
    ];
}
