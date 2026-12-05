<?php

namespace App\Domain\Payout\Enums;

enum PayoutStatus: string
{
    case Due = 'due';             // voiture restituée, loueur pas encore venu la récupérer
    case Recovered = 'recuperee'; // loueur a repris sa voiture, paiement à valider
    case Paid = 'payee';
}
