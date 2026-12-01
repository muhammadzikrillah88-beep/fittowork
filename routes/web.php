<?php

use App\Http\Controllers\FitToWorkController;
use App\Http\Controllers\FitToWorkMasterController;
use Illuminate\Support\Facades\Route;

// Redirect root directly to Fit To Work portal
Route::get('/', function () {
    return redirect()->route('fittowork.index');
});

// Fit To Work Main Routes
Route::prefix('fittowork')->group(function () {
    Route::get('/', [FitToWorkController::class, 'index'])->name('fittowork.index');
    Route::get('/daily', [FitToWorkController::class, 'daily'])->name('fittowork.daily');
    Route::post('/daily', [FitToWorkController::class, 'storeDaily'])->name('fittowork.daily.store');
    Route::get('/report', [FitToWorkController::class, 'report'])->name('fittowork.report');
    Route::get('/report/export', [FitToWorkController::class, 'exportReport'])->name('fittowork.report.export');
    Route::get('/clearance/{id}', [FitToWorkController::class, 'clearance'])->name('fittowork.clearance');

    // Master Fit to Work Routes
    Route::prefix('master')->name('fittowork.master.')->group(function () {
        Route::get('/', [FitToWorkMasterController::class, 'index'])->name('index');
        
        // Questions
        Route::get('/questions', [FitToWorkMasterController::class, 'questions'])->name('questions');
        Route::post('/questions', [FitToWorkMasterController::class, 'storeQuestion'])->name('questions.store');
        Route::put('/questions/{id}', [FitToWorkMasterController::class, 'updateQuestion'])->name('questions.update');
        Route::patch('/questions/{id}/toggle', [FitToWorkMasterController::class, 'toggleQuestion'])->name('questions.toggle');
        Route::delete('/questions/{id}', [FitToWorkMasterController::class, 'deleteQuestion'])->name('questions.delete');

        // Next Actions
        Route::get('/next-actions', [FitToWorkMasterController::class, 'nextActions'])->name('next-actions');
        Route::post('/next-actions', [FitToWorkMasterController::class, 'storeNextAction'])->name('next-actions.store');
        Route::put('/next-actions/{id}', [FitToWorkMasterController::class, 'updateNextAction'])->name('next-actions.update');
        Route::patch('/next-actions/{id}/toggle', [FitToWorkMasterController::class, 'toggleNextAction'])->name('next-actions.toggle');
        Route::delete('/next-actions/{id}', [FitToWorkMasterController::class, 'deleteNextAction'])->name('next-actions.delete');

        // Supervisors & Medics
        Route::get('/supervisors', [FitToWorkMasterController::class, 'supervisors'])->name('supervisors');
        Route::post('/supervisors', [FitToWorkMasterController::class, 'storeSupervisor'])->name('supervisors.store');
        Route::put('/supervisors/{id}', [FitToWorkMasterController::class, 'updateSupervisor'])->name('supervisors.update');
        Route::patch('/supervisors/{id}/toggle', [FitToWorkMasterController::class, 'toggleSupervisor'])->name('supervisors.toggle');
        Route::delete('/supervisors/{id}', [FitToWorkMasterController::class, 'deleteSupervisor'])->name('supervisors.delete');

        // Criteria & Thresholds
        Route::get('/criteria', [FitToWorkMasterController::class, 'criteria'])->name('criteria');
        Route::post('/criteria', [FitToWorkMasterController::class, 'storeCriteria'])->name('criteria.store');
        Route::put('/criteria/{id}', [FitToWorkMasterController::class, 'updateCriteria'])->name('criteria.update');
        Route::patch('/criteria/{id}/toggle', [FitToWorkMasterController::class, 'toggleCriteria'])->name('criteria.toggle');
        Route::delete('/criteria/{id}', [FitToWorkMasterController::class, 'deleteCriteria'])->name('criteria.delete');
    });
});

// Dashboard Fit To Work with Year parameter: /dashboard/fittowork?year=2026
Route::get('/dashboard/fittowork', [FitToWorkController::class, 'dashboard'])->name('fittowork.dashboard');

