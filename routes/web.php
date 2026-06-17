<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\PengaduanController;
use App\Http\Controllers\User\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// TASK
Route::get('/task/modal-delete/{id}', [TaskController::class, 'modalDelete'])->name('user.task.modal-delete');
Route::resource('task', TaskController::class)->middleware('auth')->names('user.task');

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
