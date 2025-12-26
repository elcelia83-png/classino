<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfesseurController;
use App\Http\Controllers\Api\FiliereController;
use App\Http\Controllers\Api\GroupeController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\MatiereController;
use App\Http\Controllers\Api\AffectationController;
use App\Http\Controllers\Api\CahierDeTexteController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => response()->json(['message' => 'API Cahier de Texte v1.0']));

Route::prefix('auth')->group(function () {
    Route::post('admin/login', [AuthController::class, 'adminLogin']);
    Route::post('admin/register', [AuthController::class, 'adminRegister']);
    Route::post('professeur/login', [AuthController::class, 'professeurLogin']);
});

/*
|--------------------------------------------------------------------------
| Routes Admin (protégées)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'admin']);
    Route::get('dashboard/stats', [DashboardController::class, 'adminStats']);
    
    // CRUD Professeurs
    Route::apiResource('professeurs', ProfesseurController::class);
    Route::patch('professeurs/{professeur}/toggle-status', [ProfesseurController::class, 'toggleStatus']);
    
    // CRUD Filières
    Route::apiResource('filieres', FiliereController::class);
    Route::patch('filieres/{filiere}/toggle-status', [FiliereController::class, 'toggleStatus']);
    Route::get('filieres/{filiere}/modules', [FiliereController::class, 'getModules']);
    Route::get('filieres/{filiere}/groupes', [FiliereController::class, 'getGroupes']);
    
    // CRUD Groupes
    Route::apiResource('groupes', GroupeController::class);
    Route::patch('groupes/{groupe}/toggle-status', [GroupeController::class, 'toggleStatus']);
    
    // CRUD Modules
    Route::apiResource('modules', ModuleController::class);
    Route::patch('modules/{module}/toggle-status', [ModuleController::class, 'toggleStatus']);
    Route::get('modules/{module}/matieres', [ModuleController::class, 'getMatieres']);
    
    // CRUD Matières
    Route::apiResource('matieres', MatiereController::class);
    Route::patch('matieres/{matiere}/toggle-status', [MatiereController::class, 'toggleStatus']);
    
    // CRUD Affectations
    Route::apiResource('affectations', AffectationController::class);
    Route::patch('affectations/{affectation}/toggle-status', [AffectationController::class, 'toggleStatus']);
    
    // Cahiers (consultation)
    Route::get('cahiers', [CahierDeTexteController::class, 'indexAdmin']);
    Route::get('cahiers/{cahier}', [CahierDeTexteController::class, 'showAdmin']);
    Route::get('cahiers/suivi/remplissage', [CahierDeTexteController::class, 'suiviRemplissage']);
});

/*
|--------------------------------------------------------------------------
| Routes Professeur (protégées)
|--------------------------------------------------------------------------
*/

Route::prefix('professeur')->middleware(['auth:sanctum', 'professeur'])->group(function () {
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'professeur']);
    
    // Profil
    Route::get('profile', [ProfesseurController::class, 'profile']);
    Route::put('profile', [ProfesseurController::class, 'updateProfile']);
    
    // Navigation
    Route::get('mes-filieres', [ProfesseurController::class, 'mesFilieres']);
    Route::get('mes-matieres', [ProfesseurController::class, 'mesMatieres']);
    Route::get('mes-groupes', [ProfesseurController::class, 'mesGroupes']);
    Route::get('mes-affectations', [ProfesseurController::class, 'mesAffectations']);
    
    // Filtres
    Route::get('filieres/{filiere}/matieres', [ProfesseurController::class, 'matieresByFiliere']);
    Route::get('matieres/{matiere}/groupes', [ProfesseurController::class, 'groupesByMatiere']);
    
    // Cahiers de texte
    Route::apiResource('cahiers', CahierDeTexteController::class);
    Route::get('affectations/{affectation}/cahiers', [CahierDeTexteController::class, 'byAffectation']);
    
    // Stats
    Route::get('stats', [ProfesseurController::class, 'stats']);
});

/*
|--------------------------------------------------------------------------
| Routes Utilitaires
|--------------------------------------------------------------------------
*/

Route::get('annees-scolaires', fn() => response()->json([
    'data' => ['2023-2024', '2024-2025', '2025-2026']
]));

Route::get('types-seance', fn() => response()->json([
    'data' => ['cours', 'tp', 'td', 'examen', 'revision']
]));

Route::get('semestres', fn() => response()->json([
    'data' => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6']
]));
