<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimeEntryController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\ProjectCallController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\BudgetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::resource('projects', ProjectController::class);

    // Project nested resources
    Route::prefix('projects/{project}')->name('projects.')->group(function () {
        // Tasks & Subtasks
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

        // Subtasks
        Route::post('/tasks/{task}/subtasks', [TaskController::class, 'storeSubtask'])->name('tasks.subtasks.store');
        Route::put('/tasks/{task}/subtasks/{subtask}', [TaskController::class, 'updateSubtask'])->name('tasks.subtasks.update');
        Route::delete('/tasks/{task}/subtasks/{subtask}', [TaskController::class, 'destroySubtask'])->name('tasks.subtasks.destroy');

        // Time Tracking
        Route::get('/time-tracking', [TimeEntryController::class, 'index'])->name('time.index');
        Route::post('/time-tracking', [TimeEntryController::class, 'store'])->name('time.store');
        Route::put('/time-tracking/{timeEntry}', [TimeEntryController::class, 'update'])->name('time.update');
        Route::delete('/time-tracking/{timeEntry}', [TimeEntryController::class, 'destroy'])->name('time.destroy');

        // Meetings
        Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
        Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
        Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
        Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');

        // Calls
        Route::get('/calls', [ProjectCallController::class, 'index'])->name('calls.index');
        Route::post('/calls', [ProjectCallController::class, 'store'])->name('calls.store');
        Route::put('/calls/{call}', [ProjectCallController::class, 'update'])->name('calls.update');
        Route::delete('/calls/{call}', [ProjectCallController::class, 'destroy'])->name('calls.destroy');

        // Documents
        Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        // Budget
        Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
        Route::post('/budget', [BudgetController::class, 'store'])->name('budget.store');
        Route::put('/budget/{budgetItem}', [BudgetController::class, 'update'])->name('budget.update');
        Route::delete('/budget/{budgetItem}', [BudgetController::class, 'destroy'])->name('budget.destroy');
    });
});

// Auth routes
require __DIR__.'/auth.php';
