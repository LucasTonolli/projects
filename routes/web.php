<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\TaskCompletionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::post('ideas', [IdeaController::class, 'store'])->name('ideas.store');

    Route::post('tasks/{task}/complete', [TaskCompletionController::class, 'store'])->name('tasks.complete');
});

require __DIR__.'/settings.php';
