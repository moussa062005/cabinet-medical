<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table des ordonnances
 * Stocke les prescriptions médicales faites par un médecin pour un patient
 */
return new class extends Migration
{
    /**
     * up() : Crée la table quand on lance "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('ordonnances', function (Blueprint $table) {
            $table->id();                          // Clé primaire auto-incrémentée

            // Clé étrangère : relie au patient (supprime l'ordonnance si le patient est supprimé)
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');

            // Clé étrangère : relie au médecin (supprime l'ordonnance si le médecin est supprimé)
            $table->foreignId('medecin_id')->constrained('medecins')->onDelete('cascade');

            $table->text('medicaments');           // Liste des médicaments prescrits
            $table->text('posologie');             // Dosage et fréquence de prise
            $table->date('date_ordonnance');       // Date de création de l'ordonnance
            $table->text('instructions')->nullable(); // Instructions supplémentaires (optionnel)
            $table->timestamps();                  // created_at et updated_at automatiques
        });
    }

    /**
     * down() : Supprime la table quand on lance "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('ordonnances');
    }
};