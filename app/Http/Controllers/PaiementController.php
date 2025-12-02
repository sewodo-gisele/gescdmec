<?php

namespace App\Http\Controllers;

use App\Models\Paiements;
use App\Models\Etudiants;
use Illuminate\Http\Request;

class PaiementController extends Controller
{

    public function index()
    {
        $etudiants = Etudiants::all();
        return view('components.paiement', compact('etudiants'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'methode' => 'required|string',
            'montant' => 'required|numeric|min:1',
        ]);

        // Générer une référence unique
        $reference = 'REC-' . strtoupper(uniqid());

        // Enregistrer le paiement
        $paiement = Paiements::create([
            'etudiant_id' => $validated['etudiant_id'],
            'methode' => $validated['methode'],
            'montant' => $validated['montant'],
            'date_paiement' => now(),
            'reference' => $reference,
        ]);

        // Rediriger vers la page du reçu
        return redirect()->route('paiement.recu', $paiement->id);
    }

    public function recu($id)
    {
        $paiement = Paiements::with('etudiant')->findOrFail($id);
        return view('paiement.recu', compact('paiement'));
    }
}
