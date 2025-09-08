<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentHospitalisation extends Model
{
    protected $table = 'antecedent_hospitalisations';

    protected $fillable = [
        'nb_hospitalisation',
        'date_derniere_hospitalisation',
        'note_antecedent_hospitalisation',
        'patient_id',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
