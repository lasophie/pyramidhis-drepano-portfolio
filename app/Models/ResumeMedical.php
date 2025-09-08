<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeMedical extends Model
{
    use HasFactory;
    protected $primaryKey = ['consultation_id'];
    public $incrementing = false;

    protected $fillable = [
        'consultation_id',
        'resume',
    ];
}
