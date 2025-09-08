<?php

namespace App\Models\ParametrableTable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NationaliteActuelle extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation',
        'nom_pays',
        'code_pays'
    ];

}
