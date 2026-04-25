<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Importation des contrôleurs
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\SinistreController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StatistiquesController;
use App\Http\Controllers\Api\ClientSinistreController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\EmployeController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ExpertController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. ROUTES PUBLIQUES
// ==========================================
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/chat', [ChatController::class, 'sendMessage']);


// ==========================================
// 2. ROUTES PROTÉGÉES (auth:sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {

    // --- AUTHENTIFICATION DE BASE ---
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('/user-profile', function (Request $request) {
        return response()->json($request->user());
    });


    // ==========================================
    // ESPACE CLIENT
    // ==========================================
    Route::prefix('user')->group(function () {
        Route::get('/profile', [ClientController::class, 'profile']);
        Route::put('/update-profile', [ClientController::class, 'updateProfile']);
        Route::put('/update-password', [ClientController::class, 'updatePassword']);
    });

    // Sinistres (Client)
    Route::post('/sinistres', [SinistreController::class, 'store']);
    Route::get('/sinistres/{id}', [SinistreController::class, 'show']);
    Route::put('/sinistres/{id}', [SinistreController::class, 'update']);
    Route::delete('/sinistres/{id}', [SinistreController::class, 'destroy']);

    // Dashboard & Stats Client
    Route::get('/dashboard-stats', [StatistiquesController::class, 'getDashboardData']);
    Route::get('/client/sinistres-stats', [ClientSinistreController::class, 'index']);
    Route::get('/client/sinistres/{id}', [ClientSinistreController::class, 'show']);
    Route::get('/client/photos/download', [ClientSinistreController::class, 'downloadPhoto']);
    Route::get('/client/sinistres/{id}/download-pdf', [ClientSinistreController::class, 'downloadPdf']);


    // ==========================================
    // ESPACE ADMINISTRATEUR
    // ==========================================
    Route::prefix('admin')->group(function () {
        // Statistiques & Dashboard
        Route::get('/stats', [AdminController::class, 'stats']);
        Route::get('/monthly-stats', [AdminController::class, 'monthlyStats']);
        Route::get('/recent-users', [AdminController::class, 'recentUsers']);

        // Gestion des Sinistres
        Route::get('/sinistres', [AdminController::class, 'index']);
        Route::get('/sinistres/{id}', [AdminController::class, 'show']);
        Route::put('/sinistres/{id}/statut', [AdminController::class, 'updateStatut']);

        // Gestion des Utilisateurs
        Route::get('/users', [AdminController::class, 'listUsers']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
        Route::post('/users/expert', [AdminController::class, 'createExpert']);
        Route::post('/users/employe', [AdminController::class, 'createEmploye']);

        // Profil & Paramètres Admin
        Route::put('/update-password', [AdminController::class, 'updatePassword']);
        Route::put('/update-settings', [AdminController::class, 'updateSettings']);

        // Liste Clients (via ClientController)
        Route::get('/clients', [ClientController::class, 'index']);
        Route::get('/clients/{id}', [ClientController::class, 'show']);
    });


    // ==========================================
    // ESPACE EMPLOYÉ
    // ==========================================
    Route::prefix('employe')->group(function () {
        // Dashboard
        Route::get('/stats', [EmployeController::class, 'getDashboardStats']);

        // Clients
        Route::get('/clients', [EmployeController::class, 'getClients']);
        Route::get('/clients/{id}/historique', [EmployeController::class, 'getClientHistorique']);

        // Sinistres
        Route::get('/sinistres', [EmployeController::class, 'getSinistresAValider']);
        Route::get('/sinistre/{id}', [EmployeController::class, 'show']);
        Route::put('/sinistre/{id}/statut', [EmployeController::class, 'updateStatut']);
        Route::get('/sinistre/{id}/export-pdf', [EmployeController::class, 'exportPdf']);
    });

    // Route partagée pour les sinistres "à traiter" (Admin/Employé)
    Route::get('/sinistres-a-traiter', [SinistreController::class, 'aTraiter']);


    // ==========================================
    // ESPACE EXPERT
    // ==========================================
    Route::prefix('expert')->group(function () {
        Route::get('/sinistres', [ExpertController::class, 'index']);
        Route::get('/missions-en-cours', [ExpertController::class, 'getMissionsEnCours']);
        Route::get('/archives', [ExpertController::class, 'archives']);
        Route::get('/sinistre-details/{id}', [ExpertController::class, 'getDetails']);

        // Rapport d'expertise
        Route::post('/save-rapport', [ExpertController::class, 'storeOrUpdateRapport']);
        Route::delete('/rapports/{id}', [ExpertController::class, 'deleteRapport']);

        // PDF
        Route::get('/generate-pdf/{id}', [ExpertController::class, 'generatePdf']);
    });

});
