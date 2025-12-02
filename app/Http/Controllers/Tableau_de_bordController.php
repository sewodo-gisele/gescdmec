<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\Recu;
use App\Models\Besoin;
use App\Models\Agenda;

class Tableau_de_bordController extends Controller
{
    public function index()
    {
        return view('components.tableau_de_bord');
        // Compter les étudiants
        $nombreEtudiants = Inscription::count();

        // Compter les reçus
        $nombreRecus = Recu::count();

        // Compter les besoins
        $nombreBesoins = Besoin::count();

        // Récupérer les activités de l'agenda (si tu as une table)
        $agenda = Agenda::orderBy('date', 'asc')->get();

        return view('components.tableau_de_bord', compact(
            'nombreEtudiants',
            'nombreRecus',
            'nombreBesoins',
            'agenda'
        ));
    }

    public function store(Request $request)
    {
        // Valider et stocker les données du formulaire si nécessaire

        return redirect('components.tableau_de_bord')->back()->with('success', 'Données enregistrées avec succès !');
    }
}

