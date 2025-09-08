<?php

namespace App\Models\ParametrableTable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batiment extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'localisation',
        'intitule',
        'description'
    ];
}
