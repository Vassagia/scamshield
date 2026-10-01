<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des décisions de modération : historique métier du POC (DEC-056 à DEC-058).
 * Une décision est définitive : pas de colonne updated_at.
 */
return new class extends Migration
{
    /**
     * Crée la table.
     */
    public function up(): void
    {
        Schema::create('decisions_moderation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signalement_id')->constrained()->restrictOnDelete();
            $table->foreignId('moderateur_id')->constrained('users')->restrictOnDelete();

            $table->enum('ancien_statut', ['EN_ATTENTE', 'VALIDE', 'REJETE']);
            $table->enum('nouveau_statut', ['EN_ATTENTE', 'VALIDE', 'REJETE']);
            $table->text('justification');

            // Date et heure de la décision, obligatoires (pas de mise à jour possible).
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('decisions_moderation');
    }
};
