<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdonnancesMedicament extends Model
{
    use HasFactory;
    protected $fillable = [
        'medicament',
        'forme',
        'quantite',
        'posologie',
        'duree_traitement',
        "consultation_id",
        'user_id',
    ];
}
