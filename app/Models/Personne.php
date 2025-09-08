<?php

namespace App\Models;

use Carbon\Carbon;

use App\Models\ParametrableTable\Adresse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'age',
        'sexe',
        'date_naissance',
        'lieu_naissance',
        'fax',
        'email',
        'telephone_personnel',
        'telephone_secondaire',
        'nationalite_actuelle_id',
        'profession_id',
        'ethnie_id',
        'race_id',
        'situation_matrimoniale_id',
        'regime_matrimoniale_id',
        'adresse_id',
        'groupe_sanguin_id',
        'cni',
    ];

    public function patient()
    {
        return $this->hasOne(Patient::class, 'personne_id', 'id');
    }
    public function patientParents()
    {
        return $this->hasMany(ParentPatient::class, 'personne_id', 'id');
    }
    public function adresse()
    {
        return $this->belongsTo(Adresse::class, 'adresse_id');
    }

    public function groupeSanguin()
    {
        return $this->belongsTo(GroupeSanguin::class, 'groupe_sanguin_id');
    }


    public function getAgeAttribute()
    {
        return $this->date_naissance
            ? Carbon::parse($this->date_naissance)->age
            : $this->attributes['age'];
    }
}
