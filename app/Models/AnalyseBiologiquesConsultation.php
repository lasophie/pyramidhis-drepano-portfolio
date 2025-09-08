<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalyseBiologiquesConsultation extends Model
{
    use HasFactory;
    protected $primaryKey = ['analyse_biologique_id','consultation_id'];
    public $incrementing = false;
    protected $fillable = [
        'analyse_biologique_id',
        'consultation_id',
    ];
}
