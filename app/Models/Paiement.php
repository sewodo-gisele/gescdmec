<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $fillable = [
        'etudiant_id',
        'methode',
        'montant',
        'date_paiement',
        'reference',
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiants::class, 'etudiant_id');
    }
}
