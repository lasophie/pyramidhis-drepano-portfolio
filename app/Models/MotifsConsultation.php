<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotifsConsultation extends Model
{
    use HasFactory;
    protected $primaryKey = ['motif_id','consultation_id'];
    public $incrementing = false;

    protected $fillable = [
        'motif_id',
        'consultation_id',
    ];

}
