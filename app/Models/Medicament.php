<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;
    protected $fillable=[
        "designation",
        "indication_therapeutique",
        "mise_en_garde",
        "adresse_fabriquant",
        "composition",
        "excipient_notoire",
        "voie_administration",
        "description",
        "tarif",
        "image"
    ];


}
