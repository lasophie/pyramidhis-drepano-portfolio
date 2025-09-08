<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosticHemorragique extends Model
{
    use HasFactory;

    protected $primaryKey = ['diagnostic_id','hemorragie_id'];
    public $incrementing = false;

    protected $fillable = [
        'diagnostic_id',
        'hemorragie_id',
        'siege_id',
    ];
}
