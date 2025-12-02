<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiants extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'date_de_naissance',
        'adresse',
        'phone',
        
    ];
}
