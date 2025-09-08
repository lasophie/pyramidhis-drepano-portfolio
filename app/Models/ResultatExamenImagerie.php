<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatExamenImagerie extends Model
{
    use HasFactory;

    protected $fillable = [
        'analyse_radiologique_id',
        'consultation_id',
        'note',
    ];
}
