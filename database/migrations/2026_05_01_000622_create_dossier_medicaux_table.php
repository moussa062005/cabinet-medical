<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table des dossiers médicaux
 * Chaque patient a automatiquement un dossier médical créé à son inscription
 */
return new class extends Migration
{
    /**
     * up() : Crée la table quand on lance "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('dossier_medicaux', function (Blueprint $table) {
            $table->id();                          // Clé primaire auto-incrémentée

            // Clé étrangère : relie au patient (supprime le dossier si le patient est supprimé)
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');

            $table->text('antecedents')->nullable();          // Antécédents médicaux (optionnel)
            $table->text('allergies')->nullable();            // Allergies connues (optionnel)
            $table->text('maladies_chroniques')->nullable();  // Maladies chroniques (optionnel)
            $table->text('notes')->nullable();                // Notes du médecin (optionnel)
            $table->timestamps();                             // created_at et updated_at automatiques
        });
    }

    /**
     * down() : Supprime la table quand on lance "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('dossier_medicaux');
    }
};