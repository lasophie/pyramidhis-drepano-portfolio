<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreSuivi extends Model
{
    use HasFactory;
    protected $table = 'centre_suivis';
    protected $fillable = [
        'nom_centre',
        'telephone_pr_centre',
        'telephone_sec_centre',
        'user_id'
    ];
}
