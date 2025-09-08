<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentPatient extends Model
{
    use HasFactory;
    public $incrementing = false;

    protected $fillable = [
        'personne_id',
        'patient_id',
        'lien_familial_id',
    ];
    public function personne()
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
    public function lienFamilial()
    {
        return $this->belongsTo(LienFamilial::class, 'lien_familial_id');
    }
}
