<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées (authentifiées)
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Routes utilisateur (user)
    Route::middleware(['isUser'])->group(function () {
        Route::get('/appointments', [AppointmentController::class, 'index']);
        Route::post('/appointments', [AppointmentController::class, 'store']);
        Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
        Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
    });

    // Routes administrateur (admin)
    Route::middleware(['isAdmin'])->prefix('admin')->group(function () {
        Route::get('/appointments', [AdminController::class, 'getAllAppointments']);
        Route::patch('/appointments/{id}/status', [AdminController::class, 'updateAppointmentStatus']);
        Route::get('/users', [AdminController::class, 'getAllUsers']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
    });
});