<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicesEmploye extends Model
{
    use HasFactory;
    protected $primaryKey = ['service_id','employe_id'];
    public $incrementing = false;
    protected $fillable = ['service_id','employe_id'];
}
