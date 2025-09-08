<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatHemogramme extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'hemoglobines',
        'globules_blancs',
        'hematocrites',
        'plaquettes',
        'neutrophiles',
        'note',
    ];
}
