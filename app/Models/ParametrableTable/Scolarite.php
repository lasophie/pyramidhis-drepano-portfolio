<?php

namespace App\Models\ParametrableTable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scolarite extends Model
{
    use HasFactory;

    protected $fillable = [
        'niveau_etude',
        'langue_etude'
    ];
}
