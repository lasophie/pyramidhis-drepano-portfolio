<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentMedicalfamilial extends Model
{
    protected $table = 'antecedent_medical_familials';

    protected $fillable = [
        'patient_id',
        'maladie_id',
        'user_id',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function maladie()
    {
        return $this->belongsTo(Maladie::class);
    }
}
