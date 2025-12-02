<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tableau_de_bord extends Model
{
    protected $table = 'tableaux_de_bord';
protected $fillable = [
        'nombre_etudiants',
        'nombre_cours',
        'revenu_total',
        'taux_reussite',
    ];
}
