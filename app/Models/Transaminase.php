<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaminase extends Model
{
    use HasFactory;
    protected $table = 'transaminases';
    protected $fillable = [
        'date_transaminase',
        'asat',
        'alat',
        'consultation_id',
        'user_id',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
