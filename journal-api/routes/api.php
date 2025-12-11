<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NotesController;
use App\Http\Controllers\MediasController;
use App\Http\Controllers\PartagesController;
use App\Http\Controllers\HistoriquesController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MediaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Toutes les routes de l'API sont automatiquement préfixées par /api/
|
*/

// ROUTE D'ACCUEIL (TEST API)
Route::get('/', function () {
    return response()->json([
        'message' => 'API du Journal Personnel - Laravel fonctionne correctement',
        'status' => 'success',
    ]);
});

// ENDPOINT POUR SERVIR LES MÉDIAS (public)
Route::get('/media/{filename}', [MediaController::class, 'serve']);

// ROUTES PUBLIQUES
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

// ROUTES PROTÉGÉES
Route::middleware('auth:sanctum')->group(function () {

    // UTILISATEUR
    Route::get('/user', function(Request $request){
        return response()->json([
            'success' => true,
            'data' => $request->user()->load('profilePhoto')
        ]);
    });
    Route::get('/contacts', [UsersController::class, 'getContacts']);           // lister les contacts pour partage
    Route::put('/user/update', [UsersController::class, 'update']);      // modifier profil
    Route::delete('/user/delete', [UsersController::class, 'destroy']);  // supprimer compte

    // UPLOAD PHOTO DE PROFIL
    Route::post('/upload-profile-photo', [ProfileController::class, 'uploadProfilePhoto']);

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // TRASH / CORBEILLE
    Route::get('/trash', [DashboardController::class, 'trash']);                           // notes en corbeille
    Route::post('/notes/{id}/restore', [DashboardController::class, 'restoreFromTrash']); // restaurer de la corbeille
    Route::delete('/notes/{id}/permanent', [DashboardController::class, 'permanentDelete']); // supprimer définitivement

    // NOTES (CRUD)
    Route::get('/notes', [NotesController::class, 'index']);             // toutes les notes
    Route::get('/notes/{id}', [NotesController::class, 'show']);         // une note
    Route::post('/notes', [NotesController::class, 'store']);            // créer note
    Route::put('/notes/{id}', [NotesController::class, 'update']);       // modifier note
    Route::delete('/notes/{id}', [NotesController::class, 'destroy']);   // supprimer note

    // MÉDIAS
    Route::get('/medias', [MediasController::class, 'index']);
    Route::post('/medias', [MediasController::class, 'store']);
    Route::put('/medias/{id}', [MediasController::class, 'update']);
    Route::delete('/medias/{id}', [MediasController::class, 'destroy']);

    // PARTAGES
    Route::get('/partages', [PartagesController::class, 'index']);
    Route::get('/partages/received', [PartagesController::class, 'received']); // notes reçues
    Route::get('/partages/sent', [PartagesController::class, 'sent']); // partages envoyés
    Route::post('/partages', [PartagesController::class, 'store']);
    Route::delete('/partages/{id}', [PartagesController::class, 'destroy']);

    // HISTORIQUES
    Route::get('/historiques', [HistoriquesController::class, 'index']);
    Route::delete('/historiques/clear', [HistoriquesController::class, 'clear']);

    // DÉCONNEXION
    Route::post('/logout', [LoginController::class, 'logout']);
});
