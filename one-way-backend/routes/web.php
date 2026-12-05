code one-way-backend\routes\web.php<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
| PROPRIÉTAIRE : A (J1). Ne plus modifier en dehors de la mise en place.
| Chaque espace a son fichier de routes.
*/

Route::get('/', fn () => Inertia::render('Welcome'))->name('home');

// Après connexion : chaque rôle arrive dans son espace
Route::middleware('auth')->get('/dashboard', function (Request $request) {
    $user = $request->user();

    $name = match (true) {
        $user->hasRole('admin') => 'admin.overview',
        $user->hasRole('agent') => 'agent.dashboard',      // B (fallback ci-dessous)
        $user->hasRole('loueur') => 'loueur.onboarding',   // B (fallback ci-dessous)
        default => 'client.wizard',
    };

    if (! Route::has($name)) {
        $name = ($user->hasRole('agent') && Route::has('agent.bookings.index')) ? 'agent.bookings.index' : 'home';
    }

    return redirect()->route($name);
})->name('dashboard');

// Routes par espace (un fichier = un propriétaire)
foreach (['client', 'admin', 'agent_booking', 'loueur', 'agent'] as $space) {
    $file = __DIR__ . "/{$space}.php";
    if (is_file($file)) {
        require $file;
    }
}

// Profil (starter kit Breeze). Avec le starter kit "settings.php", rien à faire.
if (class_exists(\App\Http\Controllers\ProfileController::class)) {
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    });
}

if (is_file(__DIR__ . '/settings.php')) {
    require __DIR__ . '/settings.php';
}

if (is_file(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}

require __DIR__.'/loueur.php';
require __DIR__.'/agent.php';