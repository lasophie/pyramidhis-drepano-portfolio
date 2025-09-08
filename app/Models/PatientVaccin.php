<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientVaccin extends Model
{
    protected $table = 'patient_vaccins';

    protected $fillable = [


        'patient_id',
        'vaccin_id',
        'a_jour',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function vaccin()
    {
        return $this->belongsTo(Vaccin::class);
    }
}
