<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect(route('login', absolute: false));
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [TaskController::class, 'dashboard'])->name('dashboard');
    Route::get('/task', [TaskController::class, 'taskList'])->name('taskList');
    Route::post('/task', [TaskController::class, 'store'])->name('task.store');
    Route::get('/task/{id}', [TaskController::class, 'show'])->name('task.show');
    Route::put('/task/{task}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/task/{id}', [TaskController::class, 'destroy'])->name('task.destroy');
});

require __DIR__.'/auth.php';