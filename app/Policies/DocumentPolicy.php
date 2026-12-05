<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Booking;
use App\Models\Car;
use App\Models\IdentityDocument;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, IdentityDocument $document): bool
    {
        // La personne concernée voit ses propres documents.
        if ($user->id === $document->user_id) {
            return true;
        }

        // Seul un agent voit les documents d'un tiers, et seulement ceux de sa station.
        if ($user->role !== Role::Agent || $user->station_id === null) {
            return false;
        }

        // Client : une réservation part de la station de l'agent.
        $clientInStation = Booking::where('user_id', $document->user_id)
            ->where('pickup_station_id', $user->station_id)
            ->exists();

        // Loueur : une voiture dont il est propriétaire est rattachée à la station de l'agent.
        $ownerInStation = Car::where('owner_id', $document->user_id)
            ->where('station_id', $user->station_id)
            ->exists();

        return $clientInStation || $ownerInStation;
    }
}
