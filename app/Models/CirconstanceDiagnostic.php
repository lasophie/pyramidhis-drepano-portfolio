<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CirconstanceDiagnostic extends Model
{
    use HasFactory;

    protected $table = 'circonstance_diagnostics';
    protected $fillable = [
        'libelle'
    ];
}
