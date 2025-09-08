<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientAllergie extends Model
{
    use HasFactory;
    protected $table = 'patient_allergies';
    protected $fillable = ['patient_id', 'allergie_id', 'details', 'user_id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function allergie()
    {
        return $this->belongsTo(Allergie::class, 'allergie_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
