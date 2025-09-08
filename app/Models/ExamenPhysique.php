<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenPhysique extends Model
{
    use HasFactory;
    protected $table = 'examen_physiques';
    protected $fillable = [
        'libelle',
        'consultation_id',
        'user_id',
    ];
}
