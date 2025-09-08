<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dece extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'heure',
        'age',
        'lieu',
        'circonstances',
        'note',
        'patient_id'
    ];

}
