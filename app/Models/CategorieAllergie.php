<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CategorieAllergie extends Model
{
    use HasFactory;
    protected $table = 'categorie_allergies';
    protected $fillable = ['nom_categorie'];
}
