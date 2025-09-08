<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentGynecoObstetrical extends Model
{
    protected $table = 'antecedent_gyneco_obstetricals';

    protected $fillable = [
        'nb_grossesse',
        'parite',
        'nb_enfants_vivants',
        'nb_enfants_decedes',
        'nb_fausses_couches',
        'nb_avortements',
        'age_menarche',
        'patient_id',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
