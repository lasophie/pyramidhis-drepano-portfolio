<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntecedentComplication extends Model
{
    use HasFactory;
    protected $table = 'antecedent_complications';

    protected $fillable = [
        'date_complication',
        'consultation_id',
        'complication_id',
        'user_id',

    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }

    public function complication()
    {
        return $this->belongsTo(Complication::class);
    }
}
