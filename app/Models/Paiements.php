<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiements extends Model
{
    protected $table = 'paiements';
     protected $fillable = [
        'etudiant_id',
        'methode',
        'montant',
    ];
}
