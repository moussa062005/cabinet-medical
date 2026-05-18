<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle RendezVous
 * Représente un rendez-vous dans la base de données (table: rendez_vous)
 */
class RendezVous extends Model
{
    /**
     * Nom explicite de la table car Laravel chercherait "rendez_vous_s" par défaut
     */
    protected $table = 'rendez_vous';

    /**
     * Les champs autorisés à être remplis en masse
     */
    protected $fillable = [
        'patient_id', // Clé étrangère vers la table patients
        'medecin_id', // Clé étrangère vers la table medecins
        'date_heure', // Date et heure du rendez-vous
        'motif',      // Raison de la consultation
        'statut',     // État : planifie, confirme, annule, termine
        'notes',      // Notes supplémentaires (optionnel)
    ];

    /**
     * Un rendez-vous appartient à un seul patient
     * belongsTo = "appartient à"
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Un rendez-vous appartient à un seul médecin
     */
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}