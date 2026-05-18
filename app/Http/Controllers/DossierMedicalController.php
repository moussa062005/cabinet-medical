<?php

namespace App\Http\Controllers;

use App\Models\DossierMedical;
use App\Models\Patient;
use Illuminate\Http\Request;

/**
 * DossierMedicalController
 * Gère l'affichage et la modification des dossiers médicaux
 * Pas de create/store car le dossier est créé automatiquement avec le patient
 */
class DossierMedicalController extends Controller
{
    /**
     * index() : Affiche la liste de tous les dossiers médicaux
     * 
     */
    public function index()
    {
        // Charge la relation patient pour afficher le nom du patient
        $dossiers = DossierMedical::with('patient')->get();
        return view('dossiers.index', compact('dossiers'));
    }

    /**
     * show() : Affiche le dossier médical d'un patient
     * 
     */
    public function show(Patient $patient)
    {
        // Récupère le dossier lié à ce patient
        $dossier = $patient->dossierMedical;
        return view('dossiers.show', compact('patient', 'dossier'));
    }

    /**
     * edit() : Affiche le formulaire de modification du dossier
     * 
     */
    public function edit(Patient $patient)
    {
        $dossier = $patient->dossierMedical;
        return view('dossiers.edit', compact('patient', 'dossier'));
    }

    /**
     * update() : Met à jour le dossier médical d'un patient
     * 
     */
    public function update(Request $request, Patient $patient)
    {
        // Tous les champs sont optionnels (nullable)
        $request->validate([
            'antecedents'         => 'nullable|string',
            'allergies'           => 'nullable|string',
            'maladies_chroniques' => 'nullable|string',
            'notes'               => 'nullable|string',
        ]);

        // Met à jour le dossier médical lié à ce patient
        $patient->dossierMedical->update($request->all());

        // Redirige vers le profil du patient
        return redirect()->route('patients.show', $patient)
            ->with('success', 'Dossier médical mis à jour.');
    }

    // Ces méthodes sont vides car non utilisées pour les dossiers
    public function create() { return redirect()->route('patients.index'); }
    public function store(Request $request) { return redirect()->route('patients.index'); }
    public function destroy(DossierMedical $dossierMedical) { return redirect()->route('patients.index'); }
}