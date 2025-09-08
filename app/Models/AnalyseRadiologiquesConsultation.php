<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalyseRadiologiquesConsultation extends Model
{
    use HasFactory;

    protected $primaryKey = ['analyse_radiologique_id','consultation_id'];
    public $incrementing = false;
    protected $fillable = [
        'analyse_radiologique_id',
        'consultation_id',

    ];
}
