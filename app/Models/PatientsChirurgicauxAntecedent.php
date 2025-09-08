<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientsChirurgicauxAntecedent extends Model
{
    use HasFactory;
    protected $primaryKey = ['chirurgicaux_antecedent_id','patient_id'];
    public $incrementing = false;

    protected $fillable = [
        'chirurgicaux_antecedent_id',
        'patient_id',
        'note',
    ];
}
