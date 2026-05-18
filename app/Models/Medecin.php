<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Medecin
 * Représente un médecin dans la base de données (table: medecins)
 */
class Medecin extends Model
{
    /**
     * Sécurité : seuls ces champs peuvent être enregistrés via create() ou update()
     */
    protected $fillable = [
        'nom',        // Nom du médecin
        'prenom',     // Prénom du médecin
        'email',      // Email unique du médecin
        'telephone',  // Numéro de téléphone
        'specialite', // Spécialité médicale (ex: Médecin généraliste)
        'horaires',   // Horaires de travail
    ];

    /**
     *  Un médecin peut avoir plusieurs rendez-vous
     * hasMany = "a plusieurs"
     */
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    /**
     *  Un médecin peut avoir plusieurs ordonnances
     */
    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class);
    }
}