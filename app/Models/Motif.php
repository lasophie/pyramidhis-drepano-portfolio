<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motif extends Model
{
    use HasFactory;

    protected $fillable = ['designation'];

    public function consultation()
    {
        return $this->belongsToMany(Consultation::class);
    }

}
