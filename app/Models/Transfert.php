<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfert extends Model
{
    use HasFactory;
    protected $fillable =[
        "motif",
        "date",
        "consultation_id",
        "medecin_id",
        "structure_sanitaire_id",
        "service_id"
    ];
}
