<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeSdm extends Model
{
    use HasFactory;
    protected $table = 'type_sdms';
    protected $fillable = ['nom_type_sdm'];
}
