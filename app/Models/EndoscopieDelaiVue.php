<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndoscopieDelaiVue extends Model
{
    use HasFactory;
    protected $primaryKey = ['endoscopie_id','consultation_id'];
    public $incrementing = false;
    protected $fillable = ['endoscopie_id','consultation_id','vue'];
}
