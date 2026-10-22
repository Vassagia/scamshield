<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
| Routes de l'API ScamShield.ch (préfixe /api).
| La documentation des routes se trouve dans docs/conception/api.md.
*/

// Comptes et sessions (F03)
Route::post('/comptes', [AuthController::class, 'inscrire']);        // A02
Route::post('/session', [AuthController::class, 'connecter']);       // A03

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/session', [AuthController::class, 'deconnecter']);
});
