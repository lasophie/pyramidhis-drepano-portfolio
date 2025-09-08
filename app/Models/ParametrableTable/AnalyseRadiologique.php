<?php

namespace App\Models\ParametrableTable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalyseRadiologique extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation'
    ];
}
