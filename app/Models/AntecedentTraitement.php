<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentTraitement extends Model
{
    protected $table = 'antecedent_traitements';

    protected $fillable = [
        'patient_id',
        'traitement_id',
        'autre_antecedent_traitement',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function traitement()
    {
        return $this->belongsTo(Traitement::class);
    }
}
