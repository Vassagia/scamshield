<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des signalements, table centrale du POC (DEC-053 à DEC-055).
 */
return new class extends Migration
{
    /**
     * Crée la table.
     */
    public function up(): void
    {
        Schema::create('signalements', function (Blueprint $table) {
            $table->id();

            // Liens : suppression bloquée tant qu'un signalement y est rattaché (DEC-055).
            $table->foreignId('user_id')->constrained()->restrictOnDelete();       // déclarant
            $table->foreignId('element_id')->constrained()->restrictOnDelete();    // élément signalé
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();

            $table->date('date_contact');
            $table->enum('canal', ['APPEL', 'SMS', 'EMAIL', 'SITE_WEB']);
            $table->string('identite_pretendue', 150)->nullable();
            $table->enum('nature_demande', [
                'ARGENT', 'IDENTIFIANTS', 'CODE_SECURITE', 'DONNEES_PERSONNELLES',
                'CLIC_LIEN', 'INSTALLATION_LOGICIEL', 'AUTRE',
            ]);
            $table->text('description');
            $table->enum('statut', ['EN_ATTENTE', 'VALIDE', 'REJETE'])->default('EN_ATTENTE');
            $table->timestamps();   // created_at = date de dépôt

            // Même incident = même utilisateur, même élément, même date de contact (DEC-054).
            $table->unique(['user_id', 'element_id', 'date_contact'], 'signalements_meme_incident_unique');

            // Accélère la synthèse publique : signalements VALIDE d'un élément.
            $table->index(['element_id', 'statut']);
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('signalements');
    }
};
