<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentCvo extends Model
{
    protected $table = 'antecedent_cvos';

    protected $fillable = [
        'nb_cvo',
        'date_derniere_cvo',
        'note_antecedent_cvo',
        'patient_id',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
