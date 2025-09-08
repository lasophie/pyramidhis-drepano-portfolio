<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complication extends Model
{
    use HasFactory;
    protected $table = 'complications';
    protected $fillable = ['nom_complication', 'type_complication',];
}
