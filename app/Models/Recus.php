<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recu extends Model
{
    protected $table = 'recus';
    protected  $fillable = [
        'nom_etudiant',
        'montant_paye',
        'date_paiement',
        'mode_paiement',
        'reference_transaction',
    ];
}
