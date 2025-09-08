<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChirurgicalTraitement extends Model
{
    use HasFactory;

    protected $fillable = [
        'note',
        'consultation_id'
    ];
}
