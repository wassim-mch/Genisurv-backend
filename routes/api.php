<?php

use App\Http\Controllers\AlimentationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\DecaissementController;
use App\Http\Controllers\EncaissementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayaController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword']);


Route::middleware(['auth:sanctum'])->group(function () {

    //Admin routes
    Route::apiResource('admin/users', UserController::class)->middleware('permission:gerer_user');

    Route::apiResource('admin/wilaya', WilayaController::class)->middleware('permission:gerer_wilaya');

    Route::apiResource('admin/role', RoleController::class)->middleware('permission:gerer_role');

    Route::get('admin/permissions', [RoleController::class, 'indexPermissions'])->middleware('permission:voir_permissions');
    
    Route::get('admin/decaissement', [DecaissementController::class, 'indexAdmin'])->middleware('permission:voir_decaissement');

    Route::get('admin/encaissement', [EncaissementController::class, 'indexAdmin'])->middleware('permission:voir_encaissement');

    Route::get('admin/caisses', [CaisseController::class, 'index'])->middleware('permission:voir_tous_caisses');

    Route::post('admin/alimentation', [AlimentationController::class, 'store'])->middleware('permission:gerer_alimentation');

    Route::get('admin/alimentation', [AlimentationController::class, 'index'])->middleware('permission:gerer_alimentation');

    Route::put('admin/alimentation/{alimentation}', [AlimentationController::class, 'update'])->middleware('permission:gerer_alimentation');

    //Gestionnaire routes
    Route::get('encaissement/{caisseId}', [EncaissementController::class, 'index'])->middleware('permission:gerer_encaissement');
    Route::post('encaissement', [EncaissementController::class, 'store'])->middleware('permission:gerer_encaissement');
    Route::get('encaissement/{encaissement}', [EncaissementController::class, 'show'])->middleware('permission:gerer_encaissement');
    Route::put('encaissement/{encaissement}', [EncaissementController::class, 'update'])->middleware('permission:gerer_encaissement');
    Route::delete('encaissement/{encaissement}', [EncaissementController::class, 'destroy'])->middleware('permission:gerer_encaissement');
    Route::get('decaissement/{caisseId}', [DecaissementController::class, 'index'])->middleware('permission:gerer_decaissement');
    Route::post('decaissement', [DecaissementController::class, 'store'])->middleware('permission:gerer_decaissement');
    Route::get('decaissement/{decaissement}', [DecaissementController::class, 'show'])->middleware('permission:gerer_decaissement');
    Route::put('decaissement/{decaissement}', [DecaissementController::class, 'update'])->middleware('permission:gerer_decaissement');
    Route::delete('decaissement/{decaissement}', [DecaissementController::class, 'destroy'])->middleware('permission:gerer_decaissement');
    Route::get('caisse', [CaisseController::class, 'show'])->middleware('permission:voir_caisse');
    Route::get('gestionnaire/stats/monthly/{caisseId}', [StatsController::class, 'monthlyForGestionnaire'])->middleware('permission:voir_caisse');

    // Profile and password routes
    Route::get('/me', [ProfileController::class, 'me']);  
    
    Route::post('email/resend', [VerifyEmailController::class, 'resend']);

    Route::put('profile', [ProfileController::class, 'updateProfile']);

    Route::put('password', [ProfileController::class, 'updatePassword']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread', [NotificationController::class, 'unread']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    Route::post('logout', [AuthController::class, 'logout']);
});


Route::get('verify-email/{token}', [VerifyEmailController::class, 'verify']);
Route::get('admin/stats/mensuel', [StatsController::class, 'mensuel'])->middleware('auth:sanctum');
Route::get('admin/stats/dashboard', [UserController::class, 'stats'])->middleware('auth:sanctum');