<?php

namespace App\Domain\Fleet\Enums;

enum RentalMode: string
{
    case Ville = 'ville';       // circule dans les stations de sa ville
    case National = 'national'; // circule dans tout le réseau
}
