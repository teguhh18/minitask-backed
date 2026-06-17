<?php


use App\Http\Controllers\Admin\ProjectController;
use Illuminate\Support\Facades\Route;



Route::get('/admin/project/modal-delete/{id}', [ProjectController::class, 'modalDelete'])->name('user.task.modal-delete');
// Route::resource('admin/project', ProjectController::class)->middleware('auth')->names('admin.project');
// Route::resource('admin/task', TaskController::class)->middleware('auth')->names('admin.task');
