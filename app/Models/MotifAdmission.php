<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotifAdmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation',
        'admission_id',
    ];
}
