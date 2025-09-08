<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allergie extends Model
{
    use HasFactory;
    protected $table = 'allergies';
    protected $fillable = ['nom_allergie', 'categorie_allergie_id', 'est_autre'];


    public function categorieAllergie()
    {
        return $this->belongsTo(CategorieAllergie::class, 'categorie_allergie_id');
    }
}
