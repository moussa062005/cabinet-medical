<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table des patients
 * Cette table stocke les informations personnelles de chaque patient
 */
return new class extends Migration
{
    /**
     * up() : Crée la table quand on lance "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();                          // Clé primaire auto-incrémentée (id)
            $table->string('nom');                 // Nom du patient
            $table->string('prenom');              // Prénom du patient
            $table->date('date_naissance');        // Date de naissance (format: YYYY-MM-DD)
            $table->enum('sexe', ['M', 'F']);      // Sexe : uniquement M ou F autorisés
            $table->string('telephone');           // Numéro de téléphone
            $table->string('email')->nullable();   // Email (optionnel)
            $table->text('adresse')->nullable();   // Adresse complète (optionnel)
            $table->timestamps();                  // created_at et updated_at automatiques
        });
    }

    /**
     * down() : Supprime la table quand on lance "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};