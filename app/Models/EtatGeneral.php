<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtatGeneral extends Model
{
    use HasFactory;
    protected $table = 'etat_generals';
    protected $fillable = [
        'paleur',
        'icteur',
        'cvo',
        'fievre',
        'splenomegalie',
        'hepatomegalie',
        "consultation_id",
        'user_id',
    ];
}
