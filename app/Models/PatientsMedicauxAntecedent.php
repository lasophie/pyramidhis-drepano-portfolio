<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientsMedicauxAntecedent extends Model
{
    use HasFactory;
    protected $primaryKey = ['medicaux_antecedent_id','patient_id'];
    public $incrementing = false;

    protected $fillable = [
        'medicaux_antecedent_id',
        'patient_id',
        'note',

    ];
}
