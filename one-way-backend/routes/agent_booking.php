<?php

use App\Http\Controllers\Agent\BookingOpsController;
use Illuminate\Support\Facades\Route;

/*
| Routes AGENT côté client (A) : identité, paiement client, clés, retour.
| Fichier séparé de routes/agent.php (B) pour éviter tout conflit de fusion.
*/

Route::middleware(['auth', 'role:agent,admin'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::get('/reservations', [BookingOpsController::class, 'index'])->name('bookings.index');
        Route::post('/reservations/{booking}/identite', [BookingOpsController::class, 'validateIdentity'])->name('bookings.identity');
        Route::post('/reservations/{booking}/paiement', [BookingOpsController::class, 'confirmPayment'])->name('bookings.payment');
        Route::post('/reservations/{booking}/cles', [BookingOpsController::class, 'releaseKeys'])->name('bookings.keys');
        Route::post('/reservations/{booking}/retour', [BookingOpsController::class, 'closeReturn'])->name('bookings.return');
    });
