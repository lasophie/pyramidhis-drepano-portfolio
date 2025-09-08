<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExplorationFonctionnellesConsultation extends Model
{
    use HasFactory;
    protected $primaryKey = ['exploration_fonctionnelle_id','consultation_id'];
    public $incrementing = false;
    protected $fillable = ['exploration_fonctionnelle_id','consultation_id'];
}
