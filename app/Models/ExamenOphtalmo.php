<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenOphtalmo extends Model
{
    use HasFactory;
    protected $table = 'examen_ophtalmos';
    protected $fillable = [
        'date_ophtalmo',
        'resultat_ophtalmo',
        'conclusion_ophtalmo',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
