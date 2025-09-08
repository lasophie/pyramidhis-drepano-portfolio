<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProtocoleOperatoire extends Model
{
    use HasFactory;
    protected $fillable = [
        'anesthesiste',
        'indication',
        'resultat_vpa_id',
        'compte_rendu',
        'soins_post_operatoire',
        'date',
        'heure',
        'check_list',
        'aides_operateurs',
        'complications',
        'medecin_id'

    ];
}
