<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $table = 'inscriptions';

    protected $fillable = [
        'nom',
        'email',
        'phone',
        'adresse',
        'date_de_naissance',
        'cours',
        'niveaux',
    ];
}