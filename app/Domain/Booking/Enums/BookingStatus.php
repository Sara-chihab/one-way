<?php

namespace App\Domain\Booking\Enums;

enum BookingStatus: string
{
    case Attente = 'attente';   // réservée, en attente de validation / clés
    case EnCours = 'cours';     // clés remises, location en cours
    case Finie = 'finie';       // retour clôturé
    case Annulee = 'annulee';   // identité refusée ou annulation

    public function label(): string
    {
        return match ($this) {
            self::Attente => 'En attente',
            self::EnCours => 'En cours',
            self::Finie => 'Terminée',
            self::Annulee => 'Annulée',
        };
    }
}
