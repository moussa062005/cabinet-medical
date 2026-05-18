<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

/**
 * OrdonnanceController
 * Gère toutes les opérations CRUD pour les ordonnances
 */
class OrdonnanceController extends Controller
{
    /**
     * index() : Affiche la liste de toutes les ordonnances
     * 
     */
    public function index()
    {
        // Charge les relations patient et médecin en une seule requête
        $ordonnances = Ordonnance::with(['patient', 'medecin'])
            ->orderBy('date_ordonnance', 'desc')->get();
        return view('ordonnances.index', compact('ordonnances'));
    }

    /**
     * create() : Affiche le formulaire de création d'une ordonnance
     * 
     */
    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('ordonnances.create', compact('patients', 'medecins'));
    }

    /**
     * store() : Enregistre une nouvelle ordonnance
     *
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id'      => 'required|exists:patients,id',
            'medecin_id'      => 'required|exists:medecins,id',
            'medicaments'     => 'required|string',
            'posologie'       => 'required|string',
            'date_ordonnance' => 'required|date',
            'instructions'    => 'nullable|string',
        ]);

        Ordonnance::create($request->all());

        return redirect()->route('ordonnances.index')
            ->with('success', 'Ordonnance créée avec succès.');
    }

    /**
     * show() : Affiche le détail d'une ordonnance
     * 
     */
    public function show(Ordonnance $ordonnance)
    {
        return view('ordonnances.show', compact('ordonnance'));
    }

    /**
     * edit() : Affiche le formulaire de modification d'une ordonnance
     * 
     */
    public function edit(Ordonnance $ordonnance)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('ordonnances.edit', compact('ordonnance', 'patients', 'medecins'));
    }

    /**
     * update() : Met à jour une ordonnance
     * 
     */
    public function update(Request $request, Ordonnance $ordonnance)
    {
        $request->validate([
            'patient_id'      => 'required|exists:patients,id',
            'medecin_id'      => 'required|exists:medecins,id',
            'medicaments'     => 'required|string',
            'posologie'       => 'required|string',
            'date_ordonnance' => 'required|date',
            'instructions'    => 'nullable|string',
        ]);

        $ordonnance->update($request->all());

        return redirect()->route('ordonnances.index')
            ->with('success', 'Ordonnance modifiée avec succès.');
    }

    /**
     * destroy() : Supprime une ordonnance
     * 
     */
    public function destroy(Ordonnance $ordonnance)
    {
        $ordonnance->delete();
        return redirect()->route('ordonnances.index')
            ->with('success', 'Ordonnance supprimée avec succès.');
    }
}