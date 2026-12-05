<?php

namespace App\Providers;

use App\Domain\Booking\Events\BookingReturned;
use App\Domain\Identity\Policies\DocumentPolicy;
use App\Domain\Payout\Listeners\CreatePayoutFromReturn;
use App\Http\Middleware\EnsureRole;
use App\Models\Booking;
use App\Models\IdentityDocument;
use App\Policies\BookingPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * PROPRIÉTAIRE : A. Chaque ajout doit être signalé dans le canal d’équipe.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Alias du middleware de rôles : ->middleware('role:agent,admin')
        Route::aliasMiddleware('role', EnsureRole::class);

        // Policies
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(IdentityDocument::class, DocumentPolicy::class);

        // Événements (les dossiers app/Domain ne sont pas auto-découverts)
        Event::listen(BookingReturned::class, CreatePayoutFromReturn::class);
    }
}
