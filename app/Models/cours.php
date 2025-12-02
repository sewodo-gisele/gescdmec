<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cours extends Model
{
    protected $table = 'cours';
    protected $fillable = [
        'titre',
        'description',
        'duree',
        'niveau',
    ];
}
