<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table des rendez-vous
 * Cette table lie les patients aux médecins avec une date et un motif
 */
return new class extends Migration
{
    /**
     * up() : Crée la table quand on lance "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();                          // Clé primaire auto-incrémentée

            // Clé étrangère : relie au patient (supprime le RDV si le patient est supprimé)
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');

            // Clé étrangère : relie au médecin (supprime le RDV si le médecin est supprimé)
            $table->foreignId('medecin_id')->constrained('medecins')->onDelete('cascade');

            $table->dateTime('date_heure');        // Date et heure du rendez-vous
            $table->string('motif');               // Raison de la consultation

            // Statut avec 4 valeurs possibles, "planifie" par défaut
            $table->enum('statut', ['planifie', 'confirme', 'annule', 'termine'])->default('planifie');

            $table->text('notes')->nullable();     // Notes supplémentaires (optionnel)
            $table->timestamps();                  // created_at et updated_at automatiques
        });
    }

    /**
     * down() : Supprime la table quand on lance "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};