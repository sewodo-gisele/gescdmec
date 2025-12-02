<?php

namespace App\Http\Controllers;

use App\Models\Etudiants;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiants::all();
        return view('etudiant.index', compact('etudiants'));
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants,email',
            'date_de_naissance' => 'required|date', 
            'phone' => 'required|string|max:20', 
            'adresse' => 'nullable|string',
           
        ]);


        // Création d'un nouvel étudiant
        Etudiants::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'date_de_naissance' => $validated['date_de_naissance'], 
            'phone' => $validated['phone'], 
            'adresse' => $validated['adresse'], 
        ]);

        return redirect()->route('etudiant.index')->with('success', 'Étudiant ajouté avec succès.');
    }

    public function create()
    {
        return view('etudiant.ajouter_un_etudiant');
    }

    public function destroy($id)
    {
        $etudiant = Etudiants::findOrFail($id);
        $etudiant->delete();

        return redirect()->route('etudiant.index')->with('success', 'Étudiant supprimé avec succès.');
    }

    public function show($id)
    {
        $etudiant = Etudiants::findOrFail($id);
        return view('etudiant.show', compact('etudiant'));
    }

    public function edit($id)
    {
        $etudiant = Etudiants::findOrFail($id);
        return view('etudiant.edit', compact('etudiant'));
    }

    public function update(Request $request, $id)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants,email,' . $id,
            'date_de_naissance' => 'required|date', 
            'phone' => 'required|string|max:20', 
            'adresse' => 'nullable|string',
        ]);

        // Mise à jour de l'étudiant
        $etudiant = Etudiants::findOrFail($id);
        $etudiant->update($validated);

        return redirect()->route('etudiant.index')->with('success', 'Étudiant mis à jour avec succès.');
    }
}