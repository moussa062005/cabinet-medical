<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table des médecins
 * Cette table stocke les informations de chaque médecin du cabinet
 */
return new class extends Migration
{
    /**
     * up() : Crée la table quand on lance "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $table) {
            $table->id();                                              // Clé primaire auto-incrémentée (id)
            $table->string('nom');                                     // Nom du médecin
            $table->string('prenom');                                  // Prénom du médecin
            $table->string('email')->unique();                         // Email unique (pas de doublon)
            $table->string('telephone');                               // Numéro de téléphone
            $table->string('specialite')->default('Médecin généraliste'); // Spécialité avec valeur par défaut
            $table->text('horaires')->nullable();                      // Horaires (optionnel)
            $table->timestamps();                                      // created_at et updated_at automatiques
        });
    }

    /**
     * down() : Supprime la table quand on lance "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('medecins');
    }
};