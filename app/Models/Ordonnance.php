<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Ordonnance
 * Représente une ordonnance médicale (table: ordonnances)
 */
class Ordonnance extends Model
{
    /**
     * Les champs autorisés à être remplis en masse
     */
    protected $fillable = [
        'patient_id',      // Clé étrangère vers la table patients
        'medecin_id',      // Clé étrangère vers la table medecins
        'medicaments',     // Liste des médicaments prescrits
        'posologie',       // Dosage et fréquence de prise
        'date_ordonnance', // Date de création de l'ordonnance
        'instructions',    // Instructions supplémentaires (optionnel)
    ];

    /**
     * Une ordonnance appartient à un seul patient
     * belongsTo = "appartient à"
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Une ordonnance appartient à un seul médecin
     * belongsTo = "appartient à"
     */
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}