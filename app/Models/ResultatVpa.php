<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatVpa extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_vpa',
        'type_intervention',
        'demande_vpa_id',
        'aptitude'
    ];
}
