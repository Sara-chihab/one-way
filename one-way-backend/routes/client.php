<?php

use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\BookingWizardController;
use Illuminate\Support\Facades\Route;

/* PROPRIÉTAIRE : A seul. */

Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/reservation', [BookingWizardController::class, 'show'])->name('wizard');
        Route::post('/identite', [BookingWizardController::class, 'identity'])
            ->middleware('throttle:20,1')->name('identity');

        Route::post('/reservations/devis', [BookingController::class, 'quote'])
            ->middleware('throttle:60,1')->name('bookings.quote');
        Route::post('/reservations', [BookingController::class, 'store'])
            ->middleware('throttle:20,1')->name('bookings.store');
        Route::get('/reservations/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    });
