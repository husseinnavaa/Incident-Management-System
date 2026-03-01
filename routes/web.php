<?php

use App\Http\Controllers\IncidentController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', [IncidentController::class, 'home'])->name('home');

// Routes pour les incidents
Route::prefix('incidents')->group(function () {
    Route::get('/', [IncidentController::class, 'index'])->name('incidents.index');
    Route::get('/create', [IncidentController::class, 'create'])->name('incidents.create');
    Route::post('/store', [IncidentController::class, 'store'])->name('incidents.store');
    Route::get('/details/{id}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::get('/edit/{id}', [IncidentController::class, 'edit'])->name('incidents.edit');
    Route::post('/update/{id}', [IncidentController::class, 'update'])->name('incidents.update');
    Route::get('/delete/{id}', [IncidentController::class, 'delete'])->name('incidents.delete');
    Route::post('/destroy/{id}', [IncidentController::class, 'destroy'])->name('incidents.destroy');
});
