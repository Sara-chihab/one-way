<?php

namespace App\Domain\Booking\Enums;

enum PaymentOption: string
{
    case SurPlace = 'surplace'; // paiement à la station
    case Acompte = 'acompte';   // prépaiement de 30 %
    case Total = 'total';       // prépaiement complet
}
