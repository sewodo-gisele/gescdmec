<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConnexionController extends Controller
{
    public function index()
    {
        return view('components.tableau_de_bord');
    }

    public function store(Request $request)
    {
        // Valider et stocker les données du formulaire si nécessaire

        return redirect('components.tableau_de_bord')->back()->with('success', 'Données enregistrées avec succès !');
    }
}
