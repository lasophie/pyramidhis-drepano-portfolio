<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatEndoscopie extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'endoscopie_id',
        'note',
    ];
}
