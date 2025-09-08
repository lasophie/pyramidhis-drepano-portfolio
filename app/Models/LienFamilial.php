<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LienFamilial extends Model
{
    use HasFactory;
    protected $fillable = [
        'libelle',
    ];
    public function parentPatients()
    {
        return $this->hasMany(ParentPatient::class, 'lien_familial_id', 'id');
    }
}
