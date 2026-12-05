<?php

namespace App\Domain\Booking\Concerns;

use App\Models\User;

trait ChecksAgentStation
{
    /** Un agent n’agit que sur sa station ; l’admin peut tout faire. */
    protected function authorizeStation(User $user, int $stationId): void
    {
        if ($user->hasRole('admin')) {
            return;
        }

        if (! $user->hasRole('agent') || (int) $user->station_id !== $stationId) {
            abort(403, 'Cette réservation ne concerne pas votre station.');
        }
    }
}
