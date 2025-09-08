<?php

namespace App\Models\ParametrableTable;

use App\Models\Personne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adresse extends Model
{
    use HasFactory;

    protected $fillable = [
        'precision_adresse',
        'quartier',
        'village_ville',
        'commune',
        'region'
    ];
    public function personne()
    {
        return $this->hasOne(Personne::class, 'adresse_id', 'id');
    }
}