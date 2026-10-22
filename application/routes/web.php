<?php

use Illuminate\Support\Facades\Route;

// Page d'accueil : recherche publique (écrans M01/M02). Elle consomme l'API A01.
Route::view('/', 'recherche');
