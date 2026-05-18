<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;

/**
 * MedecinController
 * Gère toutes les opérations CRUD pour les médecins
 */
class MedecinController extends Controller
{
    /**
     * index() : Affiche la liste de tous les médecins
     * 
     */
    public function index()
    {
        $medecins = Medecin::all();
        return view('medecins.index', compact('medecins'));
    }

    /**
     * create() : Affiche le formulaire de création d'un médecin
     *
     */
    public function create()
    {
        return view('medecins.create');
    }

    /**
     * store() : Enregistre un nouveau médecin
     * 
     */
    public function store(Request $request)
    {
        // Validation : email unique dans la table medecins
        $request->validate([
            'nom'        => 'required|string|max:191',
            'prenom'     => 'required|string|max:191',
            'email'      => 'required|email|unique:medecins|max:191', // unique:medecins = pas de doublon
            'telephone'  => 'required|string|max:20',
            'specialite' => 'required|string|max:191',
            'horaires'   => 'nullable|string',
        ]);

        Medecin::create($request->all());

        return redirect()->route('medecins.index')
            ->with('success', 'Médecin ajouté avec succès.');
    }

    /**
     * show() : Affiche le profil d'un médecin avec ses rendez-vous
     * 
     */
    public function show(Medecin $medecin)
    {
        // Récupère les rendez-vous du médecin triés par date
        $rendezVous = $medecin->rendezVous()->orderBy('date_heure', 'desc')->get();
        return view('medecins.show', compact('medecin', 'rendezVous'));
    }

    /**
     * edit() : Affiche le formulaire de modification d'un médecin
     * 
     */
    public function edit(Medecin $medecin)
    {
        return view('medecins.edit', compact('medecin'));
    }

    /**
     * update() : Met à jour les informations d'un médecin
     * 
     */
    public function update(Request $request, Medecin $medecin)
    {
        $request->validate([
            'nom'        => 'required|string|max:191',
            'prenom'     => 'required|string|max:191',
            // unique:medecins,email,{id} = unique sauf pour ce médecin lui-même
            'email'      => 'required|email|max:191|unique:medecins,email,'.$medecin->id,
            'telephone'  => 'required|string|max:20',
            'specialite' => 'required|string|max:191',
            'horaires'   => 'nullable|string',
        ]);

        $medecin->update($request->all());

        return redirect()->route('medecins.index')
            ->with('success', 'Médecin modifié avec succès.');
    }

    /**
     * destroy() : Supprime un médecin
     * 
     */
    public function destroy(Medecin $medecin)
    {
        $medecin->delete();
        return redirect()->route('medecins.index')
            ->with('success', 'Médecin supprimé avec succès.');
    }
}