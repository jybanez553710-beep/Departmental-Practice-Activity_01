<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Redirect the main page to the dashboard (or login if not authenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// All these routes require the user to be logged in
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Route
    Route::get('/dashboard', function () {
        return redirect()->route('plants.index'); // Send them straight to the plant list
    })->name('dashboard');

    // Plant CRUD Routes
    Route::resource('plants', PlantController::class);

    // Plant Reports Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});

// Breeze profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';