<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des rôles (DEC-043).
 * Rôles prévus : MODERATEUR et ADMINISTRATEUR, insérés par un seeder.
 */
return new class extends Migration
{
    /**
     * Crée la table.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();    // valeur stable testée par le code
            $table->string('libelle', 100);          // nom affiché, modifiable
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
