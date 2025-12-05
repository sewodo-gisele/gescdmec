<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Etudiants;
use Illuminate\Http\Request;

class PaiementController extends Controller
{

    public function index()
    {
        $etudiants = Etudiants::all();
        $paiements = Paiement::with('etudiant')->get();
        return view('components.paiement', compact('etudiants', 'paiements'));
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
        $paiement = Paiement::create([
            'etudiant_id' => $validated['etudiant_id'],
            'methode' => $validated['methode'],
            'montant' => $validated['montant'],
            'date_paiement' => now(),
            'reference' => $reference,
        ]);

        // Rediriger vers la page de paiement avec message de succès
        return redirect()->route('components.paiement')->with('success', 'Paiement enregistré avec succès!');
    }

    public function recu($id)
    {
        $paiement = Paiement::with('etudiant')->findOrFail($id);
        return view('paiement.recu', compact('paiement'));
    }

    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->delete();
        return redirect()->route('components.paiement')->with('success', 'Paiement supprimé avec succès!');
    }
}
