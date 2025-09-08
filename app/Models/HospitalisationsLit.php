<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalisationsLit extends Model
{
    use HasFactory;

    protected $primaryKey = ['date_liberation','lit_id','hospitalisation_id'];
    public $incrementing = false;

    protected $fillable = [
        'date_liberation',
        'major_id',
        'lit_id',
        'hospitalisation_id'
    ];
}
