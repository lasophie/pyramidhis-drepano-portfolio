<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedentTransfusion extends Model
{
    protected $table = 'antecedent_transfusions';

    protected $fillable = [
        'nb_transfusion',
        'date_derniere_transfusion',
        'transfusion_globules_rouges',
        'transfusion_plasma',
        'transfusion_plaquettes',
        'transfusion_sang_total',
        'transfusion_cryoprecipite',
        'note_antecedent_transfusion',
        'patient_id',
        'user_id',

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
