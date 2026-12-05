<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Loueur\OwnerCarController;
use App\Http\Controllers\Loueur\OwnerOnboardingController;
use Illuminate\Support\Facades\Route;

// Ces routes sont incluses dans routes/web.php par le fichier de base (propriétaire : A).
Route::middleware(['auth', 'role:loueur'])->prefix('loueur')->name('loueur.')->group(function () {
    Route::get('/inscription', [OwnerOnboardingController::class, 'show'])->name('onboarding');
    Route::post('/documents', [OwnerOnboardingController::class, 'store'])->name('documents.store');

    Route::get('/voitures/nouvelle', [OwnerCarController::class, 'create'])->name('cars.create');
    Route::post('/voitures', [OwnerCarController::class, 'store'])->name('cars.store');
});

Route::middleware(['auth', 'signed'])->get('/documents/{document}', [DocumentController::class, 'show'])
    ->name('documents.show');
