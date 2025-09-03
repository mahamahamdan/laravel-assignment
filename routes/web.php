<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;

// Default welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard after login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected routes (only for authenticated users)
Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Activities routes
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create'); // Add new
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store'); // Save
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index'); // List all

    // Edit & Update routes
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit'); // Show edit form
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update'); // Save edits

    // Update only status inline
    Route::patch('/activities/{activity}/status', [ActivityController::class, 'updateStatus'])->name('activities.updateStatus');

    // Reporting
    Route::get('/activities/report', [ActivityController::class, 'report'])->name('activities.report');
});

require __DIR__.'/auth.php';
