<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class ParentDrepano extends Model
{
    use HasFactory;
    protected $table = 'parent_drepanos';

    protected $fillable = [
        'patient_id',
        'personne_id',
        'user_id',
        'lien_familial_id',
        'type_sdm_id',
        'observations',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function personne()
    {
        return $this->belongsTo(personne::class);
    }

    public function lienFamilial()
    {
        return $this->belongsTo(LienFamilial::class, 'lien_familial_id');
    }

    public function TypeSdm()
    {
        return $this->belongsTo(TypeSdm::class, 'type_sdm_id');
    }
}
