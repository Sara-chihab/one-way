<?php

use App\Domain\Fleet\Actions\ValidateOwnerDocuments;
use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Agent\PayoutOpsController;
use App\Models\Car;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/', [AgentDashboardController::class, 'index'])->name('dashboard');

    Route::get('/paiements', [PayoutOpsController::class, 'index'])->name('payouts');
    Route::post('/paiements/{payout}/recuperation', [PayoutOpsController::class, 'confirmRecovery'])->name('payouts.recover');
    Route::post('/paiements/{payout}/payer', [PayoutOpsController::class, 'pay'])->name('payouts.pay');

    Route::post('/voitures/{car}/valider', function (Car $car, ValidateOwnerDocuments $validate) {
        $validate($car, request()->user());
        return back()->with('success', 'Voiture mise en ligne.');
    })->name('cars.validate');
});
