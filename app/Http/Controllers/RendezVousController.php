<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

/**
 * RendezVousController
 * Gère toutes les opérations CRUD pour les rendez-vous
 */
class RendezVousController extends Controller
{
    /**
     * index() : Affiche la liste de tous les rendez-vous
     * 
     */
    public function index()
    {
        // with(['patient', 'medecin']) = charge les relations en une seule requête (eager loading)
        // Evite le problème N+1 (trop de requêtes SQL)
        $rendezVous = RendezVous::with(['patient', 'medecin'])
            ->orderBy('date_heure', 'asc')->get();
        return view('rendez-vous.index', compact('rendezVous'));
    }

    /**
     * create() : Affiche le formulaire de création d'un rendez-vous
     * 
     */
    public function create()
    {
        // Envoie la liste des patients et médecins pour les menus déroulants
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('rendez-vous.create', compact('patients', 'medecins'));
    }

    /**
     * store() : Enregistre un nouveau rendez-vous
     * 
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id', // Vérifie que le patient existe en BD
            'medecin_id' => 'required|exists:medecins,id', // Vérifie que le médecin existe en BD
            'date_heure' => 'required|date',
            'motif'      => 'required|string|max:191',
            'statut'     => 'required|in:planifie,confirme,annule,termine',
            'notes'      => 'nullable|string',
        ]);

        RendezVous::create($request->all());

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous créé avec succès.');
    }

    /**
     * show() : Affiche un rendez-vous
     * 
     */
    public function show(RendezVous $rendezVous)
    {
        return view('rendez-vous.show', compact('rendezVous'));
    }

    /**
     * edit() : Affiche le formulaire de modification d'un rendez-vous
     * 
     */
    public function edit(RendezVous $rendezVous)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('rendez-vous.edit', compact('rendezVous', 'patients', 'medecins'));
    }

    /**
     * update() : Met à jour un rendez-vous
     * 
     */
    public function update(Request $request, RendezVous $rendezVous)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date_heure' => 'required|date',
            'motif'      => 'required|string|max:191',
            'statut'     => 'required|in:planifie,confirme,annule,termine',
            'notes'      => 'nullable|string',
        ]);

        $rendezVous->update($request->all());

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous modifié avec succès.');
    }

    /**
     * destroy() : Supprime un rendez-vous
     * 
     */
    public function destroy(RendezVous $rendezVous)
    {
        $rendezVous->delete();
        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous supprimé avec succès.');
    }
}