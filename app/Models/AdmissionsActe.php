<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionsActe extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'admissions_actes';

    /**
     * Indicates model primary keys.
     */
    protected $primaryKey = ['acte_id','admission_id'];
    public $incrementing = false;

    protected $fillable = [
        'acte_id',
        'admission_id',
    ];


}
