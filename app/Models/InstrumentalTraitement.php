<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstrumentalTraitement extends Model
{
    use HasFactory;

    protected $fillable = [
        'note',
        'consultation_id'
    ];
}
