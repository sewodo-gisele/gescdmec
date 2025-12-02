<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Connexion extends Model
{
    protected $fillable = [
        'nom',
        'mot_de_passe',
    ];
}
