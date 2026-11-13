<?php

use App\Http\Controllers\Api\AdministrationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ModerationController;
use App\Http\Controllers\Api\ReputationController;
use App\Http\Controllers\Api\SignalementController;
use Illuminate\Support\Facades\Route;

/*
| Routes de l'API ScamShield.ch (préfixe /api).
| La documentation des routes se trouve dans docs/conception/api.md.
*/

// Recherche publique (F01, F02)
Route::get('/reputation', [ReputationController::class, 'rechercher']);   // A01

// Comptes et sessions (F03)
Route::post('/comptes', [AuthController::class, 'inscrire']);        // A02
Route::post('/session', [AuthController::class, 'connecter']);       // A03

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/session', [AuthController::class, 'deconnecter']);

    // Signalements de l'utilisateur connecté (F04, F05)
    Route::post('/signalements', [SignalementController::class, 'deposer']);          // A04
    Route::get('/mes-signalements', [SignalementController::class, 'lister']);        // A05
    Route::get('/mes-signalements/{id}', [SignalementController::class, 'afficher'])  // A06
        ->whereNumber('id');

    // Modération (F06) : rôle de modérateur contrôlé dans le contrôleur
    Route::get('/moderation/signalements', [ModerationController::class, 'file']);                    // A07
    Route::get('/moderation/signalements/{id}', [ModerationController::class, 'examiner'])            // A08
        ->whereNumber('id');
    Route::post('/moderation/signalements/{id}/decisions', [ModerationController::class, 'decider'])  // A09
        ->whereNumber('id');

    // Gestion des rôles (UC08) : rôle d'administrateur contrôlé dans le contrôleur
    Route::get('/administration/utilisateurs', [AdministrationController::class, 'lister']);                  // A10
    Route::patch('/administration/utilisateurs/{id}/roles', [AdministrationController::class, 'modifierRoles']) // A11
        ->whereNumber('id');
});
