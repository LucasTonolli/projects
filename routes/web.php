<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\IdeaDiscardController;
use App\Http\Controllers\IdeaPromotionController;
use App\Http\Controllers\IdeaStorageController;
use App\Http\Controllers\TaskCompletionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('ideas', [IdeaController::class, 'index'])->name('ideas.index');
    Route::post('ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::post('ideas/{idea}/storage', [IdeaStorageController::class, 'store'])->name('ideas.storage.store');
    Route::post('ideas/{idea}/discard', [IdeaDiscardController::class, 'store'])->name('ideas.discard.store');
    Route::get('ideas/{idea}/promote', [IdeaPromotionController::class, 'create'])->name('ideas.promotion.create');
    Route::post('ideas/{idea}/promote', [IdeaPromotionController::class, 'store'])->name('ideas.promotion.store');

    Route::post('tasks/{task}/complete', [TaskCompletionController::class, 'store'])->name('tasks.complete');
});

require __DIR__.'/settings.php';
