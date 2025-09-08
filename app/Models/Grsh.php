<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grsh extends Model
{
    use HasFactory;
    protected $table = 'grshs';
    protected $fillable = [
        'date_gsrh',
        'groupe_sanguin_id',
        'consultation_id',
        'user_id',
    ];
    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
