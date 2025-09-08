<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ferritinemie extends Model
{
    use HasFactory;
    protected $table = 'ferritinemies';
    protected $fillable = [
        'date_ferritinemie',
        'ferritine',
        'consultation_id',
        'user_id',

    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
