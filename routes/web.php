<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DecidedIdeaController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\IdeaDiscardController;
use App\Http\Controllers\IdeaPromotionController;
use App\Http\Controllers\IdeaStorageController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProjectClosureController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectPauseController;
use App\Http\Controllers\ProjectResumeController;
use App\Http\Controllers\ProjectTaskController;
use App\Http\Controllers\ReviewCompletionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TaskCompletionController;
use App\Http\Controllers\TaskReopenController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('ideas', [IdeaController::class, 'index'])->name('ideas.index');
    Route::post('ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::get('ideas/decided', [DecidedIdeaController::class, 'index'])->name('ideas.decided');
    Route::post('ideas/{idea}/storage', [IdeaStorageController::class, 'store'])->name('ideas.storage.store');
    Route::post('ideas/{idea}/discard', [IdeaDiscardController::class, 'store'])->name('ideas.discard.store');
    Route::get('ideas/{idea}/promote', [IdeaPromotionController::class, 'create'])->name('ideas.promotion.create');
    Route::post('ideas/{idea}/promote', [IdeaPromotionController::class, 'store'])->name('ideas.promotion.store');

    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('projects/{project}/pause', [ProjectPauseController::class, 'store'])->name('projects.pause');
    Route::post('projects/{project}/resume', [ProjectResumeController::class, 'store'])->name('projects.resume');
    Route::post('projects/{project}/close', [ProjectClosureController::class, 'store'])->name('projects.close');
    Route::post('projects/{project}/tasks', [ProjectTaskController::class, 'store'])->name('projects.tasks.store');
    Route::put('projects/{project}/tasks/order', [ProjectTaskController::class, 'reorder'])->name('projects.tasks.order');
    Route::post('projects/{project}/notes', [NoteController::class, 'store'])->name('projects.notes.store');

    Route::get('review', [ReviewController::class, 'triage'])->name('review.triage');
    Route::get('review/project', [ReviewController::class, 'project'])->name('review.project');
    Route::post('review/complete', [ReviewCompletionController::class, 'store'])->name('review.complete');
    Route::get('reviews/{review}', [ReviewController::class, 'summary'])->name('review.summary');

    Route::get('archive', [ArchiveController::class, 'index'])->name('archive.index');

    Route::post('tasks/{task}/complete', [TaskCompletionController::class, 'store'])->name('tasks.complete');
    Route::post('tasks/{task}/reopen', [TaskReopenController::class, 'store'])->name('tasks.reopen');

    Route::put('notes/{note}', [NoteController::class, 'update'])->name('notes.update');
});

require __DIR__.'/settings.php';
