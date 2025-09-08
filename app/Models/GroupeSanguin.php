<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupeSanguin extends Model
{
    use HasFactory;

    protected $table = 'groupe_sanguins';

    protected $fillable = ['designation', 'groupe', 'rhesus', 'user_id'];
}
