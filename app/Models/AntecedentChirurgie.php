<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentChirurgie extends Model
{
    protected $table = 'antecedent_chirurgies';

    protected $fillable = [
        'date_chirurgie',
        'patient_id',
        'chirurgie_id',
        'autre_antecedent_chirurgie',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function chirurgie()
    {
        return $this->belongsTo(Chirurgie::class);
    }
}
