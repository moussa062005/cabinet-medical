<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Patient
 * Représente un patient dans la base de données (table: patients)
 */
class Patient extends Model
{
    /**
     * Sécurité : seuls ces champs peuvent être enregistrés via create() ou update()
     */
    protected $fillable = [
        'nom',            // Nom du patient
        'prenom',         // Prénom du patient
        'date_naissance', // Date de naissance (format: YYYY-MM-DD)
        'sexe',           // Sexe : M (Homme) ou F (Femme)
        'telephone',      // Numéro de téléphone
        'email',          // Email (optionnel)
        'adresse',        // Adresse complète (optionnel)
    ];

    /**
     * Un patient peut avoir plusieurs rendez-vous
     * hasMany = "a plusieurs"
     */
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    /**
     * Un patient a un seul dossier médical
     * hasOne = "a un seul"
     */
    public function dossierMedical()
    {
        return $this->hasOne(DossierMedical::class);
    }

    /**
     * Un patient peut avoir plusieurs ordonnances
     */
    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class);
    }
}