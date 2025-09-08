<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iparent extends Model
{
    use HasFactory;

    protected $fillable = [
        'mere_id',
        'pere_id',
        'role',
        'profession',
        'patient_id',
    ];

}
