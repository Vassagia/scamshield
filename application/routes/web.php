<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Pages web (vues Blade). Elles utilisent l'API en JavaScript ; voir routes/api.php.
Route::view('/', 'recherche');                                                   // M01, M02
Route::view('/connexion', 'connexion');                                          // M03
Route::get('/signaler', [PageController::class, 'signaler']);                    // M04
Route::get('/mes-signalements', [PageController::class, 'mesSignalements']);     // M05