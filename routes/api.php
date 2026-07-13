<?php

use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;


// =====================================================================
// PUBLIC ROUTES (Guest)
// =====================================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// =====================================================================
// AUTHENTICATED ROUTES
// =====================================================================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    // ADMIN
    // Project Routes
    Route::resource('project', ProjectController::class)->names('project');

    // Task Routes
    Route::get('/project/{id}/tasks', [TaskController::class, 'index'])->name('task.index');
    Route::post('/project/{id}/tasks', [TaskController::class, 'store'])->name('task.store');

    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('task.show');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('task.destroy');
});
