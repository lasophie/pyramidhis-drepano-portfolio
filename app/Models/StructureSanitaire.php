<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StructureSanitaire extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'directeur',
        'adresse',
        'fax',
        'telephone',
        'departement_id'
    ];
}
