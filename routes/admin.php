<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\StationController;
use Illuminate\Support\Facades\Route;

/* PROPRIÉTAIRE : A seul. */

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('overview');

        Route::get('/stations', [StationController::class, 'index'])->name('stations.index');
        Route::post('/stations', [StationController::class, 'store'])->name('stations.store');
        Route::put('/stations/{station}', [StationController::class, 'update'])->name('stations.update');
        Route::delete('/stations/{station}', [StationController::class, 'destroy'])->name('stations.destroy');

        // Flotte nationale : contrôleur de B, activé dès qu’il existe
        if (class_exists(\App\Http\Controllers\Admin\FleetController::class)) {
            Route::get('/flotte', [\App\Http\Controllers\Admin\FleetController::class, 'index'])->name('fleet.index');
        }
    });
