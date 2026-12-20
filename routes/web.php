<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthentificationControleur;
use App\Http\Controllers\ContactControleur;
use App\Http\Controllers\TodoControleur;
use App\Http\Middleware\Check2FA;
use App\Http\Middleware\CheckAuth;

// Vérification 2FA : accessible sans être connecté, et surtout SANS Check2FA (sinon boucle)
Route::get('/verification', [AuthentificationControleur::class, 'showVerification']);
Route::post('/verification', [AuthentificationControleur::class, 'verification']);

// Authentification : bloquée tant qu'une vérification 2FA est en cours
Route::middleware(Check2FA::class)->group(function () {
    Route::get('/login', [AuthentificationControleur::class, 'login']);
    Route::post('/traitementLogin', [AuthentificationControleur::class, 'traitementLogin']);
    Route::get('/register', [AuthentificationControleur::class, 'register']);
    Route::post('/traitementRegister', [AuthentificationControleur::class, 'traitementRegister']);
    Route::get('/logout', [AuthentificationControleur::class, 'logout']);

    // Routes publiques du site
    Route::get('/contact', [ContactControleur::class, 'main']);
    Route::post('/contact', [ContactControleur::class, 'validationFormulaire']);
});

// Site protégé : il faut être connecté ET avoir validé la 2FA
// Check2FA passe en premier pour renvoyer directement sur /verification
Route::middleware([Check2FA::class, CheckAuth::class])->group(function () {
    Route::get('/', function () {
        return redirect('/todo');
    });

    Route::get('/todo', [TodoControleur::class, 'listTodo']);
    Route::post('/todo', [TodoControleur::class, 'addTodo']);
    Route::post('/todo/{id}/terminer', [TodoControleur::class, 'terminerTodo']);
    Route::post('/todo/{id}/supprimer', [TodoControleur::class, 'supprimerTodo']);
});
