<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatIonogramme extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'val_na',
        'val_k',
        'val_cl',
        'note',
    ];
}
