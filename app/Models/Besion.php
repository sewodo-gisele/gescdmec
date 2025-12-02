<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Besion extends Model
{
    protected $table = 'besions';
    protected $fillable = [
        'description',
        'priorite',
        'date_limite',
    ];
}
