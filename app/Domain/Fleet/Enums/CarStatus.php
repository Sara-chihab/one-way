<?php

namespace App\Domain\Fleet\Enums;

enum CarStatus: string
{
    case Validation = 'validation';   // documents en attente de validation par l'agent
    case Available = 'dispo';
    case Reserved = 'reservee';
    case Rented = 'loue';
    case OutOfService = 'hors_service';
}
