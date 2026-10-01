<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des éléments signalés (DEC-045 à DEC-047).
 * Un élément = une valeur normalisée d'un type donné, unique.
 * Plusieurs signalements peuvent pointer vers le même élément.
 */
return new class extends Migration
{
    /**
     * Crée la table.
     */
    public function up(): void
    {
        Schema::create('elements', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['TELEPHONE', 'EMAIL', 'DOMAINE', 'URL']);

            // Collation binaire : comparaison exacte, casse comprise.
            // Indispensable pour les URL, dont le chemin distingue majuscules et minuscules.
            $table->string('valeur_normalisee', 500)->collation('utf8mb4_bin');

            $table->timestamps();

            // Un même élément n'existe qu'une fois.
            $table->unique(['type', 'valeur_normalisee']);
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('elements');
    }
};
