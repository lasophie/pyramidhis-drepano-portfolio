<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Electrophorese extends Model
{
    use HasFactory;
    protected $table = 'electrophoreses';
    protected $fillable = [
        'date_electrophorese',
        'hbs',
        'hbc',
        'hba1',
        'hba2',
        'hbf',
        'conclusion_electrophorese',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
