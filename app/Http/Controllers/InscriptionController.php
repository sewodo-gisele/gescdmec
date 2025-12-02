<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;

class InscriptionController extends Controller
{
    // Afficher le formulaire d'inscription
    public function index()
    
    {
        return view('components.inscription');
       
    }

    // Enregistrer une inscription dans la base
    public function store(Request $request)
    {
        // Validation des champs
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'date_de_naissance' => 'required|date',
            'niveaux' => 'required|string|max:100',
            'cours' => 'required|string'

        ]);

        // Enregistrement
        Inscription::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'phone' => $request->phone,
            'adresse' => $request->adresse,
            'date_de_naissance' => $request->date_de_naissance,
            'niveaux' => $request->niveaux,
            'cours' => $request->cours,
            
        ]);

        // Message + redirection
        return redirect()->back()->with('success', 'Inscription enregistrée avec succès !');
    }

    // Voir la liste des inscriptions
    public function liste()
    {
        $inscriptions = Inscription::all();
        return view('liste_inscriptions', compact('inscriptions'));
    }
}

