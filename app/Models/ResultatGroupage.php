<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatGroupage extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'groupe_rhesus',
        'note',
    ];
}
