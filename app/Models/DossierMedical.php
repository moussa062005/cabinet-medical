<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle DossierMedical
 * Représente le dossier médical d'un patient (table: dossier_medicaux)
 * Créé automatiquement lors de l'ajout d'un nouveau patient
 */
class DossierMedical extends Model
{
    /**
     */
    protected $table = 'dossier_medicaux';

    /**
     * Les champs autorisés à être remplis en masse
     */
    protected $fillable = [
        'patient_id',          // Clé étrangère vers la table patients
        'antecedents',         // Antécédents médicaux (optionnel)
        'allergies',           // Allergies connues (optionnel)
        'maladies_chroniques', // Maladies chroniques (optionnel)
        'notes',               // Notes du médecin (optionnel)
    ];

    /**
     * Un dossier médical appartient à un seul patient
     * belongsTo = "appartient à"
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}