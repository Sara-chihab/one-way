<?php

namespace App\Domain\Fleet\Enums;

enum CarStatus: string
{
    case Disponible = 'disponible';
    case Loue = 'loue';
    case Reserve = 'reserve';
    case Validation = 'validation'; // voiture de loueur en attente de validation des documents

    public function label(): string
    {
        return match ($this) {
            self::Disponible => 'Disponible',
            self::Loue => 'En location',
            self::Reserve => 'Réservée',
            self::Validation => 'En validation',
        };
    }
}
