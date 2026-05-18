<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\DossierMedical;
use Illuminate\Http\Request;

/**
 * PatientController
 * Gère toutes les opérations CRUD pour les patients
 * CRUD = Create (créer), Read (lire), Update (modifier), Delete (supprimer)
 */
class PatientController extends Controller
{
    /**
     * index() : Affiche la liste de tous les patients
     * 
     */
    public function index()
    {
        // Récupère tous les patients depuis la base de données
        $patients = Patient::all();

        // Envoie les patients à la vue patients/index.blade.php
        return view('patients.index', compact('patients'));
    }

    /**
     * create() : Affiche le formulaire de création d'un patient
     * 
     */
    public function create()
    {
        // Affiche simplement le formulaire vide
        return view('patients.create');
    }

    /**
     * store() : Enregistre un nouveau patient dans la base de données
     * 
     */
    public function store(Request $request)
    {
        // Validation des données envoyées par le formulaire
        $request->validate([
            'nom'            => 'required|string|max:191', // Obligatoire, texte, max 191 caractères
            'prenom'         => 'required|string|max:191',
            'date_naissance' => 'required|date',           // Obligatoire, format date
            'sexe'           => 'required|in:M,F',         // Obligatoire, uniquement M ou F
            'telephone'      => 'required|string|max:20',
            'email'          => 'nullable|email|max:191',  // Optionnel, format email
            'adresse'        => 'nullable|string',         // Optionnel
        ]);

        // Crée le patient avec les données validées
        $patient = Patient::create($request->all());

        // Crée automatiquement un dossier médical vide pour ce patient
        DossierMedical::create(['patient_id' => $patient->id]);

        // Redirige vers la liste avec un message de succès
        return redirect()->route('patients.index')
            ->with('success', 'Patient ajouté avec succès.');
    }

    /**
     * show() : Affiche le profil complet d'un patient
     *
     */
    public function show(Patient $patient)
    {
        // Récupère le dossier médical du patient
        $dossier = $patient->dossierMedical;

        // Récupère les rendez-vous du patient, triés du plus récent au plus ancien
        $rendezVous = $patient->rendezVous()->orderBy('date_heure', 'desc')->get();

        // Récupère les ordonnances du patient, triées du plus récent au plus ancien
        $ordonnances = $patient->ordonnances()->orderBy('created_at', 'desc')->get();

        // Envoie toutes les données à la vue patients/show.blade.php
        return view('patients.show', compact('patient', 'dossier', 'rendezVous', 'ordonnances'));
    }

    /**
     * edit() : Affiche le formulaire de modification d'un patient
     *
     */
    public function edit(Patient $patient)
    {
        // Envoie les données du patient au formulaire pour pré-remplir les champs
        return view('patients.edit', compact('patient'));
    }

    /**
     * update() : Met à jour les informations d'un patient
     * 
     */
    public function update(Request $request, Patient $patient)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom'            => 'required|string|max:191',
            'prenom'         => 'required|string|max:191',
            'date_naissance' => 'required|date',
            'sexe'           => 'required|in:M,F',
            'telephone'      => 'required|string|max:20',
            'email'          => 'nullable|email|max:191',
            'adresse'        => 'nullable|string',
        ]);

        // Met à jour le patient avec les nouvelles données
        $patient->update($request->all());

        // Redirige vers la liste avec un message de succès
        return redirect()->route('patients.index')
            ->with('success', 'Patient modifié avec succès.');
    }

    /**
     * destroy() : Supprime un patient de la base de données
     * 
     * Le dossier médical et les rendez-vous sont supprimés automatiquement (cascade)
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès.');
    }
}