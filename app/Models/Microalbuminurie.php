<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Microalbuminurie extends Model
{
    use HasFactory;
    protected $table = 'microalbuminuries';
    protected $fillable = [
        'date_microalbuminurie',
        'uree',
        'creatine',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
